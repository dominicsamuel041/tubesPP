@extends('layouts.user')

@section('title', 'Tiket Saya')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Pemesanan</h1>
            <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                + Pesan Tiket Baru
            </a>
        </div>

        <div class="space-y-4">
            @forelse($reservasis as $reservasi)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                    <div class="flex flex-col md:flex-row">
                        <!-- Status Bar -->
                        <div
                            class="w-full md:w-2 bg-{{ $reservasi->status == 'lunas' ? 'green' : ($reservasi->status == 'batal' ? 'red' : 'yellow') }}-500">
                        </div>

                        <div class="p-6 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">ID Booking:
                                        #{{ $reservasi->id_reservasi }}</p>
                                    <h3 class="font-bold text-lg text-gray-800">
                                        {{ $reservasi->jadwal->bus->nama_bus ?? 'Bus Unknown' }}</h3>
                                    <p class="text-sm text-gray-600">{{ $reservasi->jadwal->bus->kelas_bus ?? '' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase
                                        {{ $reservasi->status == 'lunas' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $reservasi->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $reservasi->status == 'batal' ? 'bg-red-100 text-red-700' : '' }}
                                    ">
                                        {{ $reservasi->status }}
                                    </span>
                                    <p class="text-xs text-gray-400 mt-2">
                                        {{ \Carbon\Carbon::parse($reservasi->created_at)->diffForHumans() }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-500 mb-1">Jadwal Keberangkatan</p>
                                    <p class="font-bold text-gray-800">
                                        {{ \Carbon\Carbon::parse($reservasi->jadwal->tanggal)->format('d M Y') }}</p>
                                    <p class="text-lg text-blue-600 font-bold">
                                        {{ \Carbon\Carbon::parse($reservasi->jadwal->jam_berangkat)->format('H:i') }} WIB</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg col-span-2 flex justify-between items-center">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Rute</p>
                                        <div class="flex items-center gap-2 font-medium text-gray-700 mb-2">
                                            <span>{{ $reservasi->jadwal->asal ?? '?' }}</span>
                                            <i class="fas fa-long-arrow-alt-right text-gray-400"></i>
                                                <span>{{ $reservasi->jadwal->tujuan ?? '?' }}</span>
                                        </div>

                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500 mb-1">Total Harga</p>
                                        <p class="font-bold text-gray-800">Rp
                                            {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                
                                <!-- Payment Info -->
                                @if($reservasi->pembayaran)
                                    <div class="bg-gray-50 p-4 rounded-lg col-span-3">
                                        <p class="text-xs text-gray-500 mb-2">Informasi Pembayaran</p>
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center gap-3">
                                                @php
                                                    $paymentIcons = [
                                                        'transfer_bank' => 'fa-university',
                                                        'e_wallet' => 'fa-wallet',
                                                        'qris' => 'fa-qrcode',
                                                        'minimarket' => 'fa-store',
                                                    ];
                                                    $paymentColors = [
                                                        'transfer_bank' => 'blue',
                                                        'e_wallet' => 'green',
                                                        'qris' => 'purple',
                                                        'minimarket' => 'orange',
                                                    ];
                                                    $paymentLabels = [
                                                        'transfer_bank' => 'Transfer Bank',
                                                        'e_wallet' => 'E-Wallet',
                                                        'qris' => 'QRIS',
                                                        'minimarket' => 'Minimarket',
                                                    ];
                                                    $method = $reservasi->pembayaran->metode_pembayaran;
                                                    $icon = $paymentIcons[$method] ?? 'fa-credit-card';
                                                    $color = $paymentColors[$method] ?? 'gray';
                                                    $label = $paymentLabels[$method] ?? ucfirst($method);
                                                @endphp
                                                <div class="w-10 h-10 rounded-lg bg-{{ $color }}-100 flex items-center justify-center text-{{ $color }}-600">
                                                    <i class="fas {{ $icon }}"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800">{{ $label }}</p>
                                                    <p class="text-xs text-gray-500">Rp {{ number_format($reservasi->pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                                                </div>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                                {{ $reservasi->pembayaran->status == 'berhasil' ? 'bg-green-100 text-green-700' : '' }}
                                                {{ $reservasi->pembayaran->status == 'menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                {{ $reservasi->pembayaran->status == 'gagal' ? 'bg-red-100 text-red-700' : '' }}
                                            ">
                                                {{ $reservasi->pembayaran->status == 'berhasil' ? 'Terverifikasi' : ($reservasi->pembayaran->status == 'menunggu' ? 'Menunggu Verifikasi' : $reservasi->pembayaran->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                            <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
                                @if($reservasi->status == 'pending')
                                    <form action="{{ route('user.reservasi.destroy', $reservasi->id_reservasi) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 text-sm font-medium px-4 py-2 hover:bg-red-50 rounded transition">
                                            Batalkan Pesanan
                                        </button>
                                    </form>
                                @endif

                                @if($reservasi->status != 'batal' && $reservasi->pembayaran)
                                    <a href="{{ route('user.pembayaran.show', $reservasi->pembayaran->id_pembayaran) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-2 rounded shadow-md transition">
                                        {{ $reservasi->status == 'lunas' ? 'Lihat Tiket' : 'Lihat Pembayaran' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" alt="Empty"
                        class="h-48 mx-auto opacity-50 mb-4">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Tiket</h3>
                    <p class="text-gray-500 mb-6">Anda belum pernah melakukan pemesanan tiket bus.</p>
                    <a href="{{ route('user.dashboard') }}"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                        Cari Tiket Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection