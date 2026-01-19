@extends('layouts.user')

@section('title', 'Cari Tiket')

@section('content')
    <div class="space-y-6">
        <!-- Search / Hero Section -->
        <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-blue-600">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Mau Pergi Ke Mana?</h1>

            <form action="{{ route('user.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dari</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        <input type="text" name="asal" placeholder="Kota Asal"
                            class="w-full pl-10 pr-3 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ke</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-location-arrow"></i>
                        </span>
                        <input type="text" name="tujuan" placeholder="Kota Tujuan"
                            class="w-full pl-10 pr-3 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                        class="w-full px-3 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50">
                </div>



                <div class="flex items-end">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-lg transform hover:-translate-y-1">
                        <i class="fas fa-search mr-2"></i> Cari Bus
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Section -->
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-calendar-alt text-blue-600"></i> Jadwal Bus Tersedia
            </h2>

            @forelse($jadwals as $jadwal)
                <div
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 overflow-hidden group">
                    <div class="flex flex-col md:flex-row p-6 gap-6 items-center">
                        <!-- Bus Info -->
                        <div
                            class="flex-1 w-full md:w-auto border-b md:border-b-0 md:border-r border-gray-100 pb-4 md:pb-0 md:pr-6">
                            <div class="flex items-center gap-3 mb-2">
                                <span
                                    class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">{{ $jadwal->bus->kelas_bus ?? 'Ekonomi' }}</span>
                                <h3 class="font-bold text-lg text-gray-800">{{ $jadwal->bus->nama_bus ?? 'Nama Bus' }}</h3>
                            </div>
                            <p class="text-sm text-gray-500 flex items-center gap-1">
                                <i class="fas fa-chair text-gray-400"></i> Kapasitas: {{ $jadwal->bus->kapasitas }} Kursi
                            </p>
                        </div>

                        <!-- Route Info -->
                        <div class="flex-[2] flex justify-between items-center w-full px-0 md:px-8">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}</p>
                                <p class="text-sm font-semibold text-gray-600 uppercase mt-1">{{ $jadwal->asal }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</p>
                            </div>

                            <div class="flex flex-col items-center flex-1 px-6">
                                <span class="text-xs text-blue-500 font-bold mb-2 uppercase tracking-wider">Langsung</span>
                                <div class="w-full h-1 bg-gray-200 relative rounded-full">
                                    <div
                                        class="absolute -top-1.5 left-0 w-3 h-3 rounded-full bg-gray-300 border-2 border-white">
                                    </div>
                                    <div
                                        class="absolute -top-1.5 right-0 w-3 h-3 rounded-full bg-blue-500 border-2 border-white shadow-sm">
                                    </div>
                                    <!-- Moving bus icon decoration -->
                                    <div
                                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-2">
                                        <i class="fas fa-bus text-gray-300"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-400">--:--</p> <!-- Est arrival not in DB -->
                                <p class="text-sm font-semibold text-gray-600 uppercase mt-1">{{ $jadwal->tujuan }}</p>
                                <p class="text-xs text-gray-400 mt-1">Estimasi</p>
                            </div>
                        </div>

                        <!-- Price & Action -->
                        <div
                            class="flex-1 text-right w-full md:w-auto flex flex-row md:flex-col justify-between items-center md:items-end gap-4">
                            <div class="text-left md:text-right">
                                <p class="text-xs text-gray-400">Mulai Dari</p>
                                <p class="text-2xl font-extrabold text-orange-500">Rp
                                    {{ number_format($jadwal->harga, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('user.reservasi.create', ['jadwal_id' => $jadwal->id_jadwal]) }}"
                                class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg text-sm transition shadow-md hover:shadow-lg">
                                Pilih
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-dashed border-gray-300">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4 text-gray-400">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Tidak ada jadwal ditemukan</h3>
                    <p class="text-gray-500 max-w-sm mx-auto mt-2">Coba ubah filter pencarian Anda atau cek kembali nanti.</p>
                </div>
            @endforelse
        </div>
    </div>


@endsection