<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CuriculumItemRequest;
use App\Models\CuriculumItem;

class CuriculumItemController extends Controller
{
/**
     * Tampilkan formulir pembuatan item kurikulum baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.curiculum.create-item');
    }

/**
     * Simpan item kurikulum baru ke dalam database.
     *
     * @param \App\Http\Requests\CuriculumItemRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CuriculumItemRequest $request)
    {
        CuriculumItem::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
            'order' => (CuriculumItem::max('order') ?? 0) + 1,
        ]);

        return redirect()
            ->route('admin.curiculum-section.index')
            ->with('success', flash_created('Data kurikulum'));
    }

/**
     * Tampilkan formulir edit data item kurikulum.
     *
     * @param \App\Models\CuriculumItem $curiculumItem
     * @return \Illuminate\View\View
     */
    public function edit(CuriculumItem $curiculumItem)
    {
        $item = $curiculumItem;

        return view('backend.curiculum.edit-item', compact('item'));
    }

/**
     * Perbarui judul, deskripsi, dan urutan item kurikulum.
     *
     * @param \App\Http\Requests\CuriculumItemRequest $request
     * @param \App\Models\CuriculumItem $curiculumItem
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CuriculumItemRequest $request, CuriculumItem $curiculumItem)
    {
        $curiculumItem->update([...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.curiculum-section.index')
            ->with('success', flash_updated('Data kurikulum'));
    }

/**
     * Hapus item kurikulum dari database.
     *
     * @param \App\Models\CuriculumItem $curiculumItem
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(CuriculumItem $curiculumItem)
    {
        $curiculumItem->delete();

        return redirect()
            ->route('admin.curiculum-section.index')
            ->with('success', flash_deleted('Data kurikulum'));
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                CuriculumItem::whereKey($id)->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan item berhasil disimpan',
        ]);
    }

    public function toggleActive(CuriculumItem $curiculumItem)
    {
        $curiculumItem->is_active = ! $curiculumItem->is_active;
        $curiculumItem->save();

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $curiculumItem->is_active,
        ]);
    }
}
