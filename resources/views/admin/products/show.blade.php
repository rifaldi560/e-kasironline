<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Product Details: :name', ['name' => $product->name]) }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Products
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Product Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <strong>Name:</strong> {{ $product->name }}
                                </div>
                                <div>
                                    <strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}
                                </div>
                                <div>
                                    <strong>Selling Price:</strong> Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </div>
                                <div>
                                    <strong>Purchase Price:</strong> Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                </div>
                                <div>
                                    <strong>Stock:</strong> {{ $product->stock }}
                                </div>
                                <div>
                                    <strong>Description:</strong>
                                    <p class="mt-1">{{ $product->description ?: 'No description available.' }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-4">Additional Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <strong>Created At:</strong> {{ $product->created_at->format('d M Y H:i') }}
                                </div>
                                <div>
                                    <strong>Updated At:</strong> {{ $product->updated_at->format('d M Y H:i') }}
                                </div>
                                <div>
                                    <strong>Profit Margin:</strong>
                                    @php
                                        $margin = $product->selling_price - $product->purchase_price;
                                        $percentage = $product->purchase_price > 0 ? (($margin / $product->purchase_price) * 100) : 0;
                                    @endphp
                                    Rp {{ number_format($margin, 0, ',', '.') }} ({{ number_format($percentage, 1) }}%)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
