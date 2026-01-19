@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Detail Reservasi')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Item Reservasi</h1>
                <p class="text-sm text-gray-500">Kelola rincian kursi untuk setiap reservasi yang aktif.</p>
            </div>
            <a href="{{ route('detail_reservasi.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Item
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">ID Reservasi
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Kursi</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($detailReservasi as $d)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800">#{{ $d->id_reservasi }}</span>
                                    <div class="text-[10px] text-blue-500 font-bold uppercase transition-all">
                                        {{ $d->reservasi->pelanggan->nama_pelanggan ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div
                                        class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-100">
                                        <i class="fas fa-couch mr-2 text-xs"></i>
                                        <span class="font-extrabold">{{ $d->kursi->nomor_kursi ?? '?' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('detail_reservasi.edit', $d->id_detail_reservasi) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit Detail">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('detail_reservasi.destroy', $d->id_detail_reservasi) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Hapus item detail reservasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus Detail">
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