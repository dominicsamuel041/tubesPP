@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Daftar Bus')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Bus</h1>
        <a href="{{ route('bus.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus"></i> Tambah Bus
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">No</th>
                    <th class="px-4 py-2 text-left">Nama Bus</th>
                    <th class="px-4 py-2 text-left">Kelas</th>
                    <th class="px-4 py-2 text-center">Kapasitas</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buses as $bus)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $bus->nama_bus }}</td>
                        <td class="px-4 py-2">{{ $bus->kelas_bus }}</td>
                        <td class="px-4 py-2 text-center">{{ $bus->kapasitas }}</td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('bus.edit', $bus->id_bus) }}"
                                class="text-yellow-500 hover:text-yellow-700 mx-1"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('bus.destroy', $bus->id_bus) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 mx-1"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection