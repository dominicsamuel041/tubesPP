@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Log Pembayaran')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Log Pembayaran</h1>
                <p class="text-sm text-gray-500">Riwayat aktivitas dan status pembayaran secara mendetail.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Waktu Log</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Pelanggan</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Metode</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Jumlah</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">
                                Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($logs as $log)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-600 font-medium">
                                    {{ \Carbon\Carbon::parse($log->waktu_log)->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800">{{ $log->nama_pelanggan }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <i class="fas fa-wallet mr-2 text-blue-400"></i> {{ $log->metode_pembayaran }}
                                </td>
                                <td class="px-6 py-4 font-extrabold text-blue-600 text-sm">
                                    Rp {{ number_format($log->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusColors = [
                                            'berhasil' => 'bg-green-100 text-green-700',
                                            'menunggu' => 'bg-yellow-100 text-yellow-700',
                                            'gagal' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$log->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $log->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 italic">
                                    {{ $log->keterangan }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection