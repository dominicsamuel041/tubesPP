@extends('layouts.admin')
@section('no_sidebar', true)

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">System Administration</h1>
            <p class="mt-2 text-sm text-gray-600">Overview and management hub for Drivo ticketing system.</p>
        </div>
        <div class="flex space-x-3">
            <!-- <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                <span class="w-2 h-2 mr-1.5 bg-blue-600 rounded-full animate-pulse"></span>
                System Online
            </span> -->
        </div>
    </div>

    <!-- Quick Stats Group -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Card: Users -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group overflow-hidden relative">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-5xl"></i>
            </div>
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Total Users</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Manage Users</h3>
            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('users.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-bold inline-flex items-center">
                    Go to Users <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Stat Card: Bus -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group overflow-hidden relative">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:scale-110 transition-transform">
                <i class="fas fa-bus text-5xl"></i>
            </div>
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Fleet Operations</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-900 group-hover:text-green-600 transition-colors">Manage Bus</h3>
            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('bus.index') }}" class="text-green-600 hover:text-green-700 text-sm font-bold inline-flex items-center">
                    Fleet Mgmt <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Stat Card: Jadwal -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group overflow-hidden relative">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:scale-110 transition-transform">
                <i class="fas fa-calendar-alt text-5xl"></i>
            </div>
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Scheduling</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-900 group-hover:text-purple-600 transition-colors">Manage Jadwal</h3>
            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('jadwal.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-bold inline-flex items-center">
                    Update Schedules <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Stat Card: Kursi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group overflow-hidden relative">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:scale-110 transition-transform">
                <i class="fas fa-chair text-5xl"></i>
            </div>
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Inventory</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors">Manage Kursi</h3>
            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('kursi.index') }}" class="text-orange-600 hover:text-orange-700 text-sm font-bold inline-flex items-center">
                    Seat Map <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Management Sections Title -->
    <div class="pt-6 border-t border-gray-100">
        <h2 class="text-xl font-bold text-gray-800">Database CRUD Operations</h2>
        <p class="text-sm text-gray-500 mt-1">Directly manage system database tables.</p>
    </div>

    <!-- CRUD Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Pelanggan CRUD Item -->
        <div class="flex items-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:border-blue-200 transition-colors group">
            <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-4">
                <i class="fas fa-id-card text-xl"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">Pelanggan</h4>
                <p class="text-xs text-gray-500">Customer profile management</p>
            </div>
            <a href="{{ route('pelanggan.index') }}" class="p-2 text-gray-300 hover:text-blue-600 transition-colors group-hover:translate-x-1 transition-transform">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Reservasi CRUD Item -->
        <div class="flex items-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:border-green-200 transition-colors group">
            <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center text-green-600 mr-4">
                <i class="fas fa-ticket-alt text-xl"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">Reservasi</h4>
                <p class="text-xs text-gray-500">Booking and ticket entries</p>
            </div>
            <a href="{{ route('reservasi.index') }}" class="p-2 text-gray-300 hover:text-green-600 transition-colors group-hover:translate-x-1 transition-transform">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Pembayaran CRUD Item -->
        <div class="flex items-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:border-orange-200 transition-colors group">
            <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 mr-4">
                <i class="fas fa-money-check-alt text-xl"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">Pembayaran</h4>
                <p class="text-xs text-gray-500">Transaction logs and statuses</p>
            </div>
            <a href="{{ route('pembayaran.index') }}" class="p-2 text-gray-300 hover:text-orange-600 transition-colors group-hover:translate-x-1 transition-transform">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Detail Reservasi CRUD Item -->
        <div class="flex items-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:border-indigo-200 transition-colors group">
            <div class="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 mr-4">
                <i class="fas fa-search-plus text-xl"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">Detail Reservasi</h4>
                <p class="text-xs text-gray-500">Seat assignments and extras</p>
            </div>
            <a href="{{ route('detail_reservasi.index') }}" class="p-2 text-gray-300 hover:text-indigo-600 transition-colors group-hover:translate-x-1 transition-transform">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Titik Jemput CRUD Item -->
        <div class="flex items-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:border-teal-200 transition-colors group">
            <div class="w-12 h-12 rounded-lg bg-teal-50 flex items-center justify-center text-teal-600 mr-4">
                <i class="fas fa-map-marked-alt text-xl"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">Titik Jemput</h4>
                <p class="text-xs text-gray-500">Pickup & dropoff locations</p>
            </div>
            <a href="{{ route('titik_jemput.index') }}" class="p-2 text-gray-300 hover:text-teal-600 transition-colors group-hover:translate-x-1 transition-transform">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="mt-8">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-lg overflow-hidden relative">
            <!-- Background Decoration -->
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-white opacity-10 rounded-full"></div>
            <div class="absolute -bottom-20 -left-10 w-48 h-48 bg-white opacity-5 rounded-full"></div>
            
            <div class="relative z-10 md:flex items-center justify-between">
                <div class="mb-6 md:mb-0 max-w-lg">
                    <h3 class="text-2xl font-bold">System Reports & Logs</h3>
                    <p class="mt-2 text-blue-100">Access comprehensive audit logs and booking statements from a high-level view.</p>
                    <div class="mt-6 flex flex-wrap gap-4">
                        <a href="{{ route('view_log_pembayaran.index') }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-50 transition-colors shadow-sm">
                            <i class="fas fa-file-invoice mr-2"></i> Payment Logs
                        </a>
                        <a href="{{ route('view_reservasi_lengkap.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-400 border border-blue-400 transition-colors shadow-sm">
                            <i class="fas fa-file-alt mr-2"></i> Full Reservations
                        </a>
                        <a href="{{ route('view_user_login.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-400 border border-blue-400 transition-colors shadow-sm">
                            <i class="fas fa-user-clock mr-2"></i> User Access
                        </a>
                    </div>
                </div>
                <div class="flex justify-center md:block">
                    <div class="w-32 h-32 md:w-40 md:h-40 bg-white bg-opacity-20 rounded-2xl backdrop-blur-sm flex items-center justify-center">
                        <i class="fas fa-chart-line text-6xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection