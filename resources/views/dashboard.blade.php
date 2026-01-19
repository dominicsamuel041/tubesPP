@extends('layouts.app')

@section('title', 'Drivo')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-600">
        <h1 class="text-2xl font-bold text-gray-800 mb-4 italic">Cari Tiket Bus</h1>
        
        <form action="#" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Asal</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-bus text-xs"></i>
                    </span>
                    <input type="text" placeholder="Kota Asal" class="w-full pl-10 pr-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tujuan</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-map-marker-alt text-xs"></i>
                    </span>
                    <input type="text" placeholder="Kota Tujuan" class="w-full pl-10 pr-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Pergi</label>
                <input type="date" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 shadow-md">
                    Cari Jadwal
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-700">Jadwal Tersedia</h2>
        
        <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow border border-gray-100 overflow-hidden">
            <div class="flex flex-col md:flex-row p-5 gap-6 items-center">
                <div class="flex-1 border-r-0 md:border-r border-gray-100 pr-0 md:pr-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Executive</span>
                        <h3 class="font-bold text-gray-800">PO. Bintang Malam</h3>
                    </div>
                    <p class="text-sm text-gray-500">Nomor Bus: B 1234 ABC</p>
                </div>

                <div class="flex-[2] flex justify-between items-center w-full px-0 md:px-4">
                    <div class="text-center">
                        <p class="text-xl font-bold text-gray-800">08:00</p>
                        <p class="text-xs text-gray-500 uppercase">Jakarta</p>
                    </div>
                    
                    <div class="flex flex-col items-center flex-1 px-4">
                        <span class="text-[10px] text-blue-500 font-bold mb-1">8j 30m</span>
                        <div class="w-full h-[2px] bg-gray-200 relative">
                            <div class="absolute -top-1 left-0 w-2 h-2 rounded-full bg-gray-300"></div>
                            <div class="absolute -top-1 right-0 w-2 h-2 rounded-full bg-blue-500"></div>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-xl font-bold text-gray-800">16:30</p>
                        <p class="text-xs text-gray-500 uppercase">Surabaya</p>
                    </div>
                </div>

                <div class="flex-1 text-right w-full md:w-auto">
                    <p class="text-sm text-gray-400">Harga Per Kursi</p>
                    <p class="text-2xl font-extrabold text-orange-500 mb-2">Rp 250.000</p>
                    <button class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg text-sm transition">
                        Pilih Kursi
                    </button>
                </div>
            </div>
        </div>
        </div>
</div>
@endsection