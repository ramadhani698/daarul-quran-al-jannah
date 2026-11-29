<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KetuaAsramaRequest;
use App\Models\KetuaAsrama;

class KetuaAsramaController extends Controller
{
/**
     * Tampilkan daftar seluruh ketua asrama santri terurut.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $ketuaAsramas = KetuaAsrama::orderBy('urutan')->get();
        return view('backend.organisasi-santri.ketua-asrama.index', compact('ketuaAsramas'));
    }

/**
     * Tampilkan formulir penambahan data ketua asrama baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.organisasi-santri.ketua-asrama.create');
    }

/**
     * Simpan data nama asrama dan nama ketua baru ke database.
     *
     * @param \App\Http\Requests\KetuaAsramaRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(KetuaAsramaRequest $request)
    {
        KetuaAsrama::create([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_created('Ketua asrama'));
    }

/**
     * Tampilkan formulir edit ketua asrama santri.
     *
     * @param \App\Models\KetuaAsrama $ketuaAsrama
     * @return \Illuminate\View\View
     */
    public function edit(KetuaAsrama $ketuaAsrama)
    {
        return view('backend.organisasi-santri.ketua-asrama.edit', compact('ketuaAsrama'));
    }

/**
     * Perbarui nama asrama, nama ketua, icon, dan status aktif ketua asrama.
     *
     * @param \App\Http\Requests\KetuaAsramaRequest $request
     * @param \App\Models\KetuaAsrama $ketuaAsrama
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(KetuaAsramaRequest $request, KetuaAsrama $ketuaAsrama)
    {
        $ketuaAsrama->update([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_updated('Ketua asrama'));
    }

/**
     * Hapus data ketua asrama dari database.
     *
     * @param \App\Models\KetuaAsrama $ketuaAsrama
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(KetuaAsrama $ketuaAsrama)
    {
        $ketuaAsrama->delete();

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_deleted('Ketua asrama'));
    }
}
