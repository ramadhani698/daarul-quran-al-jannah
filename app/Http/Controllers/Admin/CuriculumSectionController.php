<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CuriculumSectionRequest;
use App\Models\CuriculumSection;
use App\Constants\InfoAkademikConstants;
use App\Models\CuriculumItem;


class CuriculumSectionController extends Controller
{
/**
     * Tampilkan informasi section utama kurikulum beserta daftar item kurikulumnya.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $section = CuriculumSection::first();
        $items = CuriculumItem::orderBy('order')->get();
        return view('backend.curiculum.index', compact('section', 'items'));
    }

/**
     * Tampilkan formulir pembuatan section kurikulum jika belum ada.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.curiculum.create');
    }

/**
     * Simpan data konfigurasi section kurikulum baru.
     *
     * @param \App\Http\Requests\CuriculumSectionRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CuriculumSectionRequest $request)
    {
        CuriculumSection::create($request->validated());

        return redirect()
            ->route('admin.curiculum-section.index')
            ->with('success', flash_created('Section'));
    }

/**
     * Tampilkan formulir edit section kurikulum.
     *
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit()
    {
        $section = CuriculumSection::first();

        if (!$section) {
            return redirect()
                ->route('admin.curiculum-section.index')
                ->with('error', InfoAkademikConstants::MSG_SECTION_NOT_CREATED);
        }

        return view('backend.curiculum.edit', compact('section'));
    }

/**
     * Perbarui judul dan deskripsi section kurikulum.
     *
     * @param \App\Http\Requests\CuriculumSectionRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CuriculumSectionRequest $request)
    {
        $section = CuriculumSection::first();

        if (!$section) {
            return redirect()
                ->route('admin.curiculum-section.index')
                ->with('error', InfoAkademikConstants::MSG_SECTION_NOT_FOUND);
        }

        $section->update($request->validated());

        return redirect()
            ->route('admin.curiculum-section.index')
            ->with('success', flash_updated('Section'));

    }

}
