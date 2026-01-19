@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Pengguna')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
                <p class="text-sm text-gray-500">Kelola akses admin, petugas, dan pelanggan.</p>
            </div>
            <a href="{{ route('users.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i class="fas fa-user-plus mr-2"></i> Tambah User
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Email</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Role</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($users as $user)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-purple-100 text-purple-700',
                                            'petugas' => 'bg-blue-100 text-blue-700',
                                            'pelanggan' => 'bg-green-100 text-green-700',
                                        ];
                                        $color = $roleColors[$user->role] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="{{ $color }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('users.edit', $user->id_user) }}"
                                            class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit User">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id_user) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus User">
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