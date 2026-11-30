<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExtracurricularGalleryRequest;
use App\Models\Extracurricular;
use App\Models\ExtracurricularGallery;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;

class ExtracurricularGalleryController extends Controller
{
    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Unggah foto dokumentasi ke galeri ekstrakurikuler terkait.
     *
     * @param ExtracurricularGalleryRequest $request
     * @param Extracurricular $extracurricular
     * @return RedirectResponse
     */
    public function store(ExtracurricularGalleryRequest $request, Extracurricular $extracurricular): RedirectResponse
    {
        $images = $request->file('image');

        if (! is_array($images)) {
            $images = [$images];
        }

        foreach ($images as $image) {
            $path = $this->mediaUploadService->replace(null, $image, StorageConstants::PATH_EXTRACURRICULAR);
            $extracurricular->galleries()->create(['image' => $path]);
        }

        return redirect()
            ->route('admin.extracurriculars.edit', $extracurricular)
            ->with('success', flash_created('Foto galeri'));
    }

    /**
     * Hapus rekaman foto galeri ekskul (berkas dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param ExtracurricularGallery $gallery
     * @return RedirectResponse
     */
    public function destroy(ExtracurricularGallery $gallery): RedirectResponse
    {
        $extracurricular = $gallery->extracurricular;
        $gallery->delete();

        return redirect()
            ->route('admin.extracurriculars.edit', $extracurricular)
            ->with('success', flash_deleted('Foto galeri'));
    }
}
