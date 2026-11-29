<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluasi;
use App\Http\Requests\EvaluasiRequest;

class EvaluasiController extends Controller
{
/**
     * Tampilkan daftar evaluasi akademik yang dikelompokkan ke kolom kiri dan kolom kanan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $items = Evaluasi::orderBy('urutan')->get();
        return view('backend.info-akademik.evaluasi.index', compact('items'));
    }

/**
     * Tampilkan formulir pembuatan evaluasi akademik baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.info-akademik.evaluasi.create');
    }

/**
     * Simpan rekaman evaluasi akademik baru ke database.
     *
     * @param \App\Http\Requests\EvaluasiRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(EvaluasiRequest $request)
    {
        Evaluasi::create($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_created('Data evaluasi'));
    }

/**
     * Tampilkan formulir penyuntingan evaluasi akademik.
     *
     * @param \App\Models\Evaluasi $evaluasi
     * @return \Illuminate\View\View
     */
    public function edit(Evaluasi $evaluasi)
    {
        return view('backend.info-akademik.evaluasi.edit', compact('evaluasi'));
    }

/**
     * Perbarui data kolom, judul, dan deskripsi evaluasi akademik.
     *
     * @param \App\Http\Requests\EvaluasiRequest $request
     * @param \App\Models\Evaluasi $evaluasi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(EvaluasiRequest $request, Evaluasi $evaluasi)
    {
        $evaluasi->update($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_updated('Data evaluasi'));
    }

/**
     * Hapus evaluasi akademik dari database.
     *
     * @param \App\Models\Evaluasi $evaluasi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Evaluasi $evaluasi)
    {
        $evaluasi->delete();

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_deleted('Data evaluasi'));
    }
}