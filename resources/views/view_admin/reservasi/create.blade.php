@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Tambah Reservasi')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Reservasi Manual</h1>
                <p class="text-sm text-gray-500">Buat pesanan tiket baru atas nama pelanggan.</p>
            </div>
            <a href="{{ route('reservasi.index') }}"
                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Customer and Schedule -->
                        <div class="space-y-6">
                            <div>
                                <label for="id_pelanggan" class="block text-sm font-semibold text-gray-700 mb-2">Pilih
                                    Pelanggan</label>
                                <select name="id_pelanggan" id="id_pelanggan" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach(\App\Models\Pelanggan::all() as $p)
                                        <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                                            {{ $p->nama_pelanggan }} ({{ $p->email ?? 'No Email' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_pelanggan')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="id_jadwal" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Jadwal
                                    Perjalanan</label>
                                <select name="id_jadwal" id="id_jadwal" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="">-- Pilih Jadwal --</option>
                                    @foreach(\App\Models\Jadwal::with('bus')->get() as $j)
                                        <option value="{{ $j->id_jadwal }}" {{ old('id_jadwal') == $j->id_jadwal ? 'selected' : '' }} data-harga="{{ $j->harga }}">
                                            [{{ $j->bus->nama_bus }}] {{ $j->asal }} → {{ $j->tujuan }}
                                            ({{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/y') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_jadwal')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Date and Price -->
                        <div class="space-y-6">
                            <div>
                                <label for="tanggal_reservasi"
                                    class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Reservasi</label>
                                <input type="date" name="tanggal_reservasi" id="tanggal_reservasi"
                                    value="{{ old('tanggal_reservasi', date('Y-m-d')) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    required>
                                @error('tanggal_reservasi')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="total_harga" class="block text-sm font-semibold text-gray-700 mb-2">Total Harga
                                    (Rp)</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">Rp</span>
                                    <input type="number" name="total_harga" id="total_harga"
                                        value="{{ old('total_harga') }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                        placeholder="0" required>
                                </div>
                                @error('total_harga')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status
                                    Reservasi</label>
                                <select name="status" id="status" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-gray-100 mt-8">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                            <i class="fas fa-save mr-2"></i> Simpan Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Simple script to auto-fill price when jadwal is selected
        document.getElementById('id_jadwal').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            if (harga) {
                document.getElementById('total_harga').value = harga;
            }
        });
    </script>
@endsection