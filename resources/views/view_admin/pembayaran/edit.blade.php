@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Edit Pembayaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Data Pembayaran</h1>
                <p class="text-sm text-gray-500">Sesuaikan informasi transaksi atau status verifikasi.</p>
            </div>
            <a href="{{ route('pembayaran.index') }}"
                class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('pembayaran.update', $pembayaran->id_pembayaran) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <label for="id_reservasi" class="block text-sm font-semibold text-gray-700 mb-2">Nomor
                                Reservasi</label>
                            <select name="id_reservasi" id="id_reservasi" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                @foreach(\App\Models\Reservasi::with('pelanggan')->get() as $r)
                                    <option value="{{ $r->id_reservasi }}" {{ old('id_reservasi', $pembayaran->id_reservasi) == $r->id_reservasi ? 'selected' : '' }}>
                                        #{{ $r->id_reservasi }} - {{ $r->pelanggan->nama_pelanggan ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_reservasi')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="metode_pembayaran" class="block text-sm font-semibold text-gray-700 mb-2">Metode
                                    Pembayaran</label>
                                <select name="metode_pembayaran" id="metode_pembayaran" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="Transfer Bank" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank
                                    </option>
                                    <option value="E-Wallet" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                                    <option value="Tunai" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'Tunai' ? 'selected' : '' }}>Tunai (Loket)</option>
                                </select>
                                @error('metode_pembayaran')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal_bayar" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                    Bayar</label>
                                <input type="date" name="tanggal_bayar" id="tanggal_bayar"
                                    value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                    required>
                                @error('tanggal_bayar')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="jumlah_bayar" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah
                                    Bayar (Rp)</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">Rp</span>
                                    <input type="number" name="jumlah_bayar" id="jumlah_bayar"
                                        value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                                        required>
                                </div>
                                @error('jumlah_bayar')
                                    <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status
                                    Pembayaran</label>
                                <select name="status" id="status" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-white font-medium">
                                    <option value="berhasil" {{ old('status', $pembayaran->status) == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                                    <option value="menunggu" {{ old('status', $pembayaran->status) == 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="gagal" {{ old('status', $pembayaran->status) == 'gagal' ? 'selected' : '' }}>Gagal</option>
                                </select>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                                <i class="fas fa-check mr-2"></i> Update Pembayaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection