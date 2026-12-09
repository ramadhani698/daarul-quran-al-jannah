<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalHarianRequest;
use App\Models\JadwalHarian;
use App\Traits\HandlesReorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalHarianController extends Controller
{
    use HandlesReorder;

    /**
     * Tampilkan daftar kegiatan jadwal harian santri terurut.
     *
     * @return View
     */
    public function index(): View
    {
        $jadwals = JadwalHarian::orderBy('urutan')->get();
        return view('backend.info-akademik.jadwal-harian.index', compact('jadwals'));
    }

    /**
     * Tampilkan formulir penambahan jadwal kegiatan harian baru.
     *
     * @return View
     */
    public function create(): View
    {
        return view('backend.info-akademik.jadwal-harian.create');
    }

    /**
     * Simpan jadwal kegiatan harian baru ke database.
     *
     * @param JadwalHarianRequest $request
     * @return RedirectResponse
     */
    public function store(JadwalHarianRequest $request): RedirectResponse
    {
        $urutanTerakhir = JadwalHarian::max('urutan') ?? 0;
        $data = $request->validated();
        $data['urutan'] = $urutanTerakhir + 1;

        JadwalHarian::create($data);

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_created('Jadwal'));
    }

    /**
     * Tampilkan formulir penyuntingan jadwal kegiatan harian santri.
     *
     * @param JadwalHarian $jadwalHarian
     * @return View
     */
    public function edit(JadwalHarian $jadwalHarian): View
    {
        return view('backend.info-akademik.jadwal-harian.edit', compact('jadwalHarian'));
    }

    /**
     * Perbarui rentang waktu dan deskripsi kegiatan harian santri.
     *
     * @param JadwalHarianRequest $request
     * @param JadwalHarian $jadwalHarian
     * @return RedirectResponse
     */
    public function update(JadwalHarianRequest $request, JadwalHarian $jadwalHarian): RedirectResponse
    {
        $jadwalHarian->update($request->validated());

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_updated('Jadwal'));
    }

    /**
     * Hapus rekaman jadwal harian dari database.
     *
     * @param JadwalHarian $jadwalHarian
     * @return RedirectResponse
     */
    public function destroy(JadwalHarian $jadwalHarian): RedirectResponse
    {
        $jadwalHarian->delete();

        return redirect()
            ->route('admin.info-akademik.index')
            ->with('success', flash_deleted('Jadwal'));
    }

    /**
     * Perbarui urutan kegiatan jadwal harian via AJAX reorder.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => ['integer', 'distinct', Rule::exists((new JadwalHarian)->getTable(), 'id')],
        ]);

        DB::transaction(function () use ($request) {
            $this->reorderModels(JadwalHarian::class, $request->order, 'urutan');
        });

        return response()->json([
            'success' => true,
            'message' => 'Urutan jadwal berhasil disimpan',
        ]);
    }
}
