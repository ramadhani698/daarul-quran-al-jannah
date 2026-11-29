<?php

namespace App\Http\Controllers\Admin;

use App\Actions\StoreMudabbirBulkAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\MudabbirRequest;
use App\Models\Mudabbir;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MudabbirController extends Controller
{
    /**
     * Tampilkan daftar mudabbir kamar yang dikelompokkan berdasarkan nama kamar.
     *
     * @return View
     */
    public function index(): View
    {
        $mudabbir = Mudabbir::orderBy('kamar')->orderBy('urutan')->get()->groupBy('kamar');
        return view('backend.organisasi-santri.mudabbir.index', compact('mudabbir'));
    }

    /**
     * Tampilkan formulir input massal (bulk input) nama-nama mudabbir kamar.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.organisasi-santri.mudabbir.create');
    }

    /**
     * Simpan baris-baris nama mudabbir kamar secara massal (bulk insert) via Action class.
     *
     * @param MudabbirRequest $request
     * @param StoreMudabbirBulkAction $bulkAction
     * @return RedirectResponse
     */
    public function store(MudabbirRequest $request, StoreMudabbirBulkAction $bulkAction): RedirectResponse
    {
        $bulkAction->execute([
            'kamar'     => $request->validated('kamar'),
            'nama_list' => $request->validated('nama_list'),
            'aktif'     => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_created('Mudabbir'));
    }

    /**
     * Tampilkan formulir edit seorang mudabbir kamar.
     *
     * @param Mudabbir $mudabbir
     * @return View
     */
    public function edit(Mudabbir $mudabbir): View
    {
        return view('backend.organisasi-santri.mudabbir.edit', compact('mudabbir'));
    }

    /**
     * Perbarui nama, kamar, dan status aktif mudabbir kamar.
     *
     * @param MudabbirRequest $request
     * @param Mudabbir $mudabbir
     * @return RedirectResponse
     */
    public function update(MudabbirRequest $request, Mudabbir $mudabbir): RedirectResponse
    {
        $mudabbir->update([
            'nama'  => $request->validated('nama'),
            'kamar' => $request->validated('kamar'),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_updated('Mudabbir'));
    }

    /**
     * Hapus data mudabbir kamar dari database.
     *
     * @param Mudabbir $mudabbir
     * @return RedirectResponse
     */
    public function destroy(Mudabbir $mudabbir): RedirectResponse
    {
        $mudabbir->delete();

        return redirect()->route('admin.organisasi-santri.index')
            ->with('success', flash_deleted('Mudabbir'));
    }
}
