<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $transaction->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-white text-gray-900 p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">INVOICE</h1>
            <p class="text-gray-600">E-Kasir Online - Point of Sale System</p>
        </div>

        <!-- Invoice Info -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-semibold text-lg mb-2">Bill To:</h3>
                <p class="text-gray-700">{{ $transaction->user->name }}</p>
                <p class="text-gray-600">{{ $transaction->user->email }}</p>
            </div>
            <div class="text-right">
                <h3 class="font-semibold text-lg mb-2">Invoice Details:</h3>
                <p><strong>Invoice #:</strong> {{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Date:</strong> {{ $transaction->created_at->format('F j, Y') }}</p>
                <p><strong>Time:</strong> {{ $transaction->created_at->format('g:i A') }}</p>
                <p><strong>Status:</strong>
                    <span class="px-2 py-1 text-sm font-medium rounded
                        @if($transaction->status === 'approved') bg-green-100 text-green-800
                        @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($transaction->status === 'rejected') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-8">
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="border border-gray-300 px-4 py-2 text-left">Item</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Category</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Qty</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Unit Price</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->transactionDetails as $detail)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->product->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->product->category->name ?? 'N/A' }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $detail->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="4" class="border border-gray-300 px-4 py-3 text-right font-semibold">TOTAL:</td>
                        <td class="border border-gray-300 px-4 py-3 text-right font-bold text-lg">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer -->
        <div class="grid grid-cols-2 gap-8 mt-12">
            <div>
                <h4 class="font-semibold mb-2">Terms & Conditions:</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Payment is due upon receipt</li>
                    <li>• Goods sold are not returnable</li>
                    <li>• Thank you for your business</li>
                </ul>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">
                    Generated on {{ now()->format('F j, Y \a\t g:i A') }}<br>
                    E-Kasir Online System
                </p>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-8 no-print">
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                🖨️ Print Invoice
            </button>
            <a href="{{ route('user.orders.show', $transaction) }}" class="ml-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                ← Back to Order
            </a>
        </div>
    </div>

    <script>
        // Auto-print when loaded (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
