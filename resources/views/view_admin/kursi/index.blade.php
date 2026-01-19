@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Kursi')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Kursi</h1>
                <p class="text-sm text-gray-500">Pantau dan kelola ketersediaan kursi di setiap armada.</p>
            </div>
            <a href="{{ route('kursi.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Kursi
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Bus / Armada
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Nomor Kursi</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($kursi as $k)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800 block">{{ $k->bus->nama_bus ?? 'N/A' }}</span>
                                    <span
                                        class="text-[10px] font-extrabold px-2 py-0.5 rounded bg-gray-100 text-gray-600 uppercase">
                                        ID Bus: {{ $k->id_bus }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center font-extrabold text-blue-600 border border-gray-200 shadow-sm">
                                        {{ $k->nomor_kursi }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'tersedia' => 'bg-green-100 text-green-700',
                                            'dipesan' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$k->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span
                                        class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $k->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('kursi.edit', $k->id_kursi) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit Kursi">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('kursi.destroy', $k->id_kursi) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Hapus data kursi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus Kursi">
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