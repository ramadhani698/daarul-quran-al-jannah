<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OstdaquPositionRequest;
use App\Models\OstdaquPosition;

class OstdaquPositionController extends Controller
{
/**
     * Tampilkan daftar posisi struktur organisasi OSTDAQU terurut.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $positions = OstdaquPosition::orderBy('tipe')->orderBy('urutan')->get();
        return view('backend.organisasi-santri.ostdaqu.index', compact('positions'));
    }

/**
     * Tampilkan formulir penambahan personil pengurus OSTDAQU baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.organisasi-santri.ostdaqu.create');
    }

/**
     * Simpan personil dan jabatan OSTDAQU baru ke database.
     *
     * @param \App\Http\Requests\OstdaquPositionRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(OstdaquPositionRequest $request)
    {
        OstdaquPosition::create([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_created('Jabatan OSTDAQU'));
    }

/**
     * Tampilkan formulir penyuntingan personil jabatan OSTDAQU.
     *
     * @param \App\Models\OstdaquPosition $ostdaqu
     * @return \Illuminate\View\View
     */
    public function edit(OstdaquPosition $ostdaqu)
    {
        return view('backend.organisasi-santri.ostdaqu.edit', compact('ostdaqu'));
    }

/**
     * Perbarui data personil, jabatan, icon, tipe, dan status aktif OSTDAQU.
     *
     * @param \App\Http\Requests\OstdaquPositionRequest $request
     * @param \App\Models\OstdaquPosition $ostdaqu
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(OstdaquPositionRequest $request, OstdaquPosition $ostdaqu)
    {
        $ostdaqu->update([
            ...$request->validated(),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_updated('Jabatan OSTDAQU'));
    }

/**
     * Hapus posisi kepengurusan OSTDAQU dari database.
     *
     * @param \App\Models\OstdaquPosition $ostdaqu
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(OstdaquPosition $ostdaqu)
    {
        $ostdaqu->delete();

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_deleted('Jabatan OSTDAQU'));
    }
}
