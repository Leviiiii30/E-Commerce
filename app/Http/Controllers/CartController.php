<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected function preventAdminAccess()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('dashboard-admin')->with('error', 'Admin tidak dapat menggunakan fitur keranjang/checkout.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $cart = session()->get('cart', []);
        $items = Product::whereIn('id', array_keys($cart))->get()->map(function ($product) use ($cart) {
            $product->quantity = $cart[$product->id];
            $product->subtotal = $product->price * $product->quantity;
            return $product;
        });
        $total = $items->sum('subtotal');

        return view('content.cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cart = session()->get('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + $request->quantity;
        if ($cart[$product->id] > $product->stock) {
            $cart[$product->id] = $product->stock;
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id] = min($request->quantity, $product->stock);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Product $product)
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $cart = session()->get('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang kosong.');
        }

        $items = Product::whereIn('id', array_keys($cart))->get()->map(function ($product) use ($cart) {
            $product->quantity = $cart[$product->id];
            $product->subtotal = $product->price * $product->quantity;
            return $product;
        });
        $total = $items->sum('subtotal');

        return view('content.cart.checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        if ($redirect = $this->preventAdminAccess()) {
            return $redirect;
        }

        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|string|in:cod,bank_transfer,ewallet',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get();
        $subtotal = 0;
        foreach ($products as $product) {
            $quantity = min($cart[$product->id], $product->stock);
            $subtotal += $product->price * $quantity;
        }
        $tax = round($subtotal * 0.1, 2);
        $grandTotal = $subtotal + $tax;

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $grandTotal,
            'shipping_address' => $request->shipping_address,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        foreach ($products as $product) {
            $quantity = min($cart[$product->id], $product->stock);
            if ($quantity <= 0) {
                continue;
            }
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
            $product->decrement('stock', $quantity);
        }

        session()->forget('cart');

        return redirect()->route('orders.payment', $order)->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan ke instruksi pembayaran.');
    }
}
