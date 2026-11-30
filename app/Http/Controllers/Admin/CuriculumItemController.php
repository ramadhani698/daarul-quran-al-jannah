<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
        CuriculumItem::create([...$request->validated(),
            'is_active' => $request->boolean('is_active'),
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
}
