<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - E-Kasir Online</title>
    <meta name="description" content="Daftar akun baru E-Kasir Online dan mulai kelola bisnis retail Anda">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <a href="/" class="inline-block">
                <h1 class="text-3xl font-bold text-amber-900">E-Kasir Online</h1>
            </a>
            <h2 class="mt-6 text-2xl font-bold text-amber-900">
                Buat Akun Baru
            </h2>
            <p class="mt-2 text-sm text-amber-700">
                Bergabunglah dengan ribuan bisnis yang mempercayai E-Kasir Online
            </p>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-xl shadow-lg border border-amber-200 p-8">
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-amber-800 mb-2">
                        Nama Lengkap
                    </label>
                    <input id="name" name="name" type="text" autocomplete="name" required
                           class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                           placeholder="Masukkan nama lengkap Anda"
                           value="{{ old('name') }}">
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-amber-800 mb-2">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                           placeholder="Masukkan email Anda"
                           value="{{ old('email') }}">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-amber-800 mb-2">
                        Kata Sandi
                    </label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                           placeholder="Minimal 8 karakter">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-amber-800 mb-2">
                        Konfirmasi Kata Sandi
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                           placeholder="Ulangi kata sandi Anda">
                </div>

                <!-- Terms and Privacy -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                               class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-amber-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="text-amber-700">
                            Saya setuju dengan
                            <a href="#" class="font-medium text-amber-600 hover:text-amber-500 transition-colors">Syarat & Ketentuan</a>
                            dan
                            <a href="#" class="font-medium text-amber-600 hover:text-amber-500 transition-colors">Kebijakan Privasi</a>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-colors">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-amber-500 group-hover:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </span>
                        Buat Akun
                    </button>
                </div>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-sm text-amber-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-amber-600 hover:text-amber-500 transition-colors">
                        Masuk di sini
                    </a>
                </p>
            </div>

            <!-- Back to Home -->
            <div class="mt-4 text-center">
                <a href="/" class="text-sm text-amber-500 hover:text-amber-600 transition-colors">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Benefits -->
        {{-- <div class="bg-white rounded-lg border border-amber-200 p-6">
            <h3 class="text-lg font-semibold text-amber-900 mb-4 text-center">Mengapa Memilih E-Kasir Online?</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="flex items-center text-amber-700">
                    <svg class="w-4 h-4 text-amber-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Gratis 30 hari trial
                </div>
                <div class="flex items-center text-amber-700">
                    <svg class="w-4 h-4 text-amber-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Setup dalam 5 menit
                </div>
                <div class="flex items-center text-amber-700">
                    <svg class="w-4 h-4 text-amber-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Dukungan 24/7
                </div>
                <div class="flex items-center text-amber-700">
                    <svg class="w-4 h-4 text-amber-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Data aman & terenkripsi
                </div>
            </div>
        </div> --}}

        <!-- Footer -->
        <div class="text-center text-sm text-amber-600">
            <p>&copy; 2025 E-Kasir Online. Sistem kasir modern untuk bisnis retail.</p>
        </div>
    </div>
</body>
</html>
