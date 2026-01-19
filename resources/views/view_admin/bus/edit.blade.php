@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Edit Bus')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Armada Bus</h1>
            <a href="{{ route('bus.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('bus.update', $bus->id_bus) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <label for="nama_bus" class="block text-sm font-semibold text-gray-700 mb-2">Nama Bus /
                                Operator</label>
                            <input type="text" name="nama_bus" id="nama_bus" value="{{ old('nama_bus', $bus->nama_bus) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                placeholder="Contoh: Sinar Jaya, Agra Mas...">
                            @error('nama_bus')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kelas_bus" class="block text-sm font-semibold text-gray-700 mb-2">Kelas Bus</label>
                            <select name="kelas_bus" id="kelas_bus"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white">
                                <option value="">Pilih Kelas</option>
                                <option value="Eksekutif" {{ old('kelas_bus', $bus->kelas_bus) == 'Eksekutif' ? 'selected' : '' }}>Eksekutif</option>
                                <option value="Bisnis" {{ old('kelas_bus', $bus->kelas_bus) == 'Bisnis' ? 'selected' : '' }}>
                                    Bisnis</option>
                                <option value="Ekonomi" {{ old('kelas_bus', $bus->kelas_bus) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                                <option value="Sleeper" {{ old('kelas_bus', $bus->kelas_bus) == 'Sleeper' ? 'selected' : '' }}>Sleeper</option>
                            </select>
                            @error('kelas_bus')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kapasitas" class="block text-sm font-semibold text-gray-700 mb-2">Kapasitas
                                Penumpang</label>
                            <input type="number" name="kapasitas" id="kapasitas"
                                value="{{ old('kapasitas', $bus->kapasitas) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                placeholder="Jumlah kursi tersedia">
                            @error('kapasitas')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 flex space-x-4">
                            <button type="submit"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                                <i class="fas fa-check mr-2"></i> Update Data Bus
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection