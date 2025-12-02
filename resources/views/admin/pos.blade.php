<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Point of Sale Terminal') }}
        </h2>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Product Selection -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Available Products</h3>

                            <!-- Category Filter -->
                            <div class="mb-4">
                                <select id="categoryFilter" class="border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                    <option value="">All Categories</option>
                                    @php
                                        $categories = \App\Models\Category::all();
                                    @endphp
                                    @foreach($categories as $category)
                                        <option value="category-{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Products Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="productsGrid">
                                @foreach($products as $product)
                                    <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 product-item"
                                         data-category="category-{{ $product->category_id }}">
                                        <h4 class="font-semibold text-sm mb-2">{{ $product->name }}</h4>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">{{ $product->category->name }}</p>
                                        <p class="text-sm font-bold text-green-600 mb-2">
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-gray-500 mb-3">Stock: {{ $product->stock }}</p>

                                        <div class="flex items-center space-x-2">
                                            <input type="number" min="1" max="{{ $product->stock }}"
                                                   class="w-16 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded text-sm quantity-input"
                                                   data-product-id="{{ $product->id }}" value="1">
                                            <button onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }}, {{ $product->stock }})"
                                                    class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">
                                                Add
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg sticky top-6">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Current Sale</h3>

                            <form id="posForm" method="POST" action="{{ route('admin.pos.process') }}">
                                @csrf
                                <div id="cartItems" class="space-y-3 mb-4">
                                    <!-- Cart items will be added here -->
                                    <p class="text-gray-500 text-sm">No items added yet</p>
                                </div>

                                <div class="border-t border-gray-200 dark:border-gray-600 pt-4">
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-lg font-bold">Total:</span>
                                        <span id="cartTotal" class="text-lg font-bold text-green-600">Rp 0</span>
                                    </div>

                                    <button type="submit" id="completeSaleBtn"
                                            class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                                            disabled>
                                        Complete Sale
                                    </button>

                                    <button type="button" onclick="clearCart()"
                                            class="w-full mt-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                        Clear Cart
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = {};

        function addToCart(productId, productName, price, maxStock) {
            const quantityInput = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
            const quantity = parseInt(quantityInput.value);

            if (quantity < 1 || quantity > maxStock) {
                alert('Invalid quantity');
                return;
            }

            if (cart[productId]) {
                if (cart[productId].quantity + quantity > maxStock) {
                    alert('Not enough stock available');
                    return;
                }
                cart[productId].quantity += quantity;
            } else {
                cart[productId] = {
                    name: productName,
                    price: price,
                    quantity: quantity,
                    maxStock: maxStock
                };
            }

            updateCartDisplay();
        }

        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const completeSaleBtn = document.getElementById('completeSaleBtn');

            let total = 0;
            let itemCount = 0;

            cartItems.innerHTML = '';

            for (const [productId, item] of Object.entries(cart)) {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                itemCount++;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600';
                itemDiv.innerHTML = `
                    <div class="flex-1">
                        <p class="font-medium text-sm">${item.name}</p>
                        <p class="text-xs text-gray-500">Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="font-semibold">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        <button onclick="removeFromCart(${productId})" class="text-red-500 hover:text-red-700 text-sm">×</button>
                    </div>
                `;
                cartItems.appendChild(itemDiv);

                // Add hidden input for form submission
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `items[${itemCount - 1}][product_id]`;
                hiddenInput.value = productId;
                cartItems.appendChild(hiddenInput);

                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `items[${itemCount - 1}][quantity]`;
                quantityInput.value = item.quantity;
                cartItems.appendChild(quantityInput);
            }

            if (itemCount === 0) {
                cartItems.innerHTML = '<p class="text-gray-500 text-sm">No items added yet</p>';
            }

            cartTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            completeSaleBtn.disabled = itemCount === 0;
        }

        function removeFromCart(productId) {
            delete cart[productId];
            updateCartDisplay();
        }

        function clearCart() {
            cart = {};
            updateCartDisplay();
        }

        // Category filtering
        document.getElementById('categoryFilter').addEventListener('change', function() {
            const selectedCategory = this.value;
            const products = document.querySelectorAll('.product-item');

            products.forEach(product => {
                if (!selectedCategory || product.dataset.category === selectedCategory) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    </script>
</x-app-layout>
