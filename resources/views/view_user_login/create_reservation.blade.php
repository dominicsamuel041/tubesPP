@extends('layouts.user')

@section('title', 'Konfirmasi Pesanan')

@section('content')
    <form action="{{ route('user.reservasi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
        
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-2xl font-bold text-gray-800">Review Pesanan Anda</h1>
                <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Ganti Jadwal
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Schedule Detail Card -->
                <div class="md:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-blue-600 px-6 py-4 flex justify-between items-center text-white">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-bus text-xl"></i>
                            <div>
                                <p class="text-xs opacity-75 font-semibold uppercase tracking-wider">Armada</p>
                                <p class="font-bold">{{ $jadwal->bus->nama_bus }}</p>
                            </div>
                        </div>
                        <span class="bg-blue-500 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase border border-blue-400">
                            {{ $jadwal->bus->kelas_bus }}
                        </span>
                    </div>

                    <div class="p-6 space-y-8">
                        <div class="flex justify-between items-start">
                            <div class="relative pl-8">
                                <div class="absolute left-0 top-1 w-4 h-4 rounded-full border-4 border-blue-600 bg-white"></div>
                                <div class="absolute left-1.5 top-6 w-0.5 h-16 bg-gray-200 border-l border-dashed border-gray-300"></div>
                                <p class="text-2xl font-black text-gray-800">{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}</p>
                                <p class="text-sm font-bold text-gray-700 mt-1 uppercase tracking-tight">{{ $jadwal->asal }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }}</p>
                            </div>

                            <div class="relative pr-8 text-right">
                                <div class="absolute right-0 top-1 w-4 h-4 rounded-full border-4 border-gray-300 bg-white"></div>
                                <p class="text-2xl font-black text-gray-400">--:--</p>
                                <p class="text-sm font-bold text-gray-700 mt-1 uppercase tracking-tight">{{ $jadwal->tujuan }}</p>
                                <p class="text-xs text-gray-400 mt-1">Estimasi Tiba</p>
                            </div>
                        </div>

                        @php
                            $sisaKursi = $jadwal->sisa_kursi;
                        @endphp

                        <!-- Seat Availability Alert -->
                        <div class="bg-{{ $sisaKursi <= 5 ? ($sisaKursi == 0 ? 'red' : 'orange') : 'blue' }}-50 rounded-xl p-4 flex items-center gap-3 border border-{{ $sisaKursi <= 5 ? ($sisaKursi == 0 ? 'red' : 'orange') : 'blue' }}-100">
                            <div class="w-10 h-10 rounded-full bg-{{ $sisaKursi <= 5 ? ($sisaKursi == 0 ? 'red' : 'orange') : 'blue' }}-100 flex items-center justify-center text-{{ $sisaKursi <= 5 ? ($sisaKursi == 0 ? 'red' : 'orange') : 'blue' }}-600">
                                <i class="fas fa-chair"></i>
                            </div>
                            <div class="flex-1">
                                @if($sisaKursi == 0)
                                    <p class="text-sm font-bold text-red-800">Bus Sudah Penuh</p>
                                    <p class="text-xs text-red-600 mt-0.5">Tidak ada kursi yang tersedia untuk jadwal ini.</p>
                                @elseif($sisaKursi <= 5)
                                    <p class="text-sm font-bold text-orange-800">Kursi Hampir Habis!</p>
                                    <p class="text-xs text-orange-600 mt-0.5">Hanya tersisa {{ $sisaKursi }} kursi. Segera pesan sebelum kehabisan!</p>
                                @else
                                    <p class="text-sm font-bold text-blue-800">{{ $sisaKursi }} Kursi Tersedia</p>
                                    <p class="text-xs text-blue-600 mt-0.5">Dari total {{ $jadwal->bus->kapasitas }} kapasitas bus.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Halte Selection Section -->
                @if($titikBerangkat->isNotEmpty() || $titikTiba->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marked-alt text-blue-500"></i> Pilih Lokasi Jemput & Turun
                        </h3>
                        <div class="space-y-6">
                            @if($titikBerangkat->isNotEmpty())
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Titik Keberangkatan</label>
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($titikBerangkat as $titik)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="id_titik_berangkat" value="{{ $titik->id_titik }}" class="peer sr-only">
                                                <div class="peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:ring-2 peer-checked:ring-green-200 border-2 border-gray-200 rounded-xl p-4 transition-all flex items-center justify-between hover:border-green-300">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </div>
                                                        <div>
                                                            <p class="font-bold text-gray-800">{{ $titik->nama_titik }}</p>
                                                            @if($titik->alamat)
                                                                <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($titik->alamat, 50) }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($titik->jam)
                                                        <span class="text-sm font-bold text-gray-600">{{ substr($titik->jam, 0, 5) }}</span>
                                                    @endif
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($titikTiba->isNotEmpty())
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Titik Penurunan</label>
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($titikTiba as $titik)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="id_titik_tiba" value="{{ $titik->id_titik }}" class="peer sr-only">
                                                <div class="peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:ring-2 peer-checked:ring-purple-200 border-2 border-gray-200 rounded-xl p-4 transition-all flex items-center justify-between hover:border-purple-300">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                                                            <i class="fas fa-map-pin"></i>
                                                        </div>
                                                        <div>
                                                            <p class="font-bold text-gray-800">{{ $titik->nama_titik }}</p>
                                                            @if($titik->alamat)
                                                                <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($titik->alamat, 50) }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($titik->jam)
                                                        <span class="text-sm font-bold text-gray-600">{{ substr($titik->jam, 0, 5) }}</span>
                                                    @endif
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif


                <!-- Passenger Info (Read-only for now) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user-circle text-gray-400"></i> Informasi Penumpang
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Nama Akun</p>
                            <p class="font-semibold text-gray-700">{{ auth()->user()->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Tipe User</p>
                            <p class="font-semibold text-gray-700">Pelanggan Terverifikasi</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-credit-card text-blue-500"></i> Metode Pembayaran
                    </h3>
                    <div class="space-y-3">
                        <!-- Bank Transfer -->
                        <label class="cursor-pointer block">
                            <input type="radio" name="metode_pembayaran" value="transfer_bank" class="peer sr-only" required>
                            <div class="peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200 border-2 border-gray-200 rounded-xl p-4 transition-all hover:border-blue-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                                        <i class="fas fa-university text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800">Transfer Bank</p>
                                        <p class="text-xs text-gray-500">BCA, Mandiri, BNI, BRI</p>
                                    </div>
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded-full peer-checked:border-blue-500 peer-checked:bg-blue-500 flex items-center justify-center">
                                        <i class="fas fa-check text-white text-xs hidden peer-checked:block"></i>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- E-Wallet -->
                        <label class="cursor-pointer block">
                            <input type="radio" name="metode_pembayaran" value="e_wallet" class="peer sr-only">
                            <div class="peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:ring-2 peer-checked:ring-green-200 border-2 border-gray-200 rounded-xl p-4 transition-all hover:border-green-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                                        <i class="fas fa-wallet text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800">E-Wallet</p>
                                        <p class="text-xs text-gray-500">GoPay, OVO, Dana, ShopeePay</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- QRIS -->
                        <label class="cursor-pointer block">
                            <input type="radio" name="metode_pembayaran" value="qris" class="peer sr-only">
                            <div class="peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:ring-2 peer-checked:ring-purple-200 border-2 border-gray-200 rounded-xl p-4 transition-all hover:border-purple-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                                        <i class="fas fa-qrcode text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800">QRIS</p>
                                        <p class="text-xs text-gray-500">Scan QR dari semua aplikasi pembayaran</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Minimarket -->
                        <label class="cursor-pointer block">
                            <input type="radio" name="metode_pembayaran" value="minimarket" class="peer sr-only">
                            <div class="peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:ring-2 peer-checked:ring-orange-200 border-2 border-gray-200 rounded-xl p-4 transition-all hover:border-orange-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600">
                                        <i class="fas fa-store text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800">Minimarket</p>
                                        <p class="text-xs text-gray-500">Indomaret, Alfamart</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Price & Submit Section -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Rincian Harga</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Harga Tiket (x1)</span>
                            <span class="font-semibold text-gray-700">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Biaya Layanan</span>
                            <span class="font-semibold text-green-600 text-xs italic uppercase">Gratis</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                            <span class="font-bold text-gray-800">Total Bayar</span>
                            <span class="text-xl font-black text-orange-500">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-black py-4 rounded-xl shadow-lg shadow-orange-100 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                            KONFIRMASI PESANAN <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                    <p class="text-[10px] text-gray-400 text-center mt-3 px-4">
                        Dengan mengklik tombol di atas, Anda menyetujui seluruh Syarat & Ketentuan Drivo.
                    </p>
                </div>

                <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                    <h4 class="font-bold text-blue-800 text-sm mb-2">Bantuan?</h4>
                    <p class="text-xs text-blue-600 leading-relaxed">Pesan tiket dengan aman. Jika ada kendala, hubungi Customer Service kami 24/7 di 0812-3456-789.</p>
                </div>
            </div>
        </div>
    </form>
@endsection
