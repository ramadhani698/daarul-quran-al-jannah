<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterCarouselRequest;
use App\Models\CharacterCarousel;
use App\Services\MediaUploadService;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CharacterCarouselController extends Controller
{
    use HandlesToggleActive;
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

        $data['is_active'] = $request->boolean('is_active');
        $data['order'] = (CharacterCarousel::max('order') ?? 0) + 1;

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

    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                CharacterCarousel::whereKey($id)->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Urutan foto slide berhasil disimpan',
        ]);
    }

    public function toggleActive(CharacterCarousel $characterCarousel): JsonResponse
    {
        return $this->toggleActiveStatus($characterCarousel, 'is_active');
    }
}
