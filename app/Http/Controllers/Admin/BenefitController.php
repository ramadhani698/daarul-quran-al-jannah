<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BenefitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Benefit;
use App\Models\BenefitImage;



class BenefitController extends Controller
{
/**
     * Tampilkan daftar seluruh poin benefit/keunggulan pesantren.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $items = Benefit::orderBy('order')->get();

        $images = BenefitImage::all()->keyBy('position');

        $imageCount = BenefitImage::count();

        return view('backend.benefit.index', compact('items', 'images', 'imageCount'));
    }

/**
     * Tampilkan formulir pembuatan poin benefit baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('backend.benefit.create');
    }

/**
     * Simpan data poin benefit baru ke dalam database.
     *
     * @param \App\Http\Requests\BenefitRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(BenefitRequest $request)
    {
        $data = $request->validated();
        $data['order'] = (Benefit::max('order') ?? 0) + 1;

        Benefit::create($data);

        return redirect()
            ->route('admin.benefit.index')
            ->with('success', flash_created('Benefit'));
    }

/**
     * Tampilkan formulir edit poin benefit pesantren.
     *
     * @param \App\Models\Benefit $benefit
     * @return \Illuminate\View\View
     */
    public function edit(Benefit $benefit)
    {
        return view('backend.benefit.edit', compact('benefit'));
    }

/**
     * Perbarui data judul dan deskripsi poin benefit.
     *
     * @param \App\Http\Requests\BenefitRequest $request
     * @param \App\Models\Benefit $benefit
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(BenefitRequest $request, Benefit $benefit)
    {
        $benefit->update($request->validated());

        return redirect()
            ->route('admin.benefit.index')
            ->with('success', flash_updated('Benefit'));
    }

/**
     * Hapus poin benefit pesantren dari database.
     *
     * @param \App\Models\Benefit $benefit
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Benefit $benefit)
    {
        $benefit->delete();

        return redirect()
            ->route('admin.benefit.index')
            ->with('success', flash_deleted('Benefit'));
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                Benefit::whereKey($id)->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan benefit berhasil disimpan',
        ]);
    }
}
