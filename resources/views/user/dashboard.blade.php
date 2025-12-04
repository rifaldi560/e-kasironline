<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Product Catalog') }}
            </h2>
            <div class="flex items-center space-x-4">
                <a href="{{ route('user.orders') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition-colors inline-flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>My Orders</span>
                </a>
                <a href="{{ route('user.cart') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition-colors inline-flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5M7 13l-1.5-3M18.5 8l-1.5 3"></path>
                    </svg>
                    <span>Cart @if(session('cart')) ({{ count(session('cart')) }}) @endif</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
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

            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow border border-amber-100">
                        <div class="p-6">
                            <div class="flex flex-col">
                                <h3 class="text-lg font-semibold text-amber-900 mb-2">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-sm text-amber-700 mb-2">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </p>

                                <p class="text-sm text-amber-800 mb-4 flex-grow">
                                    {{ Str::limit($product->description ?: 'No description available.', 100) }}
                                </p>

                                <div class="mt-auto">
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-lg font-bold text-amber-600">
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-sm text-amber-600">
                                            Stock: {{ $product->stock }}
                                        </span>
                                    </div>

                                    <form method="POST" action="{{ route('user.cart.add', $product) }}" class="inline">
                                        @csrf
                                        <div class="flex items-center space-x-2">
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                                   class="w-16 px-2 py-1 border border-amber-300 rounded text-sm focus:border-amber-500 focus:ring-amber-500">
                                            <button type="submit"
                                                    class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded text-sm transition-colors">
                                                Add to Cart
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-100">
                            <div class="p-6 text-center text-amber-600">
                                No products available at the moment.
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>

            <!-- Cart Summary (if cart exists) -->
            @if(session('cart'))
                {{-- <div class="mt-4 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Cart Summary</h3>
                        <div class="space-y-2"> --}}
                            @php
                                $total = 0;
                                $cart = session('cart', []);
                            @endphp
                            @foreach($cart as $productId => $item)
                                @php
                                    $product = \App\Models\Product::find($productId);
                                    $subtotal = $product->selling_price * $item['quantity'];
                                    $total += $subtotal;
                                @endphp
                                {{-- <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                                    <div>
                                        <span class="font-medium">{{ $product->name }}</span>
                                        <span class="text-sm text-gray-500 ml-2">x{{ $item['quantity'] }}</span>
                                    </div>
                                    <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div> --}}
                            @endforeach
                        {{-- </div>
                        <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                            <span class="text-lg font-bold">Total:</span>
                            <span class="text-lg font-bold text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div> --}}
                        {{-- <div class="mt-4 text-center">
                            <a href="{{ route('user.cart') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                View Full Cart & Checkout
                            </a>
                        </div> --}}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
