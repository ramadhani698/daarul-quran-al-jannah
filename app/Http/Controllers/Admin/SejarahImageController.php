<?php

namespace App\Http\Controllers\Admin;

use App\Constants\SejarahConstants;
use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\SejarahImageRequest;
use App\Models\Sejarah;
use App\Models\SejarahImage;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;

class SejarahImageController extends Controller
{
    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Unggah foto sejarah baru ke carousel terkait.
     *
     * @param SejarahImageRequest $request
     * @param Sejarah $sejarah
     * @return RedirectResponse
     */
    public function store(SejarahImageRequest $request, Sejarah $sejarah): RedirectResponse
    {
        $path = $this->mediaUploadService->replace(null, $request->file('gambar'), StorageConstants::PATH_SEJARAH);
        $urutanTerakhir = $sejarah->images()->max('urutan');

        $sejarah->images()->create([
            'gambar' => $path,
            'urutan' => $urutanTerakhir !== null ? $urutanTerakhir + 1 : 0,
        ]);

        return back()
            ->with('success', flash_created('Gambar'));
    }

    /**
     * Perbarui urutan atau gambar foto sejarah pada carousel.
     *
     * @param SejarahImageRequest $request
     * @param SejarahImage $image
     * @return RedirectResponse
     */
    public function update(SejarahImageRequest $request, SejarahImage $image): RedirectResponse
    {
        $data = [];

        if ($request->filled('urutan')) {
            $data['urutan'] = $request->validated('urutan');
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->mediaUploadService->replace($image->gambar, $request->file('gambar'), StorageConstants::PATH_SEJARAH);
        }

        if (! empty($data)) {
            $image->update($data);
        }

        return back()
            ->with('success', flash_updated('Gambar'));
    }

    /**
     * Hapus foto dari carousel sejarah jika foto bukan satu-satunya yang tersisa
     * (berkas dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param SejarahImage $image
     * @return RedirectResponse
     */
    public function destroy(SejarahImage $image): RedirectResponse
    {
        if ($image->sejarah->images()->count() <= 1) {
            return back()
                ->with('error', SejarahConstants::MSG_MIN_ONE_IMAGE);
        }

        $image->delete();

        return back()
            ->with('success', flash_deleted('Gambar'));
    }
}
