<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CharacterSection;
use App\Models\CharacterCarousel;
use App\Http\Requests\CharacterSectionRequest;


class CharacterSectionController extends Controller
{
/**
     * Tampilkan pengaturan header section pendidikan karakter dan daftar slidernya.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $section = CharacterSection::first();
        $carousels = CharacterCarousel::orderBy('order')->get();

        return view('backend.character.index', compact('section', 'carousels'));
    }

/**
     * Tampilkan formulir inisialisasi section pendidikan karakter baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.character.create');
    }

/**
     * Simpan teks judul dan deskripsi header section pendidikan karakter.
     *
     * @param \App\Http\Requests\CharacterSectionRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CharacterSectionRequest $request)
    {
        CharacterSection::create($request->validated());

        return redirect()
            ->route('admin.character-section.index')
            ->with('success', flash_created('Pendidikan Berkarakter'));
    }

/**
     * Tampilkan formulir penyuntingan header section pendidikan karakter.
     *
     * @param \App\Models\CharacterSection $characterSection
     * @return \Illuminate\View\View
     */
    public function edit(CharacterSection $characterSection)
    {
        return view('backend.character.edit', compact('characterSection'));
    }

/**
     * Perbarui judul dan deskripsi header section pendidikan karakter.
     *
     * @param \App\Http\Requests\CharacterSectionRequest $request
     * @param \App\Models\CharacterSection $characterSection
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CharacterSectionRequest $request, CharacterSection $characterSection)
    {
        $characterSection->update($request->validated());

        return redirect()
            ->route('admin.character-section.index')
            ->with('success', flash_updated('Pendidikan Berkarakter'));
    }

}
