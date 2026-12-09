<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ExtracurricularCategoryRequest;
use App\Models\ExtracurricularCategory;

class ExtracurricularCategoryController extends Controller
{
/**
     * Tampilkan daftar kategori ekstrakurikuler beserta jumlah kegiatan terkait.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $categories = ExtracurricularCategory::orderBy('order')->get();

        return view('backend.extracurricular-categories.index', compact('categories'));
    }

/**
     * Tampilkan formulir penambahan kategori ekstrakurikuler baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.extracurricular-categories.create');
    }

/**
     * Simpan nama kategori ekstrakurikuler baru ke database.
     *
     * @param \App\Http\Requests\ExtracurricularCategoryRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ExtracurricularCategoryRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);
        $data['order'] = (ExtracurricularCategory::max('order') ?? 0) + 1;

        ExtracurricularCategory::create($data);

        return redirect()
            ->route('admin.extracurricular-categories.index')
            ->with('success', flash_created('Kategori'));
    }

/**
     * Tampilkan formulir penyuntingan nama kategori ekstrakurikuler.
     *
     * @param \App\Models\ExtracurricularCategory $category
     * @return \Illuminate\View\View
     */
    public function edit(ExtracurricularCategory $category)
    {
        return view('backend.extracurricular-categories.edit', compact('category'));
    }

/**
     * Perbarui nama kategori ekstrakurikuler.
     *
     * @param \App\Http\Requests\ExtracurricularCategoryRequest $request
     * @param \App\Models\ExtracurricularCategory $category
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ExtracurricularCategoryRequest $request, ExtracurricularCategory $category)
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return redirect()
            ->route('admin.extracurricular-categories.index')
            ->with('success', flash_updated('Kategori'));
    }

/**
     * Hapus kategori ekstrakurikuler dari database.
     *
     * @param \App\Models\ExtracurricularCategory $category
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ExtracurricularCategory $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.extracurricular-categories.index')
            ->with('success', flash_deleted('Kategori'));
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                ExtracurricularCategory::whereKey($id)->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan kategori berhasil disimpan',
        ]);
    }
}