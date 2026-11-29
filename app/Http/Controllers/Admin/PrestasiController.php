<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Http\Requests\PrestasiRequest;


class PrestasiController extends Controller
{
/**
     * Tampilkan daftar prestasi santri dan pesantren terurut.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $prestasis = Prestasi::orderBy('urutan')->get();
        return view('backend.info-akademik.prestasi.index', compact('prestasis'));
    }

/**
     * Tampilkan formulir penambahan data prestasi baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.info-akademik.prestasi.create');
    }

/**
     * Simpan data judul dan deskripsi prestasi baru ke database.
     *
     * @param \App\Http\Requests\PrestasiRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(PrestasiRequest $request)
    {
        Prestasi::create($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_created('Prestasi'));
    }

/**
     * Tampilkan formulir penyuntingan data prestasi santri.
     *
     * @param \App\Models\Prestasi $prestasi
     * @return \Illuminate\View\View
     */
    public function edit(Prestasi $prestasi)
    {
        return view('backend.info-akademik.prestasi.edit', compact('prestasi'));
    }

/**
     * Perbarui data prestasi santri.
     *
     * @param \App\Http\Requests\PrestasiRequest $request
     * @param \App\Models\Prestasi $prestasi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(PrestasiRequest $request, Prestasi $prestasi)
    {
        $prestasi->update($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_updated('Prestasi'));
    }

/**
     * Hapus data prestasi santri dari database.
     *
     * @param \App\Models\Prestasi $prestasi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_deleted('Prestasi'));
    }
}
