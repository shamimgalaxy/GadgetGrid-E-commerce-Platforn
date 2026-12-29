<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private const DISCOUNT_RATE = 0.05; // 5% off the regular price

    public function index()
    {
        $cart = session('cart', []); // [product_id => quantity]
        $products = Product::whereIn('id', array_keys($cart))->get();

        $items = $products->map(function ($product) use ($cart) {
            $quantity = $cart[$product->id];
            $regular = $product->regular_price ?: $product->selling_price;
            $subtotal = $regular * $quantity;
            $discount = round($subtotal * self::DISCOUNT_RATE, 2);

            return compact('product', 'quantity', 'subtotal', 'discount');
        });

        $subtotal = $items->sum('subtotal');
        $discount = $items->sum('discount');
        $total = $subtotal - $discount;

        return view('website.cart.index', compact('items', 'subtotal', 'discount', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'nullable|integer|min:1|max:5']);

        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + (int) ($data['quantity'] ?? 1), 5);
        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->noContent(); // the script updates the header
        }

        return redirect()->route('show-cart')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:5']);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id] = (int) $data['quantity'];
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Product removed.');
    }
}