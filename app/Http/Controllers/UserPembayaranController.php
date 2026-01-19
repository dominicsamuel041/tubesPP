<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPembayaranController extends Controller
{
    public function show($id)
    {
        $user = Auth::user();
        $pelanggan = Pelanggan::where('id_user', $user->id_user)->first();

        if (!$pelanggan) {
            return redirect()->route('user.reservasi.index')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pembayaran = Pembayaran::with(['reservasi.jadwal.bus', 'reservasi.pelanggan'])
            ->whereHas('reservasi', function ($query) use ($pelanggan) {
                $query->where('id_pelanggan', $pelanggan->id_pelanggan);
            })
            ->findOrFail($id);

        return view('view_user_login.pembayaran_detail', compact('pembayaran'));
    }
}
