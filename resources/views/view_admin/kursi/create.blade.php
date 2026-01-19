@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Tambah Kursi')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Data Kursi</h1>
                <p class="text-sm text-gray-500">Daftarkan nomor kursi baru untuk armada bus.</p>
            </div>
            <a href="{{ route('kursi.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('kursi.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label for="id_bus" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Armada
                                Bus</label>
                            <select name="id_bus" id="id_bus" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                <option value="">-- Pilih Bus --</option>
                                @foreach(\App\Models\Bus::all() as $bus)
                                    <option value="{{ $bus->id_bus }}" {{ old('id_bus') == $bus->id_bus ? 'selected' : '' }}>
                                        {{ $bus->nama_bus }} ({{ $bus->kelas_bus }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_bus')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nomor_kursi" class="block text-sm font-semibold text-gray-700 mb-2">Nomor
                                    Kursi</label>
                                <input type="text" name="nomor_kursi" id="nomor_kursi" value="{{ old('nomor_kursi') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    placeholder="Cth: A1, 12, dll" required maxlength="5">
                                @error('nomor_kursi')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status
                                    Awal</label>
                                <select name="status" id="status" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia
                                    </option>
                                    <option value="dipesan" {{ old('status') == 'dipesan' ? 'selected' : '' }}>Dipesan
                                    </option>
                                </select>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                                <i class="fas fa-save mr-2"></i> Simpan Data Kursi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection