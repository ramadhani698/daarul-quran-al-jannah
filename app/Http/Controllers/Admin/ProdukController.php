<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::orderBy('urutan')->orderBy('id')->get();

        return view('backend.produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProdukRequest $request)
    {
        $data = $request->validated();

        $data['urutan'] = (Produk::max('urutan') ?? 0) + 1;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view('backend.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProdukRequest $request, Produk $produk)
    {
        $data = $request->validated();

        if($request->hasFile('gambar')) {
            // hapus gambar lama
            if($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            // simpan gambar baru
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        } else {
            // pertahankan gambar lama
            unset($data['gambar']);
        }

        $produk->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => ['required', 'array', 'min:1'],
            'order.*' => ['integer', 'distinct', 'exists:produks,id'],
        ]);

        // Pengaman: harus mencakup semua produk, kalau nggak urutannya bisa tabrakan
        if (count($request->order) !== Produk::count()) {
            return response()->json(['message' => 'Urutan tidak valid. Muat ulang halaman.'], 422);
        }

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                Produk::whereKey($id)->update(['urutan' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan produk berhasil disimpan',
        ]);
    }

    public function toggleActive(Produk $produk)
    {
        $produk->is_active = ! $produk->is_active;
        $produk->save();

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $produk->is_active,
        ]);
    }
}
