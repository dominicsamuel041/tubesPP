@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Tambah Detail Reservasi')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Item Reservasi</h1>
                <p class="text-sm text-gray-500">Alokasikan kursi untuk reservasi yang ada.</p>
            </div>
            <a href="{{ route('detail_reservasi.index') }}"
                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('detail_reservasi.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label for="id_reservasi" class="block text-sm font-semibold text-gray-700 mb-2">Nomor
                                Reservasi</label>
                            <select name="id_reservasi" id="id_reservasi" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                <option value="">-- Pilih Reservasi --</option>
                                @foreach(\App\Models\Reservasi::with('pelanggan')->get() as $r)
                                    <option value="{{ $r->id_reservasi }}" {{ old('id_reservasi') == $r->id_reservasi ? 'selected' : '' }}>
                                        #{{ $r->id_reservasi }} - {{ $r->pelanggan->nama_pelanggan ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_reservasi')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="id_kursi" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kursi</label>
                            <select name="id_kursi" id="id_kursi" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                <option value="">-- Pilih Kursi Tersedia --</option>
                                @foreach(\App\Models\Kursi::with('bus')->get() as $k)
                                    <option value="{{ $k->id_kursi }}" {{ old('id_kursi') == $k->id_kursi ? 'selected' : '' }}>
                                        [{{ $k->bus->nama_bus ?? 'Bus ?' }}] Kursi: {{ $k->nomor_kursi }} ({{ $k->status }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kursi')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                                <i class="fas fa-save mr-2"></i> Simpan Detail Item
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection