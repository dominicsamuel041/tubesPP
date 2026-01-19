@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Reservasi')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Reservasi</h1>
                <p class="text-sm text-gray-500">Kelola pesanan tiket, status pembayaran, dan riwayat perjalanan.</p>
            </div>
            <a href="{{ route('reservasi.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-ticket-alt mr-2"></i> Tambah Reservasi
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Pelanggan</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Jadwal & Rute
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Total Harga</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($reservasi as $r)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-gray-400">#{{ $r->id_reservasi }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="font-bold text-gray-800 block">{{ $r->pelanggan->nama_pelanggan ?? 'N/A' }}</span>
                                    <span class="text-xs text-gray-500">{{ $r->pelanggan->email ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-blue-600 block">
                                        {{ $r->jadwal->asal ?? '?' }} <i class="fas fa-arrow-right mx-1 text-[10px]"></i>
                                        {{ $r->jadwal->tujuan ?? '?' }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $r->jadwal ? \Carbon\Carbon::parse($r->jadwal->tanggal)->format('d/m/Y') : '-' }}
                                        ({{ $r->jadwal ? \Carbon\Carbon::parse($r->jadwal->jam_berangkat)->format('H:i') : '-' }})
                                    </span>

                                </td>
                                <td class="px-6 py-4 text-sm font-extrabold text-gray-700">
                                    Rp {{ number_format($r->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'lunas' => 'bg-green-100 text-green-700',
                                            'batal' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$r->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $r->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('reservasi.edit', $r->id_reservasi) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit Reservasi">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('reservasi.destroy', $r->id_reservasi) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Hapus reservasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus Reservasi">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection