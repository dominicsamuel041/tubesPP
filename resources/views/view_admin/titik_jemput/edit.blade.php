@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Edit Titik Jemput')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Titik Jemput</h1>
                <p class="text-sm text-gray-500">Ubah data lokasi penjemputan atau penurunan.</p>
            </div>
            <a href="{{ route('titik_jemput.index') }}"
                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('titik_jemput.update', $titik->id_titik) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="id_jadwal" class="block text-sm font-semibold text-gray-700 mb-2">Jadwal Bus</label>
                            <select name="id_jadwal" id="id_jadwal" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                @foreach($jadwals as $j)
                                    <option value="{{ $j->id_jadwal }}" {{ $titik->id_jadwal == $j->id_jadwal ? 'selected' : '' }}>
                                        [{{ $j->bus->nama_bus }}] {{ $j->asal }} → {{ $j->tujuan }} ({{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="nama_titik" class="block text-sm font-semibold text-gray-700 mb-2">Nama Titik</label>
                            <input type="text" name="nama_titik" id="nama_titik" value="{{ $titik->nama_titik }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>

                        <div>
                            <label for="tipe" class="block text-sm font-semibold text-gray-700 mb-2">Tipe</label>
                            <select name="tipe" id="tipe" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                <option value="berangkat" {{ $titik->tipe == 'berangkat' ? 'selected' : '' }}>Berangkat (Pickup)</option>
                                <option value="tiba" {{ $titik->tipe == 'tiba' ? 'selected' : '' }}>Tiba (Dropoff)</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">{{ $titik->alamat }}</textarea>
                        </div>

                        <div>
                            <label for="jam" class="block text-sm font-semibold text-gray-700 mb-2">Jam (Opsional)</label>
                            <input type="time" name="jam" id="jam" value="{{ $titik->jam }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>

                        <div>
                            <label for="urutan" class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil</label>
                            <input type="number" name="urutan" id="urutan" value="{{ $titik->urutan }}" min="1" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="aktif" value="1" {{ $titik->aktif ? 'checked' : '' }} class="mr-2">
                                    <span class="text-sm font-medium text-gray-700">Aktif</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="aktif" value="0" {{ !$titik->aktif ? 'checked' : '' }} class="mr-2">
                                    <span class="text-sm font-medium text-gray-700">Nonaktif</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-gray-100 mt-8">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                            <i class="fas fa-save mr-2"></i> Update Titik Jemput
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
