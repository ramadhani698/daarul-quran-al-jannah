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
    private const POSITIONS = ['left', 'center', 'right'];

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

        return view('backend.benefit-image.manage', compact('images'));
    }

    /**
     * Unggah atau perbarui gambar kolase benefit per posisi dan hapus gambar lama jika diganti.
     *
     * @param BenefitImageRequest $request
     * @return RedirectResponse
     */
    public function storeOrUpdate(BenefitImageRequest $request): RedirectResponse
    {
        if (! $request->hasFile('left_image') && ! $request->hasFile('center_image') && ! $request->hasFile('right_image')) {
            return back()->with('error', 'Belum ada gambar yang dipilih.');
        }

        foreach (self::POSITIONS as $position) {
            $file = $request->file($position . '_image');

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
