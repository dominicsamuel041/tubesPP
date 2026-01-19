<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Reservasi Tiket Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-blue-600 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-2xl shadow-2xl flex flex-col md:flex-row w-full max-w-4xl overflow-hidden">

        <div class="hidden md:flex md:w-1/2 bg-blue-700 p-12 flex-col justify-center items-center text-white relative">
            <div class="z-10 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mb-6 mx-auto text-yellow-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7h8m0 0a2 2 0 012 2v9a2 2 0 01-2 2H8a2 2 0 01-2-2V9a2 2 0 012-2zm0 0V5a2 2 0 012-2h4a2 2 0 012 2v2M9 17h.01M15 17h.01" />
                </svg>
                <h1 class="text-4xl font-bold mb-4">Drivo</h1>
                <p class="text-blue-100">Perjalanan aman dan nyaman dimulai dari sini. Pesan tiket Anda dalam hitungan
                    detik.</p>
            </div>
            <div class="absolute top-[-50px] left-[-50px] w-64 h-64 bg-blue-500 rounded-full opacity-20"></div>
            <div class="absolute bottom-[-20px] right-[-20px] w-32 h-32 bg-yellow-400 rounded-full opacity-10"></div>
        </div>

        <div class="w-full md:w-1/2 p-8 lg:p-12">
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-gray-800">Selamat Datang</h2>
                <p class="text-gray-500 mt-2">Silakan masuk ke akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-bold text-sm">Ada kendala!</p>
                    <p class="text-xs">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <label for="email" class="block text-gray-700 text-sm font-semibold mb-2">Alamat Email</label>
                    <input type="email" name="email" id="email"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                        placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-2">
                    <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">Password</label>
                    <input type="password" name="password" id="password"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                        placeholder="••••••••" required>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <label class="inline-flex items-center text-sm text-gray-600">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lupa Password?</a>
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transform transition-all active:scale-95">
                    Masuk Sekarang
                </button>

                <p class="text-center mt-8 text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Daftar Sekarang</a>
                </p>
            </form>
        </div>
    </div>

</body>

</html>