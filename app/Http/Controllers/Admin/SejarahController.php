<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sejarah;
use App\Http\Requests\SejarahRequest;


class SejarahController extends Controller
{
/**
     * Tampilkan daftar konten sejarah pondok (kategori pesantren dan yayasan).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $sejarahs = Sejarah::with('images')->get()->keyBy('tipe');

        return view('backend.sejarah.index', [
            'sejarahs' => $sejarahs,
            'tipeLabels' => Sejarah::TIPE_LABELS,
        ]);
    }

/**
     * Tampilkan formulir pembuatan narasi sejarah pondok baru.
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $tipe = $request->query('tipe');

        abort_unless(in_array($tipe, [Sejarah::TIPE_PESANTREN, Sejarah::TIPE_YAYASAN]), 404);
        abort_if(Sejarah::where('tipe', $tipe)->exists(), 404, 'Data sudah ada.');

        return view('backend.sejarah.create', [
            'tipe' => $tipe,
            'label' => Sejarah::TIPE_LABELS[$tipe],
        ]);
    }

/**
     * Simpan narasi sejarah pondok/yayasan baru ke database.
     *
     * @param \App\Http\Requests\SejarahRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(SejarahRequest $request)
    {
        $sejarah = Sejarah::create($request->validated());

        return redirect()
            ->route('admin.sejarah.index')
            ->with('success', flash_created("Konten \"{$sejarah->judul}\""));
    }

/**
     * Tampilkan formulir edit konten sejarah dan galeri foto carouselnya.
     *
     * @param \App\Models\Sejarah $sejarah
     * @return \Illuminate\View\View
     */
    public function edit(Sejarah $sejarah)
    {
        $sejarah->load('images');

        return view('backend.sejarah.edit', compact('sejarah'));
    }

/**
     * Perbarui narasi dan judul sejarah pondok.
     *
     * @param \App\Http\Requests\SejarahRequest $request
     * @param \App\Models\Sejarah $sejarah
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(SejarahRequest $request, Sejarah $sejarah)
    {
        $sejarah->update($request->validated());

        return redirect()
            ->route('admin.sejarah.index')
            ->with('success', flash_updated("Konten \"{$sejarah->judul}\""));
       }

}
