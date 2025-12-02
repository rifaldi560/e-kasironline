<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            margin: 0;
            color: #333;
        }

        .header p {
            font-size: 14px;
            margin: 5px 0;
            color: #666;
        }

        .invoice-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .invoice-info .left, .invoice-info .right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .invoice-info .right {
            text-align: right;
        }

        .invoice-info h3 {
            font-size: 16px;
            margin: 0 0 10px 0;
            color: #333;
        }

        .invoice-info p {
            margin: 3px 0;
            font-size: 12px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
            font-size: 12px;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .footer-table {
            display: table;
            width: 100%;
        }

        .footer-left, .footer-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .footer-right {
            text-align: right;
        }

        .footer p {
            margin: 3px 0;
            font-size: 10px;
            color: #666;
        }

        .terms {
            margin-top: 20px;
        }

        .terms ul {
            margin: 0;
            padding-left: 15px;
        }

        .terms li {
            margin: 2px 0;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>INVOICE</h1>
        <p>E-Kasir Online - Point of Sale System</p>
    </div>

    <!-- Invoice Info -->
    <div class="invoice-info">
        <div class="left">
            <h3>Bill To:</h3>
            <p><strong>{{ $user->name }}</strong></p>
            <p>{{ $user->email }}</p>
        </div>
        <div class="right">
            <h3>Invoice Details:</h3>
            <p><strong>Invoice #:</strong> {{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Date:</strong> {{ $transaction->created_at->format('F j, Y') }}</p>
            <p><strong>Time:</strong> {{ $transaction->created_at->format('g:i A') }}</p>
            <p><strong>Status:</strong>
                <span class="status-badge status-approved">
                    {{ ucfirst($transaction->status) }}
                </span>
            </p>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Category</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->transactionDetails as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->product->category->name ?? 'N/A' }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-table">
            <div class="footer-left">
                <div class="terms">
                    <strong>Terms & Conditions:</strong>
                    <ul>
                        <li>Payment is due upon receipt</li>
                        <li>Goods sold are not returnable</li>
                        <li>Thank you for your business</li>
                    </ul>
                </div>
            </div>
            <div class="footer-right">
                <p><strong>Generated on:</strong> {{ now()->format('F j, Y \a\t g:i A') }}</p>
                <p><strong>E-Kasir Online System</strong></p>
            </div>
        </div>
    </div>
</body>
</html>
