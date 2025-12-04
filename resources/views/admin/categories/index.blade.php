<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Manajemen Kategori') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition-colors inline-flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                    <h3 class="text-lg font-semibold text-amber-900">Daftar Kategori</h3>
                    <p class="text-sm text-amber-700">Kelola semua kategori produk dalam sistem</p>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-amber-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-amber-900">Nama Kategori</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-amber-900">Deskripsi</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-amber-900">Jumlah Produk</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-amber-900">Dibuat</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-amber-900">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-amber-100">
                                @forelse($categories as $category)
                                    <tr class="hover:bg-amber-25">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center mr-3">
                                                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                    </svg>
                                                </div>
                                                <div class="text-sm font-semibold text-amber-900">{{ $category->name }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm text-amber-700 max-w-xs truncate" title="{{ $category->description }}">
                                                {{ $category->description ?: 'Tidak ada deskripsi' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="bg-amber-100 text-amber-800 text-sm font-medium px-3 py-1 rounded-full">
                                                {{ $category->products->count() }} produk
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm text-amber-800">
                                                {{ $category->created_at->format('d M Y') }}
                                            </div>
                                            <div class="text-xs text-amber-600">
                                                {{ $category->created_at->format('H:i') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.categories.show', $category) }}"
                                                   class="text-amber-600 hover:text-amber-700 text-sm font-medium transition-colors">
                                                    Lihat
                                                </a>
                                                <a href="{{ route('admin.categories.edit', $category) }}"
                                                   class="text-amber-600 hover:text-amber-700 text-sm font-medium transition-colors">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-700 text-sm font-medium transition-colors"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?{{ $category->products->count() > 0 ? ' Semua produk dalam kategori ini juga akan dihapus.' : '' }}')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center">
                                            <svg class="mx-auto h-12 w-12 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-amber-900">Belum ada kategori</h3>
                                            <p class="mt-1 text-sm text-amber-600">
                                                Belum ada kategori yang dibuat dalam sistem.
                                            </p>
                                            <div class="mt-6">
                                                <a href="{{ route('admin.categories.create') }}"
                                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-500 hover:bg-amber-600 transition-colors">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Tambah Kategori Pertama
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
