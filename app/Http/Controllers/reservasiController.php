<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class reservasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservasi = Reservasi::with(['pelanggan', 'jadwal'])->get();
        return view('view_admin.reservasi.index', compact('reservasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view_admin.reservasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:pelanggan,id_pelanggan',
            'id_jadwal' => 'nullable|exists:jadwal,id_jadwal',

            'tanggal_reservasi' => 'nullable|date',
            'total_harga' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(['pending', 'lunas', 'batal'])],
        ]);

        Reservasi::create($validated);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reservasi = Reservasi::with(['pelanggan', 'jadwal'])->findOrFail($id);
        return view('view_admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reservasi = Reservasi::findOrFail($id);
        return view('view_admin.reservasi.edit', compact('reservasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:pelanggan,id_pelanggan',
            'id_jadwal' => 'nullable|exists:jadwal,id_jadwal',

            'tanggal_reservasi' => 'nullable|date',
            'total_harga' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(['pending', 'lunas', 'batal'])],
        ]);

        $reservasi->update($validated);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->delete();

        return redirect()->route('reservasi.index')->with('success', 'Reservasi deleted successfully.');
    }
}
