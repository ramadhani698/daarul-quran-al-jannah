<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\InfoSantriRequest;
use App\Models\InfoSantri;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InfoSantriController extends Controller
{
    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan daftar info dan karya santri terurut berdasarkan urutan.
     *
     * @return View
     */
    public function index(): View
    {
        $infoSantri = InfoSantri::orderBy('tahun', 'desc')->orderBy('urutan', 'desc')->get();
        return view('backend.info-santri.index', compact('infoSantri'));
    }

    /**
     * Tampilkan formulir penambahan info santri / karya baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.info-santri.create');
    }

    /**
     * Unggah foto karya santri dan simpan profil prestasinya ke database.
     *
     * @param InfoSantriRequest $request
     * @return RedirectResponse
     */
    public function store(InfoSantriRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace(null, $request->file('foto'), StorageConstants::PATH_INFO_SANTRI);
        }

        $data['urutan'] = (int) InfoSantri::max('urutan') + 1;

        InfoSantri::create($data);

        return redirect()->route('admin.info-santri.index')
            ->with('success', flash_created('Info Santri'));
    }

    /**
     * Tampilkan formulir edit informasi prestasi santri.
     *
     * @param InfoSantri $infoSantri
     * @return View
     */
    public function edit(InfoSantri $infoSantri): View
    {
        return view('backend.info-santri.edit', compact('infoSantri'));
    }

    /**
     * Perbarui data prestasi santri dan bersihkan file foto lama jika diganti.
     *
     * @param InfoSantriRequest $request
     * @param InfoSantri $infoSantri
     * @return RedirectResponse
     */
    public function update(InfoSantriRequest $request, InfoSantri $infoSantri): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->mediaUploadService->replace($infoSantri->foto, $request->file('foto'), StorageConstants::PATH_INFO_SANTRI);
        }

        $infoSantri->update($data);

        return redirect()->route('admin.info-santri.index')
            ->with('success', flash_updated('Info Santri'));
    }

    /**
     * Hapus info santri (berkas foto dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param InfoSantri $infoSantri
     * @return RedirectResponse
     */
    public function destroy(InfoSantri $infoSantri): RedirectResponse
    {
        $infoSantri->delete();

        return redirect()->route('admin.info-santri.index')
            ->with('success', flash_deleted('Info Santri'));
    }
}
