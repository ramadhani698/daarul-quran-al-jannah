<?php

namespace App\Http\Controllers\Admin;

use App\Constants\PaginationConstants;
use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Models\Produk;
use App\Services\MediaUploadService;
use App\Traits\HandlesReorder;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProdukController extends Controller
{
    use HandlesReorder, HandlesToggleActive;

    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan katalog produk unit usaha/koperasi pondok terpaginasi.
     *
     * @return View
     */
    public function index(): View
    {
        $produks = Produk::orderBy('urutan')->orderBy('id')->get();

        return view('backend.produk.index', compact('produks'));
    }

    /**
     * Tampilkan formulir penambahan produk baru ke katalog.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.produk.create');
    }

    /**
     * Unggah foto produk dan simpan data harga, kategori, dan deskripsi produk.
     *
     * @param ProdukRequest $request
     * @return RedirectResponse
     */
    public function store(ProdukRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->mediaUploadService->replace(null, $request->file('gambar'), StorageConstants::PATH_PRODUK);
        }

        $data['urutan'] = (Produk::max('urutan') ?? 0) + 1;

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', flash_created('Produk'));
    }

    /**
     * Tampilkan formulir edit data dan foto produk koperasi.
     *
     * @param Produk $produk
     * @return View
     */
    public function edit(Produk $produk): View
    {
        return view('backend.produk.edit', compact('produk'));
    }

    /**
     * Perbarui data produk dan bersihkan gambar lama dari storage jika diunggah gambar baru.
     *
     * @param ProdukRequest $request
     * @param Produk $produk
     * @return RedirectResponse
     */
    public function update(ProdukRequest $request, Produk $produk): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['urutan']) || is_null($data['urutan'])) {
            unset($data['urutan']);
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->mediaUploadService->replace($produk->gambar, $request->file('gambar'), StorageConstants::PATH_PRODUK);
        }

        $produk->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', flash_updated('Produk'));
    }

    /**
     * Hapus data produk (berkas gambar dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param Produk $produk
     * @return RedirectResponse
     */
    public function destroy(Produk $produk): RedirectResponse
    {
        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', flash_deleted('Produk'));
    }

    /**
     * Perbarui urutan urut katalog produk via AJAX.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => ['required', 'array', 'min:1'],
            'order.*' => ['integer', 'distinct', 'exists:produks,id'],
        ]);

        // Pengaman: harus mencakup semua produk, kalau nggak urutannya bisa tabrakan
        if (count($request->order) !== Produk::count()) {
            return response()->json(['message' => 'Urutan tidak valid. Muat ulang halaman.'], 422);
        }

        DB::transaction(function () use ($request) {
            $this->reorderModels(Produk::class, $request->order, 'urutan');
        });

        return response()->json([
            'success' => true,
            'message' => 'Urutan produk berhasil disimpan',
        ]);
    }

    /**
     * Toggle status aktif/publikasi produk secara instan via AJAX.
     *
     * @param Produk $produk
     * @return JsonResponse
     */
    public function toggleActive(Produk $produk): JsonResponse
    {
        return $this->toggleActiveStatus($produk, 'is_active');
    }
}
