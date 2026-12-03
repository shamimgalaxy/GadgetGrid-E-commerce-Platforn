<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $items = Product::where('status', 1)
            ->whereIn('id', array_keys($cart))
            ->get()
            ->map(function ($product) use ($cart) {
                $product->quantity = min($cart[$product->id], $product->stock);
                $product->subtotal = $product->quantity * $product->selling_price;

                return $product;
            });

        $total = $items->sum('subtotal');

        // Keep your existing cart view name here
        return view('website.cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->status == 1, 404);

        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $cart = session('cart', []);
        $quantity = ($cart[$product->id] ?? 0) + ($data['quantity'] ?? 1);

        if ($quantity > $product->stock) {
            return back()->with('error', 'Not enough stock for ' . $product->name . '.');
        }

        $cart[$product->id] = $quantity;
        session(['cart' => $cart]);

        return redirect()->route('show-cart')->with('message', 'Product added to cart.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:' . $product->stock]]);
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id] = (int) $data['quantity'];
            session(['cart' => $cart]);
        }

        return back()->with('message', 'Cart updated.');
    }

    public function remove(Product $product)
    {
        session()->forget('cart.' . $product->id);

        return back()->with('message', 'Product removed.');
    }
}