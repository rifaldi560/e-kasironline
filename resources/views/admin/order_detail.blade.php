<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Order Details - #'.$transaction->id) }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.orders') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Orders
                </a>
                @if($transaction->status === 'approved')
                    <a href="{{ route('user.orders.invoice', $transaction) }}" target="_blank"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        📄 Print Invoice
                    </a>
                @endif
                @if($transaction->status === 'pending')
                    <form method="POST" action="{{ route('admin.orders.approve', $transaction) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                onclick="return confirm('Approve this order? Stock will be reduced.')">
                            ✅ Approve Order
                        </button>
                    </form>
                    <button onclick="openRejectModal({{ $transaction->id }}, {{ $transaction->user ? "'".addslashes($transaction->user->name)."'" : "'POS Sale'" }})"
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        ❌ Reject Order
                    </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Order Status -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Order Status</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Placed on {{ $transaction->created_at->format('l, F j, Y \a\t g:i A') }}
                            </p>
                        </div>
                        <div class="text-right">
                            @if($transaction->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ⏳ Pending Approval
                                </span>
                            @elseif($transaction->status === 'approved')
                                <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ✅ Approved
                                </span>
                                @if($transaction->approvedBy)
                                    <p class="text-xs text-gray-500 mt-1">Approved by {{ $transaction->approvedBy->name }}</p>
                                @endif
                            @elseif($transaction->status === 'rejected')
                                <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ❌ Rejected
                                </span>
                                @if($transaction->approvedBy)
                                    <p class="text-xs text-gray-500 mt-1">Rejected by {{ $transaction->approvedBy->name }}</p>
                                @endif
                            @else
                                <span class="bg-gray-100 text-gray-800 text-sm font-medium px-3 py-1 rounded-full">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            @if($transaction->user)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold">Customer Information</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Order placed by registered user
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="font-medium">{{ $transaction->user->name }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $transaction->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Customer ID: {{ $transaction->user->id }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Joined: {{ $transaction->user->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold">POS Sale</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Direct sale through POS system
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Order Items -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Order Items</h3>

                    <div class="space-y-4">
                        @foreach($transaction->transactionDetails as $detail)
                            <div class="flex items-center justify-between py-4 border-b border-gray-200 dark:border-gray-600 last:border-b-0">
                                <div class="flex items-center space-x-4">
                                    @if($detail->product->image)
                                        <img src="{{ asset('storage/' . $detail->product->image) }}" alt="{{ $detail->product->name }}"
                                             class="w-12 h-12 object-cover rounded">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 dark:bg-gray-600 rounded flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-medium">{{ $detail->product->name }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            Category: {{ $detail->product->category->name ?? 'N/A' }}
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            Stock after sale: {{ $detail->product->stock }} remaining
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }} x {{ $detail->quantity }}
                                    </p>
                                    <p class="text-sm font-bold text-green-600">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Total -->
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-600">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">Total Amount:</span>
                            <span class="text-lg font-bold text-green-600">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    @if($transaction->notes)
                        <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded">
                            <h4 class="font-medium mb-2">Order Notes:</h4>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $transaction->notes }}</p>
                        </div>
                    @endif

                    @if($transaction->rejection_reason)
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded">
                            <h4 class="font-medium mb-2 text-red-800">Rejection Reason:</h4>
                            <p class="text-sm text-red-700">{{ $transaction->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Order Modal -->
    <div id="rejectModal" class="fixed inset-0 bg-amber-900 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border border-amber-200 w-11/12 md:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-amber-900">Reject Order</h3>
                    <button onclick="closeRejectModal()" class="text-amber-400 hover:text-amber-600">
                        <span class="text-2xl">&times;</span>
                    </button>
                </div>

                <div class="mb-4">
                    <p class="text-sm text-amber-700 mb-2">Order: <span id="rejectOrderId" class="font-semibold"></span></p>
                    <p class="text-sm text-amber-700 mb-4">Customer: <span id="rejectCustomerName" class="font-semibold"></span></p>
                </div>

                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-amber-800 mb-2">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason"
                                  class="w-full px-3 py-2 border border-amber-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500 resize-vertical"
                                  rows="4" placeholder="Masukkan alasan penolakan pesanan..." required></textarea>
                        <p class="mt-1 text-xs text-amber-600">Alasan ini akan dikirimkan ke pelanggan</p>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRejectModal()"
                                class="px-4 py-2 text-sm font-medium text-amber-700 bg-white border border-amber-300 rounded-md hover:bg-amber-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Tolak Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openRejectModal(transactionId, customerName) {
            document.getElementById('rejectOrderId').textContent = '#' + transactionId;
            document.getElementById('rejectCustomerName').textContent = customerName;
            document.getElementById('rejectForm').action = '/admin/orders/' + transactionId + '/reject';
            document.getElementById('rejection_reason').value = '';
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const rejectModal = document.getElementById('rejectModal');
            if (event.target == rejectModal) {
                rejectModal.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
