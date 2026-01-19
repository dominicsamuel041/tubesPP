<?php

namespace App\Http\Controllers;

use App\Models\TitikJemput;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class TitikJemputController extends Controller
{
    public function index()
    {
        $titik_jemput = TitikJemput::with('jadwal.bus')->orderBy('id_jadwal')->orderBy('tipe')->orderBy('urutan')->get();
        return view('view_admin.titik_jemput.index', compact('titik_jemput'));
    }

    public function create()
    {
        $jadwals = Jadwal::with('bus')->get();
        return view('view_admin.titik_jemput.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'nama_titik' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'tipe' => 'required|in:berangkat,tiba',
            'jam' => 'nullable|date_format:H:i',
            'urutan' => 'required|integer|min:1',
            'aktif' => 'required|boolean',
        ]);

        TitikJemput::create($validated);

        return redirect()->route('titik_jemput.index')->with('success', 'Titik jemput berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $titik = TitikJemput::findOrFail($id);
        $jadwals = Jadwal::with('bus')->get();
        return view('view_admin.titik_jemput.edit', compact('titik', 'jadwals'));
    }

    public function update(Request $request, $id)
    {
        $titik = TitikJemput::findOrFail($id);

        $validated = $request->validate([
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'nama_titik' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'tipe' => 'required|in:berangkat,tiba',
            'jam' => 'nullable|date_format:H:i',
            'urutan' => 'required|integer|min:1',
            'aktif' => 'required|boolean',
        ]);

        $titik->update($validated);

        return redirect()->route('titik_jemput.index')->with('success', 'Titik jemput berhasil diupdate.');
    }

    public function destroy($id)
    {
        $titik = TitikJemput::findOrFail($id);
        $titik->delete();

        return redirect()->route('titik_jemput.index')->with('success', 'Titik jemput berhasil dihapus.');
    }
}
