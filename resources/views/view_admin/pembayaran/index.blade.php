@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Pembayaran')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Pembayaran</h1>
                <p class="text-sm text-gray-500">Pantau transaksi masuk dan status verifikasi pembayaran.</p>
            </div>
            <a href="{{ route('pembayaran.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-plus mr-2"></i> Input Pembayaran
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Reservasi #</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Metode</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Tanggal</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Jumlah</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($pembayaran as $p)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-gray-400">#{{ $p->id_pembayaran }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800">#{{ $p->id_reservasi }}</span>
                                    <div class="text-[10px] text-gray-500">
                                        {{ $p->reservasi->pelanggan->nama_pelanggan ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center text-sm font-medium text-gray-700">
                                        <i class="fas fa-credit-card mr-2 text-blue-400 text-xs"></i>
                                        {{ $p->metode_pembayaran ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $p->tanggal_bayar ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 font-extrabold text-blue-600">
                                    Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'menunggu' => 'bg-yellow-100 text-yellow-700',
                                            'berhasil' => 'bg-green-100 text-green-700',
                                            'gagal' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$p->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('pembayaran.edit', $p->id_pembayaran) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit Pembayaran">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('pembayaran.destroy', $p->id_pembayaran) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Hapus data pembayaran ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus Pembayaran">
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