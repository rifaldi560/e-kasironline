    <x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Tambah Kategori Baru') }}
            </h2>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors inline-flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Kategori</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg border border-amber-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
                    <h3 class="text-lg font-semibold text-amber-900">Informasi Kategori</h3>
                    <p class="text-sm text-amber-700">Masukkan detail kategori untuk mengorganisir produk Anda</p>
                </div>

                <form method="POST" action="{{ route('admin.categories.store') }}" class="p-6 space-y-6">
                    @csrf

                    <!-- Category Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-amber-800 mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input id="name" name="name" type="text"
                               class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25"
                               placeholder="Masukkan nama kategori"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-amber-800 mb-2">
                            Deskripsi Kategori
                        </label>
                        <textarea id="description" name="description" rows="4"
                                  class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-amber-300 placeholder-amber-400 text-amber-900 focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm bg-amber-25 resize-vertical"
                                  placeholder="Jelaskan kategori ini (opsional)">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-amber-600">Deskripsi membantu mengidentifikasi tujuan kategori ini</p>
                    </div>



                    <!-- Submit Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-6 border-t border-amber-100">
                        <a href="{{ route('admin.categories.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                                class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-6 rounded-lg transition-colors inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="mt-6 bg-amber-50 rounded-lg border border-amber-200 p-4">
                <h4 class="text-sm font-medium text-amber-900 mb-2">Tips Membuat Kategori</h4>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>• Gunakan nama yang jelas dan deskriptif</li>
                    <li>• Pertimbangkan hierarki kategori jika diperlukan</li>
                    <li>• Kategori dapat diedit kapan saja</li>
                    <li>• Kategori tanpa produk dapat dihapus</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
