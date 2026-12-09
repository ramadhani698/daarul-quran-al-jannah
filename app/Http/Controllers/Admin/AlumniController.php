<?php

namespace App\Http\Controllers\Admin;

use App\Constants\AlumniConstants;
use App\Constants\PaginationConstants;
use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\AlumniRequest;
use App\Models\Alumni;
use App\Services\MediaUploadService;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlumniController extends Controller
{
    use HandlesToggleActive;

    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan daftar alumni dengan filter pencarian dan tipe (sebaran/kiprah).
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $isSortable = in_array($request->tipe, [AlumniConstants::TIPE_SEBARAN, AlumniConstants::TIPE_KIPRAH], true);

        $query = Alumni::orderBy('tipe')->orderBy('urutan')->orderBy('id');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->q . '%')
                  ->orWhere('profesi_atau_kampus', 'like', '%' . $request->q . '%');
            });
        }

        if ($isSortable) {
            $query->where('tipe', $request->tipe);
        }

        $alumnis = ($isSortable && ! $request->filled('q'))
            ? $query->get()
            : $query->paginate(PaginationConstants::ADMIN_ALUMNI)->withQueryString();

        $stats = [
            'total'   => Alumni::count(),
            'sebaran' => Alumni::where('tipe', AlumniConstants::TIPE_SEBARAN)->count(),
            'kiprah'  => Alumni::where('tipe', AlumniConstants::TIPE_KIPRAH)->count(),
        ];

        return view('backend.alumni.index', compact('alumnis', 'stats', 'isSortable'));
    }

    /**
     * Tampilkan formulir untuk menambahkan profil alumni baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.alumni.create');
    }

    /**
     * Simpan profil alumni baru beserta upload foto ke storage publik.
     *
     * @param AlumniRequest $request
     * @return RedirectResponse
     */
    public function store(AlumniRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['urutan']) || is_null($data['urutan'])) {
            $data['urutan'] = (Alumni::max('urutan') ?? 0) + 1;
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace(null, $request->file('foto'), StorageConstants::PATH_ALUMNI);
        }

        $data['is_active'] = $request->boolean('is_active');

        Alumni::create($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', flash_created('Alumni'));
    }

    /**
     * Tampilkan formulir untuk memperbarui profil alumni.
     *
     * @param Alumni $alumni
     * @return View
     */
    public function edit(Alumni $alumni): View
    {
        return view('backend.alumni.edit', compact('alumni'));
    }

    /**
     * Perbarui data profil alumni dan ganti foto lama jika ada unggahan foto baru.
     *
     * @param AlumniRequest $request
     * @param Alumni $alumni
     * @return RedirectResponse
     */
    public function update(AlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['urutan']) || is_null($data['urutan'])) {
            unset($data['urutan']);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace($alumni->foto, $request->file('foto'), StorageConstants::PATH_ALUMNI);
        } else {
            unset($data['foto']);
        }

        $data['is_active'] = $request->boolean('is_active');

        // Kalau tipe diganti, taruh di urutan paling akhir tipe yang baru
        if ($data['tipe'] !== $alumni->tipe) {
            $data['urutan'] = (Alumni::where('tipe', $data['tipe'])->max('urutan') ?? 0) + 1;
        }

        $alumni->update($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', flash_updated('Alumni'));
    }

    /**
     * Hapus data profil alumni (berkas foto dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param Alumni $alumni
     * @return RedirectResponse
     */
    public function destroy(Alumni $alumni): RedirectResponse
    {
        $alumni->delete();

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', flash_deleted('Alumni'));
    }

    /**
     * Ganti status aktif data alumni secara instan via AJAX.
     *
     * @param Alumni $alumni
     * @return JsonResponse
     */
    public function toggleActive(Alumni $alumni): JsonResponse
    {
        return $this->toggleActiveStatus($alumni, 'is_active');
    }

    // Update urutan via SortableJS
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array|min:1',
            'order.*' => ['integer', 'distinct', Rule::exists((new Alumni)->getTable(), 'id')],
        ]);

        $ids  = $request->order;
        $tipe = Alumni::whereIn('id', $ids)->distinct()->pluck('tipe');

        // Pengaman: harus satu tipe & mencakup semua alumni di tipe itu
        if ($tipe->count() !== 1 || Alumni::where('tipe', $tipe->first())->count() !== count($ids)) {
            return response()->json(['message' => 'Urutan tidak valid. Muat ulang halaman.'], 422);
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Alumni::whereKey($id)->update(['urutan' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Urutan alumni berhasil disimpan']);
    }
}
