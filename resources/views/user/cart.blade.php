<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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

            @if(count($cartItems) > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-200">
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($cartItems as $item)
                                <div class="flex items-center justify-between p-4 border border-amber-100 rounded-lg bg-amber-25">
                                    <div class="flex items-center space-x-4">
                                        <div>
                                            <h3 class="text-lg font-semibold text-amber-900">
                                                {{ $item['product']->name }}
                                            </h3>
                                            <p class="text-sm text-amber-700">
                                                {{ $item['product']->category->name ?? 'Uncategorized' }}
                                            </p>
                                            <p class="text-sm text-amber-600">
                                                Rp {{ number_format($item['product']->selling_price, 0, ',', '.') }} each
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center space-x-2">
                                            <form method="POST" action="{{ route('user.cart.update', $item['product']) }}" class="flex items-center space-x-2">
                                                @csrf
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}"
                                                       class="w-16 px-2 py-1 border border-amber-300 rounded text-sm text-center focus:border-amber-500 focus:ring-amber-500">
                                                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-1 px-3 rounded text-sm transition-colors">
                                                    Update
                                                </button>
                                            </form>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-lg font-bold text-amber-600">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </p>
                                            <form method="POST" action="{{ route('user.cart.remove', $item['product']) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm underline font-medium">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 pt-6 border-t border-amber-200">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold text-amber-900">Total:</span>
                                <span class="text-xl font-bold text-amber-600">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <form method="POST" action="{{ route('user.cart.clear') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                        Clear Cart
                                    </button>
                                </form>

                                <div class="flex space-x-2">
                                    <a href="{{ route('user.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded transition-colors">
                                        Continue Shopping
                                    </a>
                                    <a href="{{ route('user.checkout') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                        Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-200">
                    <div class="p-6 text-center">
                        <div class="text-amber-500 mb-4">
                            <svg class="mx-auto h-12 w-12 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5M7 13l-1.5-3M18.5 8l-1.5 3"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-amber-900 mb-2">Your cart is empty</h3>
                        <p class="text-amber-600 mb-4">Add some products to get started!</p>
                        <a href="{{ route('user.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded transition-colors">
                            Start Shopping
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
