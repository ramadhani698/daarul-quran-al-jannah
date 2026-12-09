<?php

namespace App\Http\Controllers\Admin;

use App\Constants\StorageConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\CarouselRequest;
use App\Models\Carousel;
use App\Services\MediaUploadService;
use App\Traits\HandlesReorder;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CarouselController extends Controller
{
    use HandlesReorder, HandlesToggleActive;

    /**
     * @param MediaUploadService $mediaUploadService
     */
    public function __construct(
        protected MediaUploadService $mediaUploadService
    ) {}

    /**
     * Tampilkan daftar banner carousel homepage terurut berdasarkan urutan.
     *
     * @return View
     */
    public function index(): View
    {
        $carousels = Carousel::orderBy('order')->get();
        return view('backend.carousel.index', compact('carousels'));
    }

    /**
     * Tampilkan formulir penambahan banner carousel baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.carousel.create');
    }

    /**
     * Unggah gambar banner carousel dan simpan ke database dengan urutan otomatis.
     *
     * @param CarouselRequest $request
     * @return RedirectResponse
     */
    public function store(CarouselRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->mediaUploadService->replace(null, $request->file('image'), StorageConstants::PATH_CAROUSELS);

        $data['order'] = (Carousel::max('order') ?? 0) + 1;

        Carousel::create($data);

        return redirect()->route('admin.carousel.index')
            ->with('success', flash_created('Carousel'));
    }

    /**
     * Tampilkan formulir edit data dan gambar banner carousel.
     *
     * @param Carousel $carousel
     * @return View
     */
    public function edit(Carousel $carousel): View
    {
        return view('backend.carousel.edit', compact('carousel'));
    }

    /**
     * Perbarui data banner carousel dan timpa file gambar jika ada berkas baru.
     *
     * @param CarouselRequest $request
     * @param Carousel $carousel
     * @return RedirectResponse
     */
    public function update(CarouselRequest $request, Carousel $carousel): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['order']) || is_null($data['order'])) {
            unset($data['order']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->mediaUploadService->replace($carousel->image, $request->file('image'), StorageConstants::PATH_CAROUSELS);
        }

        $data['is_active'] = $request->boolean('is_active');

        $carousel->update($data);

        return redirect()->route('admin.carousel.index')
            ->with('success', flash_updated('Carousel'));
    }

    /**
     * Perbarui urutan carousel banner via AJAX drag-and-drop.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            $this->reorderModels(Carousel::class, $request->input('order', []), 'order');
        });

        return response()->json([
            'success' => true,
            'message' => 'Urutan banner berhasil disimpan',
        ]);
    }

    /**
     * Hapus data banner carousel (berkas gambar dihapus otomatis oleh MediaCleanupObserver).
     *
     * @param Carousel $carousel
     * @return RedirectResponse
     */
    public function destroy(Carousel $carousel): RedirectResponse
    {
        $carousel->delete();

        return redirect()->route('admin.carousel.index')
            ->with('success', flash_deleted('Carousel'));
    }

    /**
     * Ganti status aktif banner carousel secara instan via AJAX.
     *
     * @param Carousel $carousel
     * @return JsonResponse
     */
    public function toggleActive(Carousel $carousel): JsonResponse
    {
        return $this->toggleActiveStatus($carousel, 'is_active');
    }
}
