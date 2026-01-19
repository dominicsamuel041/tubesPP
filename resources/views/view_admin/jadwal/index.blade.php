@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Jadwal')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Jadwal</h1>
            <p class="text-sm text-gray-500">Atur rute keberangkatan, waktu, dan harga tiket.</p>
        </div>
        <a href="{{ route('jadwal.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
            <i class="fas fa-calendar-plus mr-2"></i> Tambah Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Bus / Armada</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Rute (Asal → Tujuan)</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Waktu</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Harga</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($jadwal as $j)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800 block">{{ $j->bus->nama_bus ?? 'N/A' }}</span>
                                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded bg-gray-100 text-gray-600 uppercase">
                                    {{ $j->bus->kelas_bus ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <span class="font-medium text-gray-700">{{ $j->asal }}</span>
                                    <i class="fas fa-long-arrow-alt-right text-gray-300"></i>
                                    <span class="font-medium text-gray-700">{{ $j->tujuan }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-800">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500 flex items-center mt-1">
                                    <i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($j->jam_berangkat)->format('H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-lg font-extrabold text-orange-500">Rp {{ number_format($j->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('jadwal.edit', $j->id_jadwal) }}" 
                                        class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors" title="Edit Jadwal">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>
                                    <form action="{{ route('jadwal.destroy', $j->id_jadwal) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Jadwal">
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