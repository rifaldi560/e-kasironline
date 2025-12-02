<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Checkout') }}
            </h2>
            <a href="{{ route('user.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded transition-colors">
                Continue Shopping
            </a>
        </div>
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-200">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-amber-900 mb-6">Order Summary</h3>

                    <!-- Cart Items -->
                    <div class="space-y-4 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex items-center justify-between py-4 border-b border-amber-100 bg-amber-25 rounded-lg p-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-amber-900">{{ $item['product']->name }}</h4>
                                        <p class="text-sm text-amber-700">
                                            Category: {{ $item['product']->category->name ?? 'N/A' }}
                                        </p>
                                        <p class="text-sm text-amber-600">
                                            Quantity: {{ $item['quantity'] }} x Rp {{ number_format($item['product']->selling_price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-amber-600">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Total -->
                    <div class="border-t border-amber-200 pt-6">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-xl font-bold text-amber-900">Total Amount:</span>
                            <span class="text-xl font-bold text-amber-600">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Order Notes -->
                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-amber-800 mb-2">
                                Order Notes (Optional)
                            </label>
                            <form id="checkoutForm" method="POST" action="{{ route('user.checkout.process') }}">
                                @csrf
                                <textarea id="notes" name="notes" rows="3"
                                          class="w-full px-3 py-2 border border-amber-300 rounded-md shadow-sm focus:ring-amber-500 focus:border-amber-500 text-amber-900 placeholder-amber-400"
                                          placeholder="Any special instructions or notes for your order...">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />

                                <div class="mt-6 flex items-center justify-between">
                                    <div class="text-sm text-amber-600">
                                        <p>• Orders will be reviewed by admin before approval</p>
                                        <p>• You will receive notification once approved</p>
                                        <p>• Invoice will be available for approved orders</p>
                                    </div>
                                    <div class="space-x-3">
                                        <a href="{{ route('user.dashboard') }}"
                                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition-colors">
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-6 rounded transition-colors">
                                            Place Order
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
