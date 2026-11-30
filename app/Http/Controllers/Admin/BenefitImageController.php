<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BenefitImageRequest;
use Illuminate\Support\Facades\Storage;
use App\Models\BenefitImage;

class BenefitImageController extends Controller
{
    private const POSITIONS = ['left', 'center', 'right'];

    public function manage()
    {
        $images = BenefitImage::all()->keyBy('position');

        return view('backend.benefit-image.manage', compact('images'));
    }

    public function storeOrUpdate(BenefitImageRequest $request)
    {
        if (! $request->hasFile('left_image') && ! $request->hasFile('center_image') && ! $request->hasFile('right_image')) {
            return back()->with('error', 'Belum ada gambar yang dipilih.');
        }
        
        foreach (self::POSITIONS as $position) {
            $field = $position . '_image';

            if (! $request->hasFile($field)) {
                continue;
            }

            $newPath  = $request->file($field)->store('benefit-images', 'public');
            $existing = BenefitImage::where('position', $position)->first();

            if ($existing) {
                Storage::disk('public')->delete($existing->image);
                $existing->update(['image' => $newPath]);
            } else {
                BenefitImage::create([
                    'position' => $position,
                    'image'    => $newPath,
                ]);
            }
        }

        return redirect()
            ->route('admin.benefit.index')
            ->with('success', 'Gambar benefit berhasil diperbarui');
    }
}