<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Order Approval Management') }}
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

            <div class="bg-white rounded-xl shadow-sm border border-amber-200 overflow-hidden">
                <div class="p-6 text-amber-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-amber-100">
                            <thead class="bg-amber-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Total Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Items</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-amber-50">
                                @forelse($transactions as $transaction)
                                    <tr class="hover:bg-amber-25 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-amber-900">#{{ $transaction->id }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-amber-900">{{ $transaction->user_name ?: 'POS Sale' }}</div>
                                            <div class="text-sm text-amber-600">{{ $transaction->user_email ?: 'Direct Sale' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-amber-600">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-amber-900">{{ $transaction->created_at->format('d M Y') }}</div>
                                            <div class="text-sm text-amber-600">{{ $transaction->created_at->format('H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-amber-900">{{ $transaction->transactionDetails->count() }} item(s)</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button onclick="showOrderDetails({{ $transaction->id }})"
                                                    class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                                                View Details
                                            </button>
                                            <form method="POST" action="{{ route('admin.orders.approve', $transaction) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                                        onclick="return confirm('Approve this order? Stock will be reduced.')">
                                                    Approve
                                                </button>
                                            </form>
                                            <button onclick="openRejectModal({{ $transaction->id }}, {{ $transaction->user_name ? "'".addslashes($transaction->user_name)."'" : "'POS Sale'" }})"
                                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                                Reject
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-amber-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                <h3 class="text-lg font-medium text-amber-900 mb-1">Belum ada pesanan pending</h3>
                                                <p class="text-amber-600 mb-4">Semua pesanan sudah diproses atau belum ada pesanan baru</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="orderModal" class="fixed inset-0 bg-amber-900 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border border-amber-200 w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-amber-900" id="modalTitle">Order Details</h3>
                    <button onclick="closeModal()" class="text-amber-400 hover:text-amber-600">
                        <span class="text-2xl">&times;</span>
                    </button>
                </div>
                <div id="modalContent">
                    <!-- Content will be loaded here -->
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
        function showOrderDetails(transactionId) {
            // This would typically make an AJAX call to get order details
            // For now, we'll just show a placeholder
            document.getElementById('modalContent').innerHTML = `
                <div class="text-center py-8">
                    <p class="text-gray-600">Order details for transaction #${transactionId}</p>
                    <p class="text-sm text-gray-500 mt-2">This feature would load detailed order information via AJAX</p>
                </div>
            `;
            document.getElementById('orderModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('orderModal').classList.add('hidden');
        }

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

        // Close modals when clicking outside
        window.onclick = function(event) {
            const orderModal = document.getElementById('orderModal');
            const rejectModal = document.getElementById('rejectModal');

            if (event.target == orderModal) {
                orderModal.classList.add('hidden');
            }
            if (event.target == rejectModal) {
                rejectModal.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
