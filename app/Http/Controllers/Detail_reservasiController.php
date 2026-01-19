<?php

namespace App\Http\Controllers;

use App\Models\Detail_reservasi;
use Illuminate\Http\Request;

class Detail_reservasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_reservasi = Detail_reservasi::with(['reservasi', 'kursi'])->get();
        return view('view_admin.detail_reservasi.index', compact('detailReservasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view_admin.detail_reservasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_reservasi' => 'nullable|exists:reservasi,id_reservasi',
            'id_kursi' => 'nullable|exists:kursi,id_kursi',
        ]);

        Detail_reservasi::create($validated);

        return redirect()->route('detail_reservasi.index')->with('success', 'Detail Reservasi created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detail_reservasi = Detail_reservasi::with(['reservasi', 'kursi'])->findOrFail($id);
        return view('view_admin.detail_reservasi.show', compact('detailReservasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detail_reservasi = Detail_reservasi::findOrFail($id);
        return view('view_admin.detail_reservasi.edit', compact('detailReservasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $detail_reservasi = Detail_reservasi::findOrFail($id);

        $validated = $request->validate([
            'id_reservasi' => 'nullable|exists:reservasi,id_reservasi',
            'id_kursi' => 'nullable|exists:kursi,id_kursi',
        ]);

        $detail_reservasi->update($validated);

        return redirect()->route('detail_reservasi.index')->with('success', 'Detail Reservasi updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail_reservasi = Detail_reservasi::findOrFail($id);
        $detail_reservasi->delete();

        return redirect()->route('detail_reservasi.index')->with('success', 'Detail Reservasi deleted successfully.');
    }
}
