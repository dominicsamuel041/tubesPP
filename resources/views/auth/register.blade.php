<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Reservasi Tiket Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-blue-600 flex items-center justify-center min-h-screen p-4 py-12">

    <div class="bg-white rounded-2xl shadow-2xl flex flex-col md:flex-row w-full max-w-5xl overflow-hidden">

        <div class="hidden md:flex md:w-2/5 bg-blue-700 p-12 flex-col justify-center items-center text-white relative">
            <div class="z-10 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mb-6 mx-auto text-yellow-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <h1 class="text-4xl font-bold mb-4">Gabung Drivo</h1>
                <p class="text-blue-100 text-sm">Buat akun Anda sekarang untuk menikmati kemudahan pemesanan tiket bus
                    ke seluruh destinasi favorit Anda.</p>
            </div>
            <div class="absolute top-[-50px] left-[-50px] w-64 h-64 bg-blue-500 rounded-full opacity-20"></div>
            <div class="absolute bottom-[-20px] right-[-20px] w-32 h-32 bg-yellow-400 rounded-full opacity-10"></div>
        </div>

        <div class="w-full md:w-3/5 p-8 lg:p-12 overflow-y-auto max-h-[90vh]">
            <div class="mb-8 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-gray-800">Daftar Akun</h2>
                <p class="text-gray-500 mt-2 text-sm">Lengkapi data di bawah ini untuk memulai perjalanan Anda</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-bold text-sm">Ada kendala!</p>
                    <ul class="text-xs list-disc ml-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 text-sm font-semibold mb-2">Alamat Email</label>
                        <input type="email" name="email" id="email"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                            placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">Password</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                            placeholder="••••••••" required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation"
                            class="block text-gray-700 text-sm font-semibold mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                            placeholder="••••••••" required>
                    </div>
                </div>

                <div class="border-t border-gray-100 my-6"></div>

                <div class="mb-4">
                    <label for="nama_pelanggan" class="block text-gray-700 text-sm font-semibold mb-2">Nama
                        Lengkap</label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                        placeholder="Nama Sesuai KTP" value="{{ old('nama_pelanggan') }}" required>
                </div>

                <div class="mb-4">
                    <label for="no_hp" class="block text-gray-700 text-sm font-semibold mb-2">Nomor WhatsApp/HP</label>
                    <input type="text" name="no_hp" id="no_hp"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                        placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                </div>

                <div class="mb-8">
                    <label for="alamat" class="block text-gray-700 text-sm font-semibold mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-sm"
                        placeholder="Alamat saat ini" required>{{ old('alamat') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transform transition-all active:scale-95">
                    Daftar Sekarang
                </button>

                <p class="text-center mt-8 text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk Di Sini</a>
                </p>
            </form>
        </div>
    </div>

</body>

</html>