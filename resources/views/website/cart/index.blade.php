@extends('website.home.master')

@section('title')
  Cart
@endsection

@section('body')
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    .lux-co { --ink:#15211d; --muted:#65716c; --navy:#0b1628; --blue:#0a66f0; --line:#dde2df; --bg:#f3f5f4; font-family:'Manrope',sans-serif; color:var(--ink); background:var(--bg); }

    .breadcrumbs.lux-co { background:#fff; border-bottom:1px solid var(--line); box-shadow:none; padding:28px 0; }
    .lux-co .page-title { font-weight:700; font-size:2.1rem; color:var(--ink); }
    .lux-co .breadcrumb-nav li, .lux-co .breadcrumb-nav li a { color:var(--muted); }
    .lux-co .breadcrumb-nav li a:hover { color:var(--blue); }

    .shopping-cart.lux-co { padding:56px 0 88px; }
    .lux-co .alert { border:0; border-left:3px solid var(--navy); border-radius:4px; background:#fff; color:var(--navy); }

    .lux-co .cart-list-head { background:#fff; border:1px solid var(--line); border-radius:6px; overflow:hidden; box-shadow:0 18px 40px -32px rgba(11,22,40,.45); }
    .lux-co .cart-list-title { background:transparent; border-bottom:1px solid var(--blue); padding:18px 24px; }
    .lux-co .cart-list-title p { font-size:.85rem; font-weight:600; color:var(--muted); margin:0; }
    .lux-co .cart-single-list { border:0; border-bottom:1px solid var(--line); padding:22px 24px; }
    .lux-co .cart-single-list:last-child { border-bottom:0; }
    .lux-co .cart-single-list img { width:100%; max-width:84px; aspect-ratio:1; object-fit:contain; background:#fafbfa; border:1px solid var(--line); border-radius:4px; padding:6px; }
    .lux-co .cart-single-list p { color:var(--ink); font-weight:600; font-variant-numeric:tabular-nums; margin:0; }
    .lux-co .product-name { font-weight:700; font-size:1.15rem; margin:0 0 6px; color:var(--ink); }
    .lux-co .cart-single-list .product-des span { display:block; font-size:.82rem; font-weight:400; color:var(--muted); }
    .lux-co .product-des em { font-style:normal; color:var(--muted); }

    .lux-co .count-input select { max-width:90px; height:44px; background-color:#fafbfa; border:1px solid var(--line); border-radius:4px; color:var(--ink); cursor:pointer; }
    .lux-co .count-input select:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(10,102,240,.18); }
    .lux-co .remove-item { width:38px; height:38px; border-radius:50%; border:1px solid var(--line) !important; color:var(--muted); transition:color .2s, border-color .2s; }
    .lux-co .remove-item:hover { color:#9b2c2c; border-color:#9b2c2c !important; }
    .lux-co .remove-item:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }

    /* Totals */
    .lux-co .total-amount { background:transparent; border:0; padding:0; margin-top:28px; }
    .lux-co .total-amount .right { position:relative; background:#fff; border:1px solid var(--line); border-radius:14px; padding:34px 30px; box-shadow:0 24px 48px -32px rgba(11,22,40,.3); }
    .lux-co .total-amount .right > * { position:relative; }
    .lux-co .total-amount .right ul { margin:0; padding:0; }
    .lux-co .total-amount .right li { display:flex; justify-content:space-between; align-items:baseline; gap:16px; color:var(--muted); border:0; margin:0; padding:8px 0; }
    .lux-co .total-amount .right li span { float:none; color:var(--ink); font-weight:600; font-variant-numeric:tabular-nums; }
    .lux-co .total-amount .right li.last { color:var(--ink); border-top:1px dashed var(--line); margin-top:12px; padding-top:20px; }
    .lux-co .total-amount .right li.last span { font-weight:700; font-size:1.8rem; color:var(--blue); }
    .lux-co .total-amount .button { margin-top:22px; }
    .lux-co .total-amount .button .btn { display:block; width:100%; margin:0 0 10px; padding:16px; border-radius:4px; font-weight:700; text-align:center; background:var(--blue); color:#fff; border:1px solid var(--blue); transition:background .2s; }
    .lux-co .total-amount .button .btn::before, .lux-co .total-amount .button .btn::after { content:none; }
    .lux-co .total-amount .button .btn:hover { background:var(--navy); color:#fff; }
    .lux-co .total-amount .button .btn-alt { background:transparent; color:var(--ink); border-color:var(--line); margin-bottom:0; }
    .lux-co .total-amount .button .btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }

    @media (max-width:767px) {
      .shopping-cart.lux-co { padding:32px 0 56px; }
      .lux-co .cart-single-list { text-align:center; }
      .lux-co .cart-single-list .row > div { margin:6px 0; }
      .lux-co .count-input select { margin:0 auto; }
    }
    @media (prefers-reduced-motion:reduce) { .lux-co * { transition:none !important; } }
  </style>

  <div class="breadcrumbs lux-co">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 col-12">
          <div class="breadcrumbs-content">
            <h1 class="page-title">Cart</h1>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
          <ul class="breadcrumb-nav">
            <li><a href="{{ route('home.index') }}"><i class="lni lni-home"></i> Home</a></li>
            <li><a href="{{ route('product-category') }}">Shop</a></li>
            <li>Cart</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="shopping-cart section lux-co">
    <div class="container">
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="cart-list-head">
        <div class="cart-list-title">
          <div class="row">
            <div class="col-lg-1 col-md-1 col-12"></div>
            <div class="col-lg-4 col-md-3 col-12"><p>Product Name</p></div>
            <div class="col-lg-2 col-md-2 col-12"><p>Quantity</p></div>
            <div class="col-lg-2 col-md-2 col-12"><p>Subtotal</p></div>
            <div class="col-lg-2 col-md-2 col-12"><p>Discount</p></div>
            <div class="col-lg-1 col-md-2 col-12"><p>Remove</p></div>
          </div>
        </div>

        @forelse ($items as $item)
          <div class="cart-single-list">
            <div class="row align-items-center">
              <div class="col-lg-1 col-md-1 col-12">
                <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}">
              </div>
              <div class="col-lg-4 col-md-3 col-12">
                <h5 class="product-name">{{ $item['product']->name }}</h5>
                <p class="product-des">
                  @if ($item['product']->category)
                    <span><em>Category:</em> {{ $item['product']->category->name }}</span>
                  @endif
                  @if ($item['product']->brand)
                    <span><em>Brand:</em> {{ $item['product']->brand->name }}</span>
                  @endif
                </p>
              </div>
              <div class="col-lg-2 col-md-2 col-12">
                <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="count-input">
                  @csrf
                  @method('PATCH')
                  <select name="quantity" class="form-control" onchange="this.form.submit()">
                    @for ($i = 1; $i <= 5; $i++)
                      <option value="{{ $i }}" @selected($item['quantity'] == $i)>{{ $i }}</option>
                    @endfor
                  </select>
                </form>
              </div>
              <div class="col-lg-2 col-md-2 col-12">
                <p>৳{{ number_format($item['subtotal'], 2) }}</p>
              </div>
              <div class="col-lg-2 col-md-2 col-12">
                <p>৳{{ $item['discount'] > 0 ? number_format($item['discount'], 2) : '—' }}</p>
              </div>
              <div class="col-lg-1 col-md-2 col-12">
                <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="remove-item border-0 bg-transparent" aria-label="Remove">
                    <i class="lni lni-close"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @empty
          <div class="cart-single-list text-center">
            <p>Your cart is empty.</p>
          </div>
        @endforelse
      </div>

      @if ($items->isNotEmpty())
        <div class="row">
          <div class="col-12">
            <div class="total-amount">
              <div class="row">
                <div class="col-lg-8 col-md-6 col-12"></div>
                <div class="col-lg-4 col-md-6 col-12">
                  <div class="right">
                    <ul>
                      <li>Cart Subtotal<span>৳{{ number_format($subtotal, 2) }}</span></li>
                      <li>Shipping<span>Free</span></li>
                      <li>You Save<span>৳{{ number_format($discount, 2) }}</span></li>
                      <li class="last">You Pay<span>৳{{ number_format($total, 2) }}</span></li>
                    </ul>
                    <div class="button">
                      <a href="{{ route('checkout') }}" class="btn">Checkout</a>
                      <a href="{{ route('product-category') }}" class="btn btn-alt">Continue shopping</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection