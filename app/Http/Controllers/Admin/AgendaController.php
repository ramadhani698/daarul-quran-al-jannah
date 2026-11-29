<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Http\Requests\AgendaRequest;

class AgendaController extends Controller
{
/**
     * Tampilkan daftar seluruh agenda akademik terurut berdasarkan urutan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $agendas = Agenda::orderBy('urutan')->get();
        return view('backend.info-akademik.agenda.index', compact('agendas'));
    }

/**
     * Tampilkan formulir pembuatan data agenda baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.info-akademik.agenda.create');
    }

/**
     * Simpan data agenda akademik baru ke database.
     *
     * @param \App\Http\Requests\AgendaRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(AgendaRequest $request)
    {
        Agenda::create($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_created('Agenda'));
    }

/**
     * Tampilkan formulir penyuntingan data agenda akademik.
     *
     * @param \App\Models\Agenda $agenda
     * @return \Illuminate\View\View
     */
    public function edit(Agenda $agenda)
    {
        return view('backend.info-akademik.agenda.edit', compact('agenda'));
    }

/**
     * Perbarui data agenda akademik yang ada di database.
     *
     * @param \App\Http\Requests\AgendaRequest $request
     * @param \App\Models\Agenda $agenda
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(AgendaRequest $request, Agenda $agenda)
    {
        $agenda->update($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_updated('Agenda'));
    }

/**
     * Hapus rekaman data agenda akademik dari database.
     *
     * @param \App\Models\Agenda $agenda
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_deleted('Agenda'));
    }
}
