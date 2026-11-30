<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Stat;
use App\Http\Requests\StatRequest;

class StatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stats = Stat::ordered()->get();

        return view('backend.stats.index', compact('stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nextOrder = Stat::max('order') + 1;
        return view('backend.stats.create', compact('nextOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AlumniRequest $request)
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['urutan'] = (Alumni::where('tipe', $data['tipe'])->max('urutan') ?? 0) + 1;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alumni', 'public');
        }

        Alumni::create($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Alumni Berhasil Ditambahkan');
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
    public function edit(Stat $stat)
    {
        return view('backend.stats.edit', compact('stat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StatRequest $request, Stat $stat)
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        $stat->update($data);

        return redirect()
            ->route('admin.stats.index')
            ->with('success', 'Statistik Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stat $stat)
    {
        $stat->delete();

        return redirect()
            ->route('admin.stats.index')
            ->with('success', 'Statistik Berhasil Dihapus');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                Stat::whereKey($id)->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan statistik berhasil disimpan',
        ]);
    }

    public function toggleActive(Stat $stat)
    {
        $stat->is_active = ! $stat->is_active;
        $stat->save();

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $stat->is_active,
        ]);
    }
}
