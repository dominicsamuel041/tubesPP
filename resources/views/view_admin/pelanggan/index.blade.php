@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Pelanggan')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Pelanggan</h1>
                <p class="text-sm text-gray-500">Daftar profil pelanggan yang terdaftar di sistem.</p>
            </div>
            <a href="{{ route('pelanggan.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Pelanggan
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Pelanggan
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Kontak</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Alamat</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($pelanggan as $p)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800 block">{{ $p->nama_pelanggan }}</span>
                                    <span
                                        class="text-xs text-blue-500 font-medium tracking-tight bg-blue-50 px-2 py-0.5 rounded-md mt-1 inline-block">
                                        User ID: {{ $p->id_user ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-envelope w-5 text-gray-400"></i> {{ $p->email ?? '-' }}
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-phone w-5 text-gray-400"></i> {{ $p->no_hp ?? '-' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $p->alamat }}">
                                    {{ $p->alamat ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('pelanggan.edit', $p->id_pelanggan) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit Pelanggan">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Hapus profil pelanggan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus Pelanggan">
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