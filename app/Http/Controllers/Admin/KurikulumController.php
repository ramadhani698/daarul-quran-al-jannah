<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use App\Http\Requests\KurikulumRequest;

class KurikulumController extends Controller
{
/**
     * Tampilkan daftar kurikulum yang dikelompokkan ke kolom kiri dan kanan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $items = Kurikulum::orderBy('urutan')->get();
        return view('backend.info-akademik.kurikulum.index', compact('items'));
    }

/**
     * Tampilkan formulir pembuatan item kurikulum baru beserta input poin dinamis.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.info-akademik.kurikulum.create');
    }

/**
     * Simpan data kurikulum dan array poin-poinnya ke database.
     *
     * @param \App\Http\Requests\KurikulumRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(KurikulumRequest $request)
    {
        Kurikulum::create($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_created('Data kurikulum'));
    }

/**
     * Tampilkan formulir edit kurikulum dan poin-poin pembelajarannya.
     *
     * @param \App\Models\Kurikulum $kurikulum
     * @return \Illuminate\View\View
     */
    public function edit(Kurikulum $kurikulum)
    {
        return view(
            'backend.info-akademik.kurikulum.edit',
            compact('kurikulum')
        );
    }

/**
     * Perbarui judul kurikulum, tipe kolom, dan daftar poin pembelajarannya.
     *
     * @param \App\Http\Requests\KurikulumRequest $request
     * @param \App\Models\Kurikulum $kurikulum
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(KurikulumRequest $request, Kurikulum $kurikulum)
    {
        $kurikulum->update($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_updated('Data kurikulum'));
    }

/**
     * Hapus item kurikulum dari database.
     *
     * @param \App\Models\Kurikulum $kurikulum
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Kurikulum $kurikulum)
    {
        $kurikulum->delete();

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_deleted('Data kurikulum'));
    }
}