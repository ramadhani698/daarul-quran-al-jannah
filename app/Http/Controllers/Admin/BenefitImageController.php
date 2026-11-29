<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\BenefitImageRequest;
use App\Models\BenefitImage;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BenefitImageController extends Controller
{
    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan halaman pengelolaan 3 foto kolase benefit (posisi kiri, tengah, kanan).
     *
     * @return View
     */
    public function manage(): View
    {
        $images = BenefitImage::all()->keyBy('position');

        return view('backend.benefit-image.create', compact('images'));
    }

    /**
     * Unggah atau perbarui gambar kolase benefit per posisi dan hapus gambar lama jika diganti.
     *
     * @param BenefitImageRequest $request
     * @return RedirectResponse
     */
    public function storeOrUpdate(BenefitImageRequest $request): RedirectResponse
    {
        $positions = [
            'left'   => $request->file('left_image'),
            'center' => $request->file('center_image'),
            'right'  => $request->file('right_image'),
        ];

        foreach ($positions as $position => $file) {
            if (! $file) {
                continue;
            }

            $existing = BenefitImage::where('position', $position)->first();
            $newPath  = $this->mediaUploadService->replace($existing?->image, $file, StorageConstants::PATH_BENEFIT_IMAGES);

            BenefitImage::updateOrCreate(
                ['position' => $position],
                ['image' => $newPath]
            );
        }

        return redirect()
            ->route('admin.benefit-image.manage')
            ->with('success', flash_updated('Gambar benefit'));
    }
}
