@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Edit Jadwal')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Jadwal Keberangkatan</h1>
                <p class="text-sm text-gray-500">Sesuaikan informasi armada, rute, atau waktu.</p>
            </div>
            <a href="{{ route('jadwal.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('jadwal.update', $jadwal->id_jadwal) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Bus Selection -->
                        <div class="space-y-6">
                            <div>
                                <label for="id_bus" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Armada
                                    Bus</label>
                                <select name="id_bus" id="id_bus" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="">-- Pilih Bus --</option>
                                    @foreach(\App\Models\Bus::all() as $bus)
                                        <option value="{{ $bus->id_bus }}" {{ old('id_bus', $jadwal->id_bus) == $bus->id_bus ? 'selected' : '' }}>
                                            {{ $bus->nama_bus }} ({{ $bus->kelas_bus }} - {{ $bus->kapasitas }} Kursi)
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_bus')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="harga" class="block text-sm font-semibold text-gray-700 mb-2">Harga Tiket
                                    (Rp)</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">Rp</span>
                                    <input type="number" name="harga" id="harga" value="{{ old('harga', $jadwal->harga) }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                        placeholder="0" required>
                                </div>
                                @error('harga')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                    Keberangkatan</label>
                                <input type="date" name="tanggal" id="tanggal"
                                    value="{{ old('tanggal', $jadwal->tanggal) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    required>
                                @error('tanggal')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Route and Time -->
                        <div class="space-y-6">
                            <div>
                                <label for="asal" class="block text-sm font-semibold text-gray-700 mb-2">Kota Asal</label>
                                <input type="text" name="asal" id="asal" value="{{ old('asal', $jadwal->asal) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    placeholder="Kota keberangkatan" required>
                                @error('asal')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tujuan" class="block text-sm font-semibold text-gray-700 mb-2">Kota
                                    Tujuan</label>
                                <input type="text" name="tujuan" id="tujuan" value="{{ old('tujuan', $jadwal->tujuan) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    placeholder="Kota destinasi" required>
                                @error('tujuan')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="jam_berangkat" class="block text-sm font-semibold text-gray-700 mb-2">Jam
                                    Berangkat</label>
                                <input type="time" name="jam_berangkat" id="jam_berangkat"
                                    value="{{ old('jam_berangkat', \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i')) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    required>
                                @error('jam_berangkat')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-gray-100 mt-8">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                            <i class="fas fa-check mr-2"></i> Update Jadwal Keberangkatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection