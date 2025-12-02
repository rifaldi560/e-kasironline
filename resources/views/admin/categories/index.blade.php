<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manajemen Kategori') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama Kategori</th>
                                    <th class="px-4 py-2 text-left">Deskripsi</th>
                                    <th class="px-4 py-2 text-left">Jumlah Produk</th>
                                    <th class="px-4 py-2 text-left">Dibuat</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                @forelse($categories as $category)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-2">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gray-100 dark:bg-gray-600 rounded-full flex items-center justify-center mr-3">
                                                    <svg class="w-4 h-4 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                    </svg>
                                                </div>
                                                <div class="text-sm font-medium">{{ $category->name }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate" title="{{ $category->description }}">
                                                {{ $category->description ?: 'Tidak ada deskripsi' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $category->products->count() }} produk
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $category->created_at->format('d M Y') }}<br>
                                            <small class="text-gray-500">{{ $category->created_at->format('H:i') }}</small>
                                        </td>
                                        <td class="px-4 py-2 space-x-2">
                                            <a href="{{ route('admin.categories.show', $category) }}"
                                               class="text-blue-600 hover:text-blue-900 text-sm">
                                                Lihat
                                            </a>
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               class="text-blue-600 hover:text-blue-900 text-sm">
                                                Edit
                                            </a>
                                            @if($category->products->count() === 0)
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs" title="Tidak dapat dihapus karena masih memiliki produk">Tidak dapat dihapus</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-2 text-center text-gray-500">
                                            No categories found. <a href="{{ route('admin.categories.create') }}" class="text-blue-600 hover:text-blue-900">Add first category</a>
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
