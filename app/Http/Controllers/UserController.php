<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function dashboard()
    {
        $products = Product::with('category')->where('stock', '>', 0)->paginate(12);
        return view('user.dashboard', compact('products'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock
        ]);

        DB::beginTransaction();
        try {
            // Refresh product to get latest stock
            $product->refresh();

            if ($product->stock < $request->quantity) {
                return redirect()->back()->with('error', 'Insufficient stock available!');
            }

            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {
                $oldQuantity = $cart[$product->id]['quantity'];
                $newQuantity = $oldQuantity + $request->quantity;

                // Decrease additional stock
                $product->decrement('stock', $request->quantity);
                $cart[$product->id]['quantity'] = $newQuantity;
            } else {
                // Decrease stock for new item
                $product->decrement('stock', $request->quantity);
                $cart[$product->id] = [
                    'name' => $product->name,
                    'price' => $product->selling_price,
                    'quantity' => $request->quantity
                ];
            }

            session()->put('cart', $cart);
            DB::commit();

            return redirect()->back()->with('success', 'Product added to cart successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to add product to cart. Please try again.');
        }
    }

    public function updateCart(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {
                $oldQuantity = $cart[$product->id]['quantity'];
                $newQuantity = $request->quantity;

                // Refresh product to get latest stock
                $product->refresh();

                if ($newQuantity > $oldQuantity) {
                    // Increasing quantity - need to decrease additional stock
                    $additionalQuantity = $newQuantity - $oldQuantity;
                    if ($product->stock < $additionalQuantity) {
                        return redirect()->route('user.cart')->with('error', 'Insufficient stock available!');
                    }
                    $product->decrement('stock', $additionalQuantity);
                } elseif ($newQuantity < $oldQuantity) {
                    // Decreasing quantity - need to increase stock back
                    $reduceQuantity = $oldQuantity - $newQuantity;
                    $product->increment('stock', $reduceQuantity);
                }
                // If quantity is the same, no stock change needed

                $cart[$product->id]['quantity'] = $newQuantity;
                session()->put('cart', $cart);
            }

            DB::commit();
            return redirect()->route('user.cart')->with('success', 'Cart updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('user.cart')->with('error', 'Failed to update cart. Please try again.');
        }
    }

    public function removeFromCart(Product $product)
    {
        DB::beginTransaction();
        try {
            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {
                $quantity = $cart[$product->id]['quantity'];

                // Restore stock
                $product->increment('stock', $quantity);

                unset($cart[$product->id]);
                session()->put('cart', $cart);
            }

            DB::commit();
            return redirect()->route('user.cart')->with('success', 'Product removed from cart successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('user.cart')->with('error', 'Failed to remove product from cart. Please try again.');
        }
    }

    public function clearCart()
    {
        DB::beginTransaction();
        try {
            $cart = session()->get('cart', []);

            // Restore stock for all items in cart
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if ($product) {
                    $product->increment('stock', $item['quantity']);
                }
            }

            session()->forget('cart');
            DB::commit();

            return redirect()->route('user.cart')->with('success', 'Cart cleared successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('user.cart')->with('error', 'Failed to clear cart. Please try again.');
        }
    }

    public function cart()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.dashboard')->with('error', 'Your cart is empty!');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product) {
                // Remove invalid product from cart
                unset($cart[$productId]);
                session()->put('cart', $cart);
                continue;
            }
            $subtotal = $product->selling_price * $item['quantity'];
            $total += $subtotal;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
        }

        return view('user.cart', compact('cartItems', 'total'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.dashboard')->with('error', 'Your cart is empty!');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('user.dashboard')->with('error', 'Some products are no longer available or insufficient stock!');
            }
            $subtotal = $product->selling_price * $item['quantity'];
            $total += $subtotal;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
        }

        return view('user.checkout', compact('cartItems', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.dashboard')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();
        try {
            $total = 0;

            // Calculate total and validate stock
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if (!$product || $product->stock < $item['quantity']) {
                    throw new \Exception('Insufficient stock for ' . $product->name);
                }
                $total += $product->selling_price * $item['quantity'];
            }

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'status' => 'pending'
            ]);

            // Create transaction details
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'subtotal' => $product->selling_price * $item['quantity']
                ]);
            }

            DB::commit();

            // Clear cart
            session()->forget('cart');

            return redirect()->route('user.orders.show', $transaction)
                           ->with('success', 'Order placed successfully! Waiting for admin approval.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('user.dashboard')->with('error', $e->getMessage());
        }
    }

    public function orders()
    {
        $transactions = Transaction::where('user_id', Auth::id())
                                 ->with('transactionDetails.product')
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(10);

        return view('user.orders', compact('transactions'));
    }

    public function showOrder(Transaction $transaction)
    {
        // Ensure user can only view their own orders
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->load('transactionDetails.product');
        return view('user.order_detail', compact('transaction'));
    }

    public function invoice(Transaction $transaction)
    {
        // Ensure user can only view their own approved orders
        if ($transaction->user_id !== Auth::id() || $transaction->status !== 'approved') {
            abort(403);
        }

        $transaction->load('transactionDetails.product');
        // Load user separately to avoid relationship issues
        $user = \App\Models\User::find($transaction->user_id);
        $transaction->user = $user;

        // Generate PDF
        $pdf = Pdf::loadView('user.invoice_pdf', compact('transaction', 'user'));

        $filename = 'invoice_' . str_pad($transaction->id, 6, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($filename);
    }
}
