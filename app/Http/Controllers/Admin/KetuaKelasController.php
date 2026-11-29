<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KetuaKelasRequest;
use App\Models\KetuaKelas;

class KetuaKelasController extends Controller
{
/**
     * Tampilkan daftar ketua kelas santri per jenjang terurut.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $ketuaKelas = KetuaKelas::orderBy('urutan')->get();
        return view('backend.organisasi-santri.ketua-kelas.index', compact('ketuaKelas'));
    }

/**
     * Tampilkan formulir penambahan ketua kelas baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.organisasi-santri.ketua-kelas.create');
    }

/**
     * Simpan nama kelas dan nama ketua kelas santri baru.
     *
     * @param \App\Http\Requests\KetuaKelasRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(KetuaKelasRequest $request)
    {
        KetuaKelas::create([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_created('Ketua kelas'));
    }

/**
     * Tampilkan formulir edit informasi ketua kelas santri.
     *
     * @param \App\Models\KetuaKelas $ketua_kelas
     * @return \Illuminate\View\View
     */
    public function edit(KetuaKelas $ketua_kelas)
    {
        return view('backend.organisasi-santri.ketua-kelas.edit', ['ketua' => $ketua_kelas]);
    }

/**
     * Perbarui nama kelas, nama ketua kelas, icon, dan status keaktifan.
     *
     * @param \App\Http\Requests\KetuaKelasRequest $request
     * @param \App\Models\KetuaKelas $ketua_kelas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(KetuaKelasRequest $request, KetuaKelas $ketua_kelas)
    {
        $ketua_kelas->update([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_updated('Ketua kelas'));
    }

/**
     * Hapus data ketua kelas dari database.
     *
     * @param \App\Models\KetuaKelas $ketua_kelas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(KetuaKelas $ketua_kelas)
    {
        $ketua_kelas->delete();

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_deleted('Ketua kelas'));
    }
}
