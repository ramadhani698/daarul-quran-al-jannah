<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterCarouselRequest;
use App\Models\CharacterCarousel;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CharacterCarouselController extends Controller
{
    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan formulir penambahan slider item pada section pendidikan karakter.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.character.create-carousel');
    }

    /**
     * Unggah gambar dan simpan slider item pendidikan karakter baru.
     *
     * @param CharacterCarouselRequest $request
     * @return RedirectResponse
     */
    public function store(CharacterCarouselRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->mediaUploadService->replace(null, $request->file('image'), StorageConstants::PATH_CHARACTER_CAROUSEL);

        $maxOrder = CharacterCarousel::max('order') ?? 0;
        $data['order'] = $maxOrder + 1;

        CharacterCarousel::create($data);

        return redirect()->route('admin.character-section.index')
            ->with('success', flash_created('Pendidikan Berkarakter'));
    }

    /**
     * Tampilkan formulir edit slider item pendidikan karakter.
     *
     * @param CharacterCarousel $characterCarousel
     * @return View
     */
    public function edit(CharacterCarousel $characterCarousel): View
    {
        return view('backend.character.edit-carousel', compact('characterCarousel'));
    }

    /**
     * Perbarui slider item pendidikan karakter dan bersihkan file gambar lama jika diganti.
     *
     * @param CharacterCarouselRequest $request
     * @param CharacterCarousel $characterCarousel
     * @return RedirectResponse
     */
    public function update(CharacterCarouselRequest $request, CharacterCarousel $characterCarousel): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->mediaUploadService->replace($characterCarousel->image, $request->file('image'), StorageConstants::PATH_CHARACTER_CAROUSEL);
        }

        $characterCarousel->update($data);

        return redirect()->route('admin.character-section.index')
            ->with('success', flash_updated('Pendidikan Berkarakter'));
    }

    /**
     * Hapus slider item pendidikan karakter (gambar dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param CharacterCarousel $characterCarousel
     * @return RedirectResponse
     */
    public function destroy(CharacterCarousel $characterCarousel): RedirectResponse
    {
        $characterCarousel->delete();

        return redirect()->route('admin.character-section.index')
            ->with('success', flash_deleted('Pendidikan Berkarakter'));
    }
}
