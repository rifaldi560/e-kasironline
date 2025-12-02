<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Detail Kategori - '.$category->name) }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali ke Kategori
                </a>
                <a href="{{ route('admin.categories.edit', $category) }}"
                   class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Edit Kategori
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Category Info -->
            <div class="bg-white rounded-xl shadow-sm border border-amber-200 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
                    <h3 class="text-lg font-semibold text-amber-900">Informasi Kategori</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-amber-900">{{ $category->name }}</h3>
                            <p class="text-sm text-amber-700">
                                Dibuat pada {{ $category->created_at->format('l, F j, Y \a\t g:i A') }}
                            </p>
                            @if($category->updated_at != $category->created_at)
                                <p class="text-sm text-amber-700">
                                    Terakhir diupdate: {{ $category->updated_at->format('l, F j, Y \a\t g:i A') }}
                                </p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="bg-amber-100 text-amber-800 text-sm font-medium px-3 py-1 rounded-full">
                                📦 {{ $category->products->count() }} Produk
                            </span>
                        </div>
                    </div>

                    @if($category->description)
                        <div class="mt-4">
                            <h4 class="font-medium text-amber-800 mb-2">Deskripsi:</h4>
                            <p class="text-sm text-amber-700">{{ $category->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Category Products -->
            <div class="bg-white rounded-xl shadow-sm border border-amber-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
                    <h3 class="text-lg font-semibold text-amber-900">Produk dalam Kategori Ini</h3>
                </div>
                <div class="p-6">
                    @if($category->products->count() > 0)
                        <div class="space-y-4">
                            @foreach($category->products as $product)
                                <div class="flex items-center justify-between py-4 border-b border-amber-100 last:border-b-0">
                                    <div class="flex items-center space-x-4">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                 class="w-12 h-12 object-cover rounded">
                                        @else
                                            <div class="w-12 h-12 bg-amber-100 rounded flex items-center justify-center">
                                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <h4 class="font-medium text-amber-900">{{ $product->name }}</h4>
                                            <p class="text-sm text-amber-700">
                                                Stok: {{ $product->stock }} | Harga: Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="text-amber-600 hover:text-amber-700 transition-colors font-medium">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Products Summary -->
                        <div class="mt-6 pt-6 border-t border-amber-100">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-amber-900">Total Produk:</span>
                                <span class="text-lg font-bold text-amber-600">
                                    {{ $category->products->count() }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <span class="font-medium text-amber-800">Total Stok:</span>
                                <span class="font-medium text-amber-700">
                                    {{ $category->products->sum('stock') }} item
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-amber-900">Belum ada produk</h3>
                            <p class="mt-1 text-sm text-amber-600">
                                Kategori ini belum memiliki produk apapun.
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('admin.products.create') }}?category={{ $category->id }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-500 hover:bg-amber-600 transition-colors">
                                    Tambah Produk Pertama
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
