<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Alumni;
use App\Http\Requests\AlumniRequest;
use Illuminate\Support\Facades\Storage;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $isSortable = in_array($request->tipe, ['sebaran', 'kiprah'], true);

        $query = Alumni::orderBy('tipe')->orderBy('urutan')->orderBy('id');

        if ($isSortable) {
            $query->where('tipe', $request->tipe);
        }

        $alumnis = $isSortable ? $query->get() : $query->paginate(10)->withQueryString();

        return view('backend.alumni.index', compact('alumnis', 'isSortable'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.alumni.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AlumniRequest $request)
    {
        $data = $request->validated();

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alumni', 'public');
        }

        // Checkbox is_active — jika tidak dicentang, nilainya null
        $data['is_active'] = $request->boolean('is_active');

        Alumni::create($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni berhasil ditambahkan.');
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
    public function edit(Alumni $alumni)
    {
        return view('backend.alumni.edit', compact('alumni'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AlumniRequest $request, Alumni $alumni)
    {
        $data = $request->validated();

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            if ($alumni->foto) {
                Storage::disk('public')->delete($alumni->foto);
            }
            $data['foto'] = $request->file('foto')->store('alumni', 'public');
        } else {
            unset($data['foto']);
        }

        $data['is_active'] = $request->boolean('is_active');

        // Kalau tipe diganti, taruh di urutan paling akhir tipe yang baru
        if ($data['tipe'] !== $alumni->tipe) {
            $data['urutan'] = (Alumni::where('tipe', $data['tipe'])->max('urutan') ?? 0) + 1;
        }

        $alumni->update($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumni $alumni)
    {
        // Hapus foto dari storage
        if ($alumni->foto) {
            Storage::disk('public')->delete($alumni->foto);
        }

        $alumni->delete();

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni berhasil dihapus.');
    }

    // Toggle is_active via AJAX / inline button
    public function toggleActive(Alumni $alumni)
    {
        $alumni->update(['is_active' => !$alumni->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $alumni->is_active,
        ]);
    }

    // Update urutan via SortableJS
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array|min:1',
            'order.*' => ['integer', 'distinct', Rule::exists((new Alumni)->getTable(), 'id')],
        ]);

        $ids  = $request->order;
        $tipe = Alumni::whereIn('id', $ids)->distinct()->pluck('tipe');

        // Pengaman: harus satu tipe & mencakup semua alumni di tipe itu
        if ($tipe->count() !== 1 || Alumni::where('tipe', $tipe->first())->count() !== count($ids)) {
            return response()->json(['message' => 'Urutan tidak valid. Muat ulang halaman.'], 422);
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Alumni::whereKey($id)->update(['urutan' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Urutan alumni berhasil disimpan']);
    }
}
