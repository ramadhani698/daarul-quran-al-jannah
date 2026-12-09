<?php

namespace App\Http\Controllers\Admin;

use App\Constants\PaginationConstants;
use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\GaleriRequest;
use App\Models\Galeri;
use App\Services\MediaUploadService;
use App\Traits\HandlesReorder;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GaleriController extends Controller
{
    use HandlesReorder, HandlesToggleActive;

    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan daftar galeri foto umum pesantren terurut dan terpaginasi.
     *
     * @return View
     */
    public function index(): View
    {
        $galeris = Galeri::orderBy('urutan')->orderBy('id')->get();

        return view('backend.galeri.index', compact('galeris'));
    }

    /**
     * Tampilkan formulir penambahan foto galeri baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.galeri.create');
    }

    /**
     * Unggah foto baru ke galeri umum dan simpan metadatanya ke database.
     *
     * @param GaleriRequest $request
     * @return RedirectResponse
     */
    public function store(GaleriRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['urutan'] = (Galeri::max('urutan') ?? 0) + 1;

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace(null, $request->file('foto'), StorageConstants::PATH_GALERI);
        }

        $data['urutan'] = (Galeri::max('urutan') ?? 0) + 1;

        Galeri::create($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', flash_created('Foto galeri'));
    }

    /**
     * Tampilkan formulir edit informasi foto galeri umum.
     *
     * @param Galeri $galeri
     * @return View
     */
    public function edit(Galeri $galeri): View
    {
        return view('backend.galeri.edit', compact('galeri'));
    }

    /**
     * Perbarui informasi galeri dan ganti foto jika ada berkas baru yang diunggah.
     *
     * @param GaleriRequest $request
     * @param Galeri $galeri
     * @return RedirectResponse
     */
    public function update(GaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['urutan']) || is_null($data['urutan'])) {
            unset($data['urutan']);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace($galeri->foto, $request->file('foto'), StorageConstants::PATH_GALERI);
        }

        $galeri->update($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', flash_updated('Foto galeri'));
    }

    /**
     * Hapus data foto galeri (berkas fisik dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param Galeri $galeri
     * @return RedirectResponse
     */
    public function destroy(Galeri $galeri): RedirectResponse
    {
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', flash_deleted('Foto galeri'));
    }

    /**
     * Perbarui urutan tampilan galeri foto via AJAX drag-and-drop.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => ['required', 'array', 'min:1'],
            'order.*' => ['integer', 'distinct', 'exists:galeris,id'],
        ]);

        // Pengaman: harus mencakup semua foto, kalau nggak urutannya bisa tabrakan
        if (count($request->order) !== Galeri::count()) {
            return response()->json(['message' => 'Urutan tidak valid. Muat ulang halaman.'], 422);
        }

        DB::transaction(function () use ($request) {
            $this->reorderModels(Galeri::class, $request->order, 'urutan');
        });

        return response()->json([
            'success' => true,
            'message' => 'Urutan galeri berhasil disimpan',
        ]);
    }

    /**
     * Ganti status aktif/sembunyi foto galeri secara instan via AJAX.
     *
     * @param Galeri $galeri
     * @return JsonResponse
     */
    public function toggleActive(Galeri $galeri): JsonResponse
    {
        return $this->toggleActiveStatus($galeri, 'is_active');
    }
}
