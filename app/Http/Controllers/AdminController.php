<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => \App\Models\Category::count(),
            'total_users' => \App\Models\User::count(),
            'pending_orders' => Transaction::where('status', 'pending')->count(),
            'total_sales' => Transaction::where('status', 'completed')->sum('total_amount'),
            'pos_transactions' => Transaction::where('status', 'completed')->whereNull('user_id')->count(),
            'user_transactions' => Transaction::where('status', 'completed')->whereNotNull('user_id')->count()
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function orders()
    {
        $transactions = Transaction::with(['transactionDetails.product'])
                                 ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
                                 ->select('transactions.*', 'users.name as user_name', 'users.email as user_email')
                                 ->where('transactions.status', 'pending')
                                 ->orderBy('transactions.created_at', 'desc')
                                 ->paginate(10);

        return view('admin.orders', compact('transactions'));
    }

    public function approveOrder(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('admin.orders')->with('error', 'Order is not pending.');
        }

        DB::beginTransaction();
        try {
            // For user orders, stock is already reserved when added to cart
            // For POS orders, stock needs to be checked and decreased
            if ($transaction->user_id) {
                // User order - stock already reserved, just verify it's still available
                foreach ($transaction->transactionDetails as $detail) {
                    if ($detail->product->stock < $detail->quantity) {
                        throw new \Exception("Insufficient stock for {$detail->product->name}. Available: {$detail->product->stock}");
                    }
                }
                // Stock is already decreased when added to cart, no need to decrease again
            } else {
                // POS order - check and decrease stock
                foreach ($transaction->transactionDetails as $detail) {
                    if ($detail->product->stock < $detail->quantity) {
                        throw new \Exception("Insufficient stock for {$detail->product->name}. Available: {$detail->product->stock}");
                    }
                }

                // Reduce stock for POS orders
                foreach ($transaction->transactionDetails as $detail) {
                    $detail->product->decrement('stock', $detail->quantity);
                }
            }

            // Update transaction status
            $transaction->update([
                'status' => 'approved',
                'approved_by_id' => Auth::id()
            ]);

            DB::commit();

            return redirect()->route('admin.orders')->with('success', 'Order approved successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.orders')->with('error', $e->getMessage());
        }
    }

    public function rejectOrder(Request $request, Transaction $transaction)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        if ($transaction->status !== 'pending') {
            return redirect()->route('admin.orders')->with('error', 'Order is not pending.');
        }

        DB::beginTransaction();
        try {
            // For user orders, restore stock that was reserved when added to cart
            if ($transaction->user_id) {
                foreach ($transaction->transactionDetails as $detail) {
                    $detail->product->increment('stock', $detail->quantity);
                }
            }
            // For POS orders, no stock was reserved since POS transactions are completed immediately

            $transaction->update([
                'status' => 'rejected',
                'approved_by_id' => Auth::id(),
                'rejection_reason' => $request->rejection_reason
            ]);

            DB::commit();
            return redirect()->route('admin.orders')->with('success', 'Order rejected successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.orders')->with('error', 'Failed to reject order. Please try again.');
        }
    }

    public function pos()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        return view('admin.pos', compact('products'));
    }

    public function processPos(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            $transactionDetails = [];

            // Validate stock and calculate total
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }
                $subtotal = $product->selling_price * $item['quantity'];
                $total += $subtotal;

                $transactionDetails[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'subtotal' => $subtotal
                ];
            }

            // Create transaction (no user_id for POS sales)
            $transaction = Transaction::create([
                'user_id' => null, // Explicitly set to null for POS transactions
                'total_amount' => $total,
                'status' => 'completed',
                'approved_by_id' => Auth::id()
            ]);

            // Create transaction details and reduce stock
            foreach ($transactionDetails as $detail) {
                TransactionDetail::create(array_merge($detail, [
                    'transaction_id' => $transaction->id
                ]));

                // Reduce stock
                Product::find($detail['product_id'])->decrement('stock', $detail['quantity']);
            }

            DB::commit();

            return redirect()->route('admin.pos')->with('success', 'POS transaction completed successfully. Total: Rp ' . number_format($total, 0, ',', '.'));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.pos')->with('error', $e->getMessage());
        }
    }
}
