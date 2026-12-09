<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StatRequest;
use App\Models\Stat;
use App\Traits\HandlesReorder;
use App\Traits\HandlesToggleActive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatController extends Controller
{
    use HandlesReorder, HandlesToggleActive;

    /**
     * Tampilkan daftar counter statistik (santri, pengajar, alumni, dll) terurut.
     *
     * @return View
     */
    public function index(): View
    {
        $stats = Stat::ordered()->get();
        return view('backend.stats.index', compact('stats'));
    }

    /**
     * Tampilkan formulir penambahan counter statistik baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.stats.create');
    }

    /**
     * Simpan angka dan label statistik baru ke database.
     *
     * @param StatRequest $request
     * @return RedirectResponse
     */
    public function store(StatRequest $request): RedirectResponse
    {
        $maxOrder = Stat::max('order') ?? 0;
        Stat::create([
            ...$request->validated(),
            'order'     => $maxOrder + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.stats.index')
            ->with('success', flash_created('Statistik'));
    }

    /**
     * Tampilkan formulir edit angka dan label statistik.
     *
     * @param Stat $stat
     * @return View
     */
    public function edit(Stat $stat): View
    {
        return view('backend.stats.edit', compact('stat'));
    }

    /**
     * Perbarui angka, label, dan status keaktifan counter statistik.
     *
     * @param StatRequest $request
     * @param Stat $stat
     * @return RedirectResponse
     */
    public function update(StatRequest $request, Stat $stat): RedirectResponse
    {
        $data = $request->validated();

        if (!isset($data['order']) || is_null($data['order'])) {
            unset($data['order']);
        }

        $stat->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.stats.index')
            ->with('success', flash_updated('Statistik'));
    }

    /**
     * Hapus counter statistik dari database.
     *
     * @param Stat $stat
     * @return RedirectResponse
     */
    public function destroy(Stat $stat): RedirectResponse
    {
        $stat->delete();

        return redirect()->route('admin.stats.index')
            ->with('success', flash_deleted('Statistik'));
    }

    /**
     * Perbarui urutan tampilan counter statistik via AJAX reorder.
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
            $this->reorderModels(Stat::class, $request->order, 'order');
        });

        return response()->json([
            'success' => true,
            'message' => flash_reordered('statistik'),
        ]);
    }

    /**
     * Ganti status aktif statistik secara instan via AJAX.
     *
     * @param Stat $stat
     * @return JsonResponse
     */
    public function toggleActive(Stat $stat): JsonResponse
    {
        return $this->toggleActiveStatus($stat, 'is_active');
    }
}
