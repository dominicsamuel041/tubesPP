<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class pembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayaran = Pembayaran::with('reservasi')->get();
        return view('view_admin.pembayaran.index', compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view_admin.pembayaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_reservasi' => 'nullable|exists:reservasi,id_reservasi',
            'metode_pembayaran' => 'nullable|string|max:30',
            'tanggal_bayar' => 'nullable|date',
            'jumlah_bayar' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(['menunggu', 'berhasil', 'gagal'])],
        ]);

        Pembayaran::create($validated);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pembayaran = Pembayaran::with('reservasi')->findOrFail($id);
        return view('view_admin.pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        return view('view_admin.pembayaran.edit', compact('pembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $validated = $request->validate([
            'id_reservasi' => 'nullable|exists:reservasi,id_reservasi',
            'metode_pembayaran' => 'nullable|string|max:30',
            'tanggal_bayar' => 'nullable|date',
            'jumlah_bayar' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(['menunggu', 'berhasil', 'gagal'])],
        ]);

        $pembayaran->update($validated);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran deleted successfully.');
    }
}
