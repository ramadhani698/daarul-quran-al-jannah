<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Extracurricular;
use App\Models\ExtracurricularCategory;
use App\Constants\ExtracurricularConstants;
use App\Http\Requests\ExtracurricularRequest;
use Illuminate\Support\Str;

class ExtracurricularController extends Controller
{
/**
     * Tampilkan daftar seluruh kegiatan ekstrakurikuler beserta kategorinya.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $extracurriculars = Extracurricular::with('category')
            ->join('extracurricular_categories', 'extracurriculars.category_id', '=', 'extracurricular_categories.id')
            ->orderBy('extracurricular_categories.order', 'asc')
            ->orderBy('extracurriculars.order', 'asc')
            ->select('extracurriculars.*')
            ->get();

        return view('backend.extracurriculars.index', compact('extracurriculars'));
    }

/**
     * Tampilkan formulir pembuatan data ekstrakurikuler baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $categories = ExtracurricularCategory::orderBy('order')->get();

        return view('backend.extracurriculars.create', compact('categories'));
    }

/**
     * Simpan kegiatan ekstrakurikuler baru dan arahkan ke halaman edit untuk unggah galeri.
     *
     * @param \App\Http\Requests\ExtracurricularRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ExtracurricularRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);

        $extracurricular = Extracurricular::create($data);
        
        return redirect()
            ->route('admin.extracurriculars.edit', $extracurricular)
            ->with('success', flash_created('Ekskul') . ExtracurricularConstants::HINT_UPLOAD_GALLERY);
    }

/**
     * Tampilkan formulir edit data ekstrakurikuler dan galeri fotonya.
     *
     * @param \App\Models\Extracurricular $extracurricular
     * @return \Illuminate\View\View
     */
    public function edit(Extracurricular $extracurricular)
    {
        $categories = ExtracurricularCategory::orderBy('order')->get();

        $extracurricular->load('galleries');

        return view('backend.extracurriculars.edit', compact('extracurricular', 'categories'));
    }

/**
     * Perbarui data nama, kategori, deskripsi, dan jadwal kegiatan ekstrakurikuler.
     *
     * @param \App\Http\Requests\ExtracurricularRequest $request
     * @param \App\Models\Extracurricular $extracurricular
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ExtracurricularRequest $request, Extracurricular $extracurricular)
    {
        $data = $request->validated();

        $extracurricular->update($data);
        
        return redirect()
            ->route('admin.extracurriculars.index')
            ->with('success', flash_updated('Ekskul'));
    }

/**
     * Hapus kegiatan ekstrakurikuler dan seluruh relasi foto galerinya dari storage.
     *
     * @param \App\Models\Extracurricular $extracurricular
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        
        return redirect()
            ->route('admin.extracurriculars.index')
            ->with('success', flash_deleted('Ekskul'));
    }
}
