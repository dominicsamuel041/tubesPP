<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-blue-600 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-lg font-bold hover:text-blue-100 transition-colors">
                <i class="fas fa-bus-alt mr-2"></i> Ticketing Bus Admin
            </a>
            <div>
                <span class="text-white mr-4">Hi, {{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-white hover:text-gray-200"><i class="fas fa-sign-out-alt"></i>
                        Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-6 flex">
        @if (!View::hasSection('no_sidebar'))
            <!-- Sidebar -->
            <aside class="w-1/4 bg-white shadow-md rounded-lg p-4 hidden md:block">
                <h3 class="font-bold text-gray-700 mb-4">Menu Utama</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="block p-2 hover:bg-blue-100 rounded text-blue-600">Dashboard</a></li>
                    <li class="font-bold text-gray-500 mt-4 text-xs uppercase">Master Data</li>
                    <li><a href="{{ route('users.index') }}" class="block p-2 hover:bg-blue-100 rounded">Users</a></li>
                    <li><a href="{{ route('bus.index') }}" class="block p-2 hover:bg-blue-100 rounded">Bus</a></li>
                    <li><a href="{{ route('pelanggan.index') }}" class="block p-2 hover:bg-blue-100 rounded">Pelanggan</a>
                    </li>

                    <li class="font-bold text-gray-500 mt-4 text-xs uppercase">Operasional</li>
                    <li><a href="{{ route('jadwal.index') }}" class="block p-2 hover:bg-blue-100 rounded">Jadwal</a></li>
                    <li><a href="{{ route('kursi.index') }}" class="block p-2 hover:bg-blue-100 rounded">Kursi</a></li>

                    <li class="font-bold text-gray-500 mt-4 text-xs uppercase">Transaksi</li>
                    <li><a href="{{ route('reservasi.index') }}" class="block p-2 hover:bg-blue-100 rounded">Reservasi</a>
                    </li>
                    <li><a href="{{ route('pembayaran.index') }}" class="block p-2 hover:bg-blue-100 rounded">Pembayaran</a>
                    </li>
                    <li><a href="{{ route('detail_reservasi.index') }}" class="block p-2 hover:bg-blue-100 rounded">Detail
                            Reservasi</a></li>

                    <li class="font-bold text-gray-500 mt-4 text-xs uppercase">Laporan</li>
                    <li><a href="{{ route('view_log_pembayaran.index') }}" class="block p-2 hover:bg-blue-100 rounded">Log
                            Pembayaran</a></li>
                    <li><a href="{{ route('view_reservasi_lengkap.index') }}"
                            class="block p-2 hover:bg-blue-100 rounded">Reservasi Lengkap</a></li>
                    <li><a href="{{ route('view_user_login.index') }}" class="block p-2 hover:bg-blue-100 rounded">User
                            Login</a></li>
                </ul>
            </aside>
        @endif

        <!-- Main Content -->
        <main class="w-full {{ !View::hasSection('no_sidebar') ? 'md:w-3/4' : '' }} px-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>

</html>