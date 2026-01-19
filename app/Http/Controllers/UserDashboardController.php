<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['bus', 'reservasis'])
            ->whereNotNull('harga')
            ->where('harga', '>', 0)
            ->whereNotNull('asal')
            ->whereNotNull('tujuan')
            ->whereNotNull('tanggal');

        if ($request->has('asal') && $request->asal != '') {
            $query->where('asal', 'like', '%' . $request->asal . '%');
        }

        if ($request->has('tujuan') && $request->tujuan != '') {
            $query->where('tujuan', 'like', '%' . $request->tujuan . '%');
        }

        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Use id_jadwal for ordering since created_at doesn't exist
        $jadwals = $query->orderBy('id_jadwal', 'desc')->get();

        return view('view_user_login.dashboard_user', compact('jadwals'));
    }
}
