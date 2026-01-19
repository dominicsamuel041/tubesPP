<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Jadwal;
use App\Models\Pelanggan;
use App\Models\TitikJemput;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReservasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pelanggan = Pelanggan::where('id_user', $user->id_user)->first();

        $reservasis = collect();
        if ($pelanggan) {
            $reservasis = Reservasi::where('id_pelanggan', $pelanggan->id_pelanggan)
                ->with(['jadwal.bus', 'pembayaran'])
                ->orderBy('id_reservasi', 'desc')
                ->get();
        }

        return view('view_user_login.reservasi', compact('reservasis'));
    }

    public function create(Request $request)
    {
        $jadwal_id = $request->query('jadwal_id');
        if (!$jadwal_id) {
            return redirect()->route('user.dashboard')->with('error', 'Silakan pilih jadwal terlebih dahulu.');
        }

        $jadwal = Jadwal::with(['bus', 'reservasis'])->findOrFail($jadwal_id);

        // Check if seats are available
        if ($jadwal->sisa_kursi <= 0) {
            return redirect()->route('user.dashboard')->with('error', 'Maaf, bus untuk jadwal ini sudah penuh.');
        }

        // Fetch active pickup and dropoff points for this schedule
        $titikBerangkat = TitikJemput::where('id_jadwal', $jadwal_id)
            ->where('tipe', 'berangkat')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get();

        $titikTiba = TitikJemput::where('id_jadwal', $jadwal_id)
            ->where('tipe', 'tiba')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view('view_user_login.create_reservation', compact('jadwal', 'titikBerangkat', 'titikTiba'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'id_titik_berangkat' => 'nullable|exists:titik_jemput,id_titik',
            'id_titik_tiba' => 'nullable|exists:titik_jemput,id_titik',
            'metode_pembayaran' => 'required|in:transfer_bank,e_wallet,qris,minimarket',
        ]);

        $user = Auth::user();

        // Check seat availability before creating reservation
        $jadwal = Jadwal::with(['bus', 'reservasis'])->findOrFail($request->id_jadwal);

        if ($jadwal->sisa_kursi <= 0) {
            return redirect()->route('user.dashboard')->with('error', 'Maaf, kursi sudah habis untuk jadwal ini.');
        }

        // Find or create Pelanggan profile
        $pelanggan = Pelanggan::firstOrCreate(
            ['id_user' => $user->id_user],
            [
                'nama_pelanggan' => $user->email ?? 'User', // Fallback
                'email' => $user->email,
                // Add default values for other fields if strict mode is on or nullable is false
                'no_hp' => '-',
                'alamat' => '-',
            ]
        );

        $jadwal = Jadwal::findOrFail($request->id_jadwal);

        // Create Reservasi
        $reservasi = new Reservasi();
        $reservasi->id_pelanggan = $pelanggan->id_pelanggan;
        $reservasi->id_jadwal = $request->id_jadwal;
        $reservasi->id_titik_berangkat = $request->id_titik_berangkat;
        $reservasi->id_titik_tiba = $request->id_titik_tiba;
        $reservasi->tanggal_reservasi = now();
        $reservasi->total_harga = $jadwal->harga;
        $reservasi->status = 'lunas'; // Auto lunas
        $reservasi->save();

        // Create Pembayaran record with berhasil status
        $pembayaran = new Pembayaran();
        $pembayaran->id_reservasi = $reservasi->id_reservasi;
        $pembayaran->metode_pembayaran = $request->metode_pembayaran;
        $pembayaran->tanggal_bayar = now();
        $pembayaran->jumlah_bayar = $jadwal->harga;
        $pembayaran->status = 'berhasil'; // Auto berhasil
        $pembayaran->save();

        return redirect()->route('user.reservasi.index')->with('success', 'Reservasi berhasil dan langsung terkonfirmasi (Lunas)!');
    }

    public function destroy($id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $user = Auth::user();
        $pelanggan = Pelanggan::where('id_user', $user->id_user)->first();

        // Authorization check: ensure the reservation belongs to the logged-in user's pelanggan profile
        if (!$pelanggan || $reservasi->id_pelanggan !== $pelanggan->id_pelanggan) {
            abort(403, 'Unauthorized');
        }

        if ($reservasi->status === 'lunas') {
            return redirect()->route('user.reservasi.index')->with('error', 'Tiket yang sudah lunas tidak dapat dibatalkan melalui sistem. Silakan hubungi admin.');
        }

        $reservasi->update(['status' => 'batal']);

        return redirect()->route('user.reservasi.index')->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
