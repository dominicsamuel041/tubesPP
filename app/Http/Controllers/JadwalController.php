<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwal = Jadwal::with('bus')->get();
        return view('view_admin.jadwal.index', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view_admin.jadwal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_bus' => 'nullable|exists:bus,id_bus',
            'asal' => 'nullable|string|max:50',
            'tujuan' => 'nullable|string|max:50',
            'tanggal' => 'nullable|date',
            'jam_berangkat' => 'nullable',
            'harga' => 'nullable|numeric|min:0',
        ]);

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jadwal = Jadwal::with('bus')->findOrFail($id);
        return view('view_admin.jadwal.show', compact('jadwal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('view_admin.jadwal.edit', compact('jadwal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'id_bus' => 'nullable|exists:bus,id_bus',
            'asal' => 'nullable|string|max:50',
            'tujuan' => 'nullable|string|max:50',
            'tanggal' => 'nullable|date',
            'jam_berangkat' => 'nullable',
            'harga' => 'nullable|numeric|min:0',
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal deleted successfully.');
    }
}
