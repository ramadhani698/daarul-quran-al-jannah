<?php

namespace App\Http\Controllers\Admin;

use App\Constants\PaginationConstants;
use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Models\Berita;
use App\Services\MediaUploadService;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    use HandlesToggleActive;

    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan daftar artikel berita dengan filter pencarian dan status publikasi.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Berita::latest('tanggal_publish');

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $beritas = $query->paginate(PaginationConstants::ADMIN_BERITA)->withQueryString();

        $stats = [
            'total'  => Berita::count(),
            'terbit' => Berita::published()->count(),
            'draf'   => Berita::draft()->count(),
        ];

        return view('backend.berita.index', compact('beritas', 'stats'));
    }

    /**
     * Tampilkan formulir pembuatan artikel berita baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.berita.create');
    }

    /**
     * Simpan artikel berita baru, buat slug unik, dan simpan cover gambar ke storage publik.
     *
     * @param BeritaRequest $request
     * @return RedirectResponse
     */
    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->mediaUploadService->replace(null, $request->file('gambar'), StorageConstants::PATH_BERITA);
        }

        Berita::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', flash_created('Berita'));
    }

    /**
     * Tampilkan formulir penyuntingan artikel berita.
     *
     * @param Berita $berita
     * @return View
     */
    public function edit(Berita $berita): View
    {
        return view('backend.berita.edit', compact('berita'));
    }

    /**
     * Perbarui isi artikel berita dan ganti berkas cover gambar jika diunggah berkas baru.
     *
     * @param BeritaRequest $request
     * @param Berita $berita
     * @return RedirectResponse
     */
    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->mediaUploadService->replace($berita->gambar, $request->file('gambar'), StorageConstants::PATH_BERITA);
        }

        $berita->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', flash_updated('Berita'));
    }

    /**
     * Hapus artikel berita (berkas gambar dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param Berita $berita
     * @return RedirectResponse
     */
    public function destroy(Berita $berita): RedirectResponse
    {
        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', flash_deleted('Berita'));
    }

    /**
     * Ganti status publikasi berita (terbit/draf) secara instan via AJAX.
     *
     * @param Berita $berita
     * @return JsonResponse
     */
    public function toggleStatus(Berita $berita): JsonResponse
    {
        return $this->toggleActiveStatus($berita, 'status');
    }
}
