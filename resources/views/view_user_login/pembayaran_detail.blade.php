@extends('layouts.user')

@section('title', 'Detail Pembayaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail Pembayaran</h1>
            <a href="{{ route('user.reservasi.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Payment Status Header -->
            @php
                $statusColors = [
                    'menunggu' => 'yellow',
                    'berhasil' => 'green',
                    'gagal' => 'red',
                ];
                $statusLabels = [
                    'menunggu' => 'Menunggu Pembayaran',
                    'berhasil' => 'Pembayaran Terverifikasi',
                    'gagal' => 'Pembayaran Gagal',
                ];
                $color = $statusColors[$pembayaran->status] ?? 'gray';
                $label = $statusLabels[$pembayaran->status] ?? ucfirst($pembayaran->status);
            @endphp
            <div class="bg-{{ $color }}-500 px-6 py-4 text-center text-white">
                <i class="fas {{ $pembayaran->status == 'berhasil' ? 'fa-check-circle' : ($pembayaran->status == 'gagal' ? 'fa-times-circle' : 'fa-clock') }} text-3xl mb-2"></i>
                <p class="font-bold text-lg">{{ $label }}</p>
            </div>

            <div class="p-6 space-y-6">
                <!-- Payment Info -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Informasi Pembayaran</h3>
                    <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-500">ID Pembayaran</span>
                            <span class="font-bold text-gray-800">#{{ $pembayaran->id_pembayaran }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode</span>
                            @php
                                $methodLabels = [
                                    'transfer_bank' => 'Transfer Bank',
                                    'e_wallet' => 'E-Wallet',
                                    'qris' => 'QRIS',
                                    'minimarket' => 'Minimarket',
                                ];
                            @endphp
                            <span class="font-bold text-gray-800">{{ $methodLabels[$pembayaran->metode_pembayaran] ?? $pembayaran->metode_pembayaran }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between">
                            <span class="text-gray-500">Total Bayar</span>
                            <span class="font-black text-xl text-orange-500">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Reservation Info -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Detail Perjalanan</h3>
                    <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-500">ID Booking</span>
                            <span class="font-bold text-gray-800">#{{ $pembayaran->reservasi->id_reservasi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Armada</span>
                            <span class="font-bold text-gray-800">{{ $pembayaran->reservasi->jadwal->bus->nama_bus ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Rute</span>
                            <span class="font-bold text-gray-800">{{ $pembayaran->reservasi->jadwal->asal }} → {{ $pembayaran->reservasi->jadwal->tujuan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal Berangkat</span>
                            <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($pembayaran->reservasi->jadwal->tanggal)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam Berangkat</span>
                            <span class="font-bold text-blue-600">{{ \Carbon\Carbon::parse($pembayaran->reservasi->jadwal->jam_berangkat)->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                @if($pembayaran->status == 'menunggu')
                    <!-- Payment Instructions -->
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                        <h4 class="font-bold text-blue-800 mb-2">Instruksi Pembayaran</h4>
                        @if($pembayaran->metode_pembayaran == 'transfer_bank')
                            <p class="text-sm text-blue-700 mb-3">Silakan transfer ke rekening berikut:</p>
                            <div class="bg-white rounded-lg p-3 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Bank</span>
                                    <span class="font-bold">BCA</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">No. Rekening</span>
                                    <span class="font-bold font-mono">1234567890</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Atas Nama</span>
                                    <span class="font-bold">PT Drivo Indonesia</span>
                                </div>
                            </div>
                        @elseif($pembayaran->metode_pembayaran == 'qris')
                            <p class="text-sm text-blue-700 mb-3">Scan QR code berikut untuk membayar:</p>
                            <div class="bg-white rounded-lg p-4 flex justify-center">
                                <div class="w-48 h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-qrcode text-6xl text-gray-400"></i>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-blue-700">Pembayaran Anda sedang diproses. Silakan tunggu konfirmasi dari admin.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
