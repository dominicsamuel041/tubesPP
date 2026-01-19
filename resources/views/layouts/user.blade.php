<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Drivo') - Pemesanan Tiket Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-sans leading-normal tracking-normal">

    <!-- User Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2 text-blue-600 text-xl font-bold">
                <i class="fas fa-bus-alt"></i>
                <span>Drivo</span>
            </a>

            <!-- Menu -->
            <div class="flex items-center gap-6">
                <a href="{{ route('user.dashboard') }}"
                    class="text-gray-600 hover:text-blue-600 font-medium transition">
                    Cari Tiket
                </a>
                <a href="{{ route('user.reservasi.index') }}"
                    class="text-gray-600 hover:text-blue-600 font-medium transition">
                    Tiket Saya
                </a>

                <div class="h-6 w-px bg-gray-300"></div>

                <!-- User Dropdown / Info -->
                <div class="flex items-center gap-3">
                    <div class="text-right hidden md:block">
                        <p class="text-xs text-gray-400">Login sebagai</p>
                        <p class="text-sm font-bold text-gray-700">{{ auth()->user()->email ?? 'Guest' }}</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 p-2 rounded-lg transition"
                            title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8 min-h-screen">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 shadow-sm"
                role="alert">
                <span class="block sm:inline"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 shadow-sm"
                role="alert">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="container mx-auto px-6 py-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Tubes Pengenalan Pemrograman. All rights reserved.
        </div>
    </footer>

</body>

</html>