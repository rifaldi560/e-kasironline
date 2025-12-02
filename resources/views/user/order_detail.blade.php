<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-900 leading-tight">
                {{ __('Detail Pesanan - #'.$transaction->id) }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('user.orders') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali ke Pesanan
                </a>
                @if($transaction->status === 'approved')
                    <a href="{{ route('user.orders.invoice', $transaction) }}" target="_blank"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        📄 Cetak Invoice
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Order Status -->
            <div class="bg-white rounded-xl shadow-sm border border-amber-200 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
                    <h3 class="text-lg font-semibold text-amber-900">Status Pesanan</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-amber-900">Status Pesanan</h3>
                            <p class="text-sm text-amber-700">
                                Dipesan pada {{ $transaction->created_at->format('l, F j, Y \a\t g:i A') }}
                            </p>
                        </div>
                        <div class="text-right">
                            @if($transaction->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ⏳ Menunggu Persetujuan
                                </span>
                            @elseif($transaction->status === 'approved')
                                <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ✅ Disetujui
                                </span>
                                @if($transaction->approvedBy)
                                    <p class="text-xs text-amber-600 mt-1">Disetujui oleh {{ $transaction->approvedBy->name }}</p>
                                @endif
                            @elseif($transaction->status === 'rejected')
                                <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded-full">
                                    ❌ Ditolak
                                </span>
                                @if($transaction->approvedBy)
                                    <p class="text-xs text-amber-600 mt-1">Ditolak oleh {{ $transaction->approvedBy->name }}</p>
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

            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-sm border border-amber-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
                    <h3 class="text-lg font-semibold text-amber-900">Item Pesanan</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($transaction->transactionDetails as $detail)
                            <div class="flex items-center justify-between py-4 border-b border-amber-100 last:border-b-0">
                                <div class="flex items-center space-x-4">
                                    @if($detail->product->image)
                                        <img src="{{ asset('storage/' . $detail->product->image) }}" alt="{{ $detail->product->name }}"
                                             class="w-12 h-12 object-cover rounded">
                                    @else
                                        <div class="w-12 h-12 bg-amber-100 rounded flex items-center justify-center">
                                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-medium text-amber-900">{{ $detail->product->name }}</h4>
                                        <p class="text-sm text-amber-700">
                                            Kategori: {{ $detail->product->category->name ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium text-amber-900">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }} x {{ $detail->quantity }}
                                    </p>
                                    <p class="text-sm font-bold text-amber-600">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Total -->
                    <div class="mt-6 pt-6 border-t border-amber-100">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-amber-900">Total Pembayaran:</span>
                            <span class="text-lg font-bold text-amber-600">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    @if($transaction->notes)
                        <div class="mt-4 p-4 bg-amber-50 rounded-lg border border-amber-200">
                            <h4 class="font-medium text-amber-900 mb-2">Catatan Pesanan:</h4>
                            <p class="text-sm text-amber-800">{{ $transaction->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
