<?php

namespace App\Http\Controllers;

use App\Models\Kursi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KursiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kursi = Kursi::with('bus')->get();
        return view('view_admin.kursi.index', compact('kursi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view_admin.kursi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_bus' => 'nullable|exists:bus,id_bus',
            'nomor_kursi' => 'nullable|string|max:5',
            'status' => ['required', Rule::in(['tersedia', 'dipesan'])],
        ]);

        Kursi::create($validated);

        return redirect()->route('kursi.index')->with('success', 'Kursi created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kursi = Kursi::with('bus')->findOrFail($id);
        return view('view_admin.kursi.show', compact('kursi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kursi = Kursi::findOrFail($id);
        return view('view_admin.kursi.edit', compact('kursi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kursi = Kursi::findOrFail($id);

        $validated = $request->validate([
            'id_bus' => 'nullable|exists:bus,id_bus',
            'nomor_kursi' => 'nullable|string|max:5',
            'status' => ['required', Rule::in(['tersedia', 'dipesan'])],
        ]);

        $kursi->update($validated);

        return redirect()->route('kursi.index')->with('success', 'Kursi updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kursi = Kursi::findOrFail($id);
        $kursi->delete();

        return redirect()->route('kursi.index')->with('success', 'Kursi deleted successfully.');
    }
}
