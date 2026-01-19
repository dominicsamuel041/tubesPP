@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Laporan Reservasi Lengkap')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Reservasi Lengkap</h1>
                <p class="text-sm text-gray-500">Rekapitulasi seluruh data reservasi, armada, dan rute perjalanan.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Pelanggan</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Armada Bus</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Rute & Waktu
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Total Bayar</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($reservasi_lengkap as $r)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-xs font-bold text-gray-400">#{{ $r->id_reservasi }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $r->nama_pelanggan }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-[10px] font-extrabold uppercase">{{ $r->nama_bus }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs font-bold text-blue-600 mb-1">{{ $r->asal }} → {{ $r->tujuan }}</div>
                                    <div class="text-[10px] text-gray-500">
                                        {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($r->jam_berangkat)->format('H:i') }}
                                    </div>

                                </td>
                                <td class="px-6 py-4 font-extrabold text-gray-700 text-sm">
                                    Rp {{ number_format($r->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'lunas' => 'bg-green-100 text-green-700',
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'batal' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$r->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $r->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection