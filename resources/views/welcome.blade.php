<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Kasir Online - Sistem Kasir Modern</title>
    <meta name="description" content="Sistem kasir online modern untuk usaha retail dan restoran dengan fitur lengkap manajemen produk, transaksi, dan laporan.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-amber-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-amber-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <h1 class="text-xl font-bold text-amber-900">E-Kasir Online</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded transition-colors">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-amber-600 hover:text-amber-700 font-medium">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-medium">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-amber-400 via-orange-300 to-amber-500 text-white">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8 lg:items-center">
                <div class="lg:col-span-6">
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6">
                        Sistem Kasir Online
                        <span class="block text-amber-200">Modern & Efisien</span>
                    </h1>
                    <p class="text-xl mb-8 text-amber-100">
                        Kelola bisnis retail Anda dengan mudah. Sistem kasir online lengkap dengan manajemen produk, transaksi real-time, dan laporan akurat.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        @guest
                            <a href="{{ route('register') }}" class="bg-white text-amber-600 font-bold py-3 px-8 rounded-lg hover:bg-amber-50 transition-colors text-center">
                                Mulai Sekarang - Gratis
                            </a>
                            <a href="#features" class="border-2 border-white text-white font-bold py-3 px-8 rounded-lg hover:bg-white hover:text-amber-600 transition-colors text-center">
                                Pelajari Lebih Lanjut
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="bg-white text-amber-600 font-bold py-3 px-8 rounded-lg hover:bg-amber-50 transition-colors text-center">
                                Masuk ke Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="lg:col-span-6 mt-12 lg:mt-0">
                    <div class="relative">
                        <div class="bg-white rounded-xl shadow-2xl p-8 transform rotate-3 hover:rotate-0 transition-transform duration-300">
                            <div class="bg-amber-50 rounded-lg p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-bold text-amber-900">Transaksi Hari Ini</h3>
                                    <span class="text-2xl">💰</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-amber-700">Total Penjualan</span>
                                        <span class="font-bold text-amber-900">Rp 2.450.000</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-amber-700">Jumlah Transaksi</span>
                                        <span class="font-bold text-amber-900">45</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-amber-700">Produk Terjual</span>
                                        <span class="font-bold text-amber-900">127</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-amber-900 mb-4">
                    Fitur Lengkap untuk Bisnis Anda
                </h2>
                <p class="text-xl text-amber-700 max-w-3xl mx-auto">
                    Semua yang Anda butuhkan untuk mengelola bisnis retail dengan profesional dan efisien.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">Manajemen Produk</h3>
                    <p class="text-amber-700">
                        Kelola katalog produk dengan mudah, termasuk harga, stok, kategori, dan gambar produk.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">Transaksi Real-time</h3>
                    <p class="text-amber-700">
                        Proses transaksi dengan cepat dan akurat. Dukungan untuk penjualan tunai dan kredit.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">Multi-User System</h3>
                    <p class="text-amber-700">
                        Sistem role-based dengan admin dan user biasa. Kontrol akses yang ketat dan aman.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">Laporan & Analitik</h3>
                    <p class="text-amber-700">
                        Laporan penjualan detail, grafik performa, dan analitik bisnis untuk pengambilan keputusan.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5M7 13l-1.5-3M18.5 8l-1.5 3"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">Keranjang Belanja</h3>
                    <p class="text-amber-700">
                        Sistem keranjang canggih dengan reservasi stok otomatis dan checkout yang aman.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2">POS Terminal</h3>
                    <p class="text-amber-700">
                        Terminal Point of Sale untuk penjualan langsung dengan interface yang user-friendly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-amber-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-amber-900 mb-4">
                    Dipercaya Oleh Ratusan Bisnis
                </h2>
                <p class="text-xl text-amber-700">
                    Bergabunglah dengan ribuan merchant yang telah memilih E-Kasir Online
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold text-amber-600 mb-2">1,200+</div>
                    <div class="text-amber-700">Bisnis Terdaftar</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-amber-600 mb-2">50,000+</div>
                    <div class="text-amber-700">Transaksi Bulanan</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-amber-600 mb-2">98%</div>
                    <div class="text-amber-700">Kepuasan Pelanggan</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-amber-600 mb-2">24/7</div>
                    <div class="text-amber-700">Dukungan Teknis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-amber-500 to-orange-500">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                Siap Tingkatkan Bisnis Anda?
            </h2>
            <p class="text-xl text-amber-100 mb-8">
                Mulai gunakan E-Kasir Online hari ini dan rasakan kemudahan mengelola bisnis retail secara modern.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest
                    <a href="{{ route('register') }}" class="bg-white text-amber-600 font-bold py-3 px-8 rounded-lg hover:bg-amber-50 transition-colors">
                        Daftar Sekarang - Gratis
                    </a>
                    <a href="{{ route('login') }}" class="border-2 border-white text-white font-bold py-3 px-8 rounded-lg hover:bg-white hover:text-amber-600 transition-colors">
                        Masuk ke Akun
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="bg-white text-amber-600 font-bold py-3 px-8 rounded-lg hover:bg-amber-50 transition-colors">
                        Masuk ke Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-amber-900 text-amber-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-xl font-bold text-white mb-4">E-Kasir Online</h3>
                    <p class="text-amber-200 mb-4">
                        Sistem kasir online modern untuk membantu bisnis retail Anda berkembang dengan teknologi terkini.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-amber-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="text-amber-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Produk</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Fitur</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Harga</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Demo</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Dukungan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Bantuan</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Kontak</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition-colors">Status</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-amber-700 mt-8 pt-8 text-center">
                <p class="text-amber-200">
                    &copy; 2025 E-Kasir Online. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
