@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Laporan User Login')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan User Login</h1>
                <p class="text-sm text-gray-500">Detail akun pengguna beserta profil pelanggan yang tertaut.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">ID User</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Email</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Role</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Link Profil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($user_logins as $u)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-500 font-medium">#{{ $u->id_user }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $u->email }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-[10px] font-extrabold uppercase tracking-wide">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div
                                        class="text-sm font-medium {{ $u->nama_pelanggan ? 'text-blue-600' : 'text-gray-400 italic' }}">
                                        {{ $u->nama_pelanggan ?? 'Belum terhubung' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $u->email ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection