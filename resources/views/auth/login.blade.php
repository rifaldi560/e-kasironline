<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - E-Kasir Online</title>
    <meta name="description" content="Masuk ke akun E-Kasir Online untuk mengelola bisnis retail Anda">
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
                Masuk ke Akun Anda
            </h2>
            <p class="mt-2 text-sm text-amber-700">
                Kelola bisnis retail Anda dengan mudah dan profesional
            </p>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-xl shadow-lg border border-amber-200 p-8">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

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
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                           placeholder="Masukkan kata sandi">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox"
                               class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-amber-300 rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-amber-700">
                            Ingat saya
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-amber-600 hover:text-amber-500 transition-colors">
                                Lupa kata sandi?
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-colors">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-amber-500 group-hover:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                        </span>
                        Masuk
                    </button>
                </div>
            </form>

            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-sm text-amber-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-amber-600 hover:text-amber-500 transition-colors">
                        Daftar sekarang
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

        <!-- Footer -->
        <div class="text-center text-sm text-amber-600">
            <p>&copy; 2025 E-Kasir Online. Sistem kasir modern untuk bisnis retail.</p>
        </div>
    </div>
</body>
</html>
