<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\SslCommerzService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private const SHIPPING_COST = 0; // change to add a delivery charge

    private const DISCOUNT_RATE = 0.05; // keep the same as CartController

    // Choices on our payment page => SSLCommerz multi_card_name values
   private const PAYMENT_METHODS = [
    'bkash'  => 'bkash',
    'mobile' => 'mobilebank',
    'card'   => 'visacard,mastercard,amexcard',
    'net'    => 'internetbank',
];

    public function index()
    {
        $summary = $this->summary();

        if ($summary['items']->isEmpty()) {
            return redirect()->route('show-cart')->with('success', 'Your cart is empty.');
        }

        $customer = Auth::guard('customer')->user();

        return view('website.checkout.index', $summary + compact('customer'));
    }

    public function store(Request $request, SslCommerzService $sslcommerz)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'email'          => ['nullable', 'email', 'max:255'],
            'address'      => ['required_if:payment_method,cod', 'nullable', 'string', 'max:500'],
            'city'         => ['required_if:payment_method,cod', 'nullable', 'string', 'max:100'],
            'post_code'      => ['nullable', 'string', 'max:20'],
            'note'           => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,online'],
            'method'         => ['required_if:payment_method,online', 'nullable', 'in:' . implode(',', array_keys(self::PAYMENT_METHODS))],
        ], [
            'phone.regex' => 'Enter a valid mobile number like 01XXXXXXXXX.',
        ]);

        // Save blank text if left empty for online payment
        $data['address'] = $data['address'] ?? '';
        $data['city']    = $data['city'] ?? '';

        // Prices are recalculated here, never taken from the browser.
        $summary = $this->summary();

        if ($summary['items']->isEmpty()) {
            return redirect()->route('show-cart')->with('success', 'Your cart is empty.');
        }

        if ($data['payment_method'] === 'online' && $summary['total'] < 10) {
            return back()->withInput()->withErrors(['payment_method' => 'Online payment needs a total of at least 10 BDT.']);
        }

        $order = DB::transaction(function () use ($data, $summary) {
            $order = Order::create($data + [
                'customer_id'    => Auth::guard('customer')->id(),
                'subtotal'       => $summary['subtotal'],
                'discount'       => $summary['discount'],
                'shipping_cost'  => $summary['shipping'],
                'total'          => $summary['total'],
                'payment_status' => 'unpaid',
                'status'         => 'pending',
                'transaction_id' => 'GG-' . Str::ulid(),
            ]);

            foreach ($summary['items'] as $item) {
                $order->items()->create([
                    'product_id'   => $item['product']->id,
                    'product_name' => $item['product']->name,
                    // unit price after the discount
                    'price'        => round(($item['subtotal'] - $item['discount']) / $item['quantity'], 2),
                    'quantity'     => $item['quantity'],
                ]);
            }

            return $order;
        });

        if ($order->payment_method === 'online') {
            // The cart is kept until the payment is confirmed.
            $url = $sslcommerz->createSession($order, self::PAYMENT_METHODS[$data['method']]);

            if (! $url) {
                // Keep the order so the customer can retry on the payment page.
                return redirect()->route('checkout.payment', $order)
                    ->withErrors(['method' => 'Could not start the online payment. Please try again.']);
            }

            return redirect()->away($url);
        }

        session()->forget('cart');

        return redirect()->route('checkout.complete')->with('order_id', $order->id);
    }

    public function payment(Order $order)
    {
        $this->ensurePayable($order);

        return view('website.checkout.payment', compact('order'));
    }

    public function pay(Request $request, Order $order, SslCommerzService $sslcommerz)
    {
        $this->ensurePayable($order);

        $data = $request->validate([
            'method' => ['required', 'in:' . implode(',', array_keys(self::PAYMENT_METHODS))],
        ]);

        $url = $sslcommerz->createSession($order, self::PAYMENT_METHODS[$data['method']]);

        if (! $url) {
            return back()->withInput()->withErrors(['method' => 'Could not start the online payment. Please try again.']);
        }

        return redirect()->away($url);
    }

    public function result(Order $order)
    {
        if ($order->payment_status === 'paid') {
            session()->forget('cart');
        }

        return view('website.checkout.result', compact('order'));
    }

    public function complete()
    {
        $order = Order::where('customer_id', Auth::guard('customer')->id())
            ->find(session('order_id'));

        if (! $order) {
            return redirect()->route('home.index');
        }

        return view('website.checkout.complete', compact('order'));
    }

    private function ensurePayable(Order $order): void
    {
        abort_unless(
            $order->customer_id == Auth::guard('customer')->id()
                && $order->payment_method === 'online'
                && $order->payment_status === 'unpaid',
            404
        );
    }

    private function summary(): array
    {
        $cart = session('cart', []);

        $items = Product::whereIn('id', array_keys($cart))->get()->map(function ($product) use ($cart) {
            $quantity = $cart[$product->id];
            $regular  = $product->regular_price ?: $product->selling_price;
            $subtotal = $regular * $quantity;

            return [
                'product'  => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'discount' => round($subtotal * self::DISCOUNT_RATE, 2),
            ];
        });

        $subtotal = $items->sum('subtotal');
        $discount = $items->sum('discount');
        $shipping = self::SHIPPING_COST;
        $total    = round($subtotal - $discount + $shipping, 2);

        return compact('items', 'subtotal', 'discount', 'shipping', 'total');
    }
}