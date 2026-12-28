@extends('website.home.master')

@section('title')
  Checkout
@endsection

@section('body')
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    .lux-co { --ink:#15211d; --muted:#65716c; --navy:#0b1628; --blue:#0a66f0; --line:#dde2df; --bg:#f3f5f4; font-family:'Manrope',sans-serif; color:var(--ink); background:var(--bg); }

    .breadcrumbs.lux-co { background:#fff; border-bottom:1px solid var(--line); box-shadow:none; padding:28px 0; }
    .lux-co .page-title { font-weight:700; font-size:2.1rem; color:var(--ink); }
    .lux-co .breadcrumb-nav li, .lux-co .breadcrumb-nav li a { color:var(--muted); }
    .lux-co .breadcrumb-nav li a:hover { color:var(--blue); }

    .checkout-wrapper.lux-co { padding:56px 0 88px; }
    .lux-co .alert { border:0; border-left:3px solid #9b2c2c; border-radius:4px; background:#fff; color:#9b2c2c; }

    .lux-co .checkout-steps-form-style-1 ul { padding:0; margin:0; }
    .lux-co .checkout-steps-form-style-1 li { list-style:none; background:#fff; border:1px solid var(--line); border-radius:6px; margin-bottom:24px; overflow:hidden; box-shadow:0 18px 40px -32px rgba(11,22,40,.45); }
    .lux-co .checkout-steps-form-style-1 li > .title { font-weight:700; font-size:1.35rem; color:var(--ink); background:transparent; border:0; border-bottom:1px solid var(--line); margin:0; padding:22px 32px; cursor:default; }
    .lux-co .checkout-steps-form-style-1 li > .title::before, .lux-co .checkout-steps-form-style-1 li > .title::after { content:none; }
    .lux-co .checkout-steps-form-content { border:0; padding:12px 32px 32px; }

    .lux-co .single-form { margin-top:20px; }
    .lux-co .single-form label { font-size:.85rem; font-weight:600; color:var(--muted); margin-bottom:8px; }
    .lux-co .form-input input { width:100%; height:52px; padding:0 16px; background:#fafbfa; border:1px solid var(--line); border-radius:4px; color:var(--ink); font-size:.95rem; transition:border-color .2s, box-shadow .2s, background .2s; }
    .lux-co .form-input input:focus { background:#fff; border-color:var(--blue); box-shadow:0 0 0 3px rgba(10,102,240,.18); outline:none; }

    .lux-co .form-check { display:flex; align-items:center; gap:14px; padding:0 18px; margin:14px 0 0 !important; border:1px solid var(--line); border-radius:4px; transition:border-color .2s, background .2s; }
    .lux-co .form-check-input { float:none; flex:none; width:18px; height:18px; margin:0; cursor:pointer; }
    .lux-co .form-check-input:checked { background-color:var(--navy); border-color:var(--navy); }
    .lux-co .form-check-input:focus-visible { outline:2px solid var(--blue); outline-offset:2px; box-shadow:none; }
    .lux-co .form-check-label { flex:1; padding:17px 0; font-weight:600; cursor:pointer; }
    .lux-co .form-check:has(:checked) { border-color:var(--blue); background:#f2f7ff; }

    #online-options { display:none; }
    .checkout-steps-form-content:has(#online:checked) #online-options { display:block; }
    .lux-co #online-options { border-left:1px solid var(--blue); padding-left:18px; }
    .lux-co #online-options .form-check-label { font-weight:500; padding:13px 0; }

    /* Order summary */
    .lux-co .checkout-sidebar { position:sticky; top:24px; }
    .lux-co .checkout-sidebar-price-table { position:relative; margin:0; padding:36px 30px; background:#fff; color:var(--ink); border:1px solid var(--line); border-radius:14px; box-shadow:0 24px 48px -32px rgba(11,22,40,.3); }
    .lux-co .checkout-sidebar-price-table > * { position:relative; }
    .lux-co .checkout-sidebar-price-table .title { font-weight:700; font-size:1.5rem; color:var(--blue); text-align:center; border:0; margin:0 0 14px; padding:0; }
    .lux-co .sub-total-price { border:0; border-top:1px solid var(--line); margin:0; padding:16px 0; }
    .lux-co .total-price, .lux-co .payable-price { display:flex; justify-content:space-between; align-items:baseline; gap:16px; margin:6px 0; }
    .lux-co .checkout-sidebar-price-table .value { color:var(--muted); font-size:.9rem; margin:0; }
    .lux-co .checkout-sidebar-price-table .price { color:var(--ink); font-weight:600; font-variant-numeric:tabular-nums; white-space:nowrap; margin:0; }
    .lux-co .total-price.discount .price { color:var(--blue); }
    .lux-co .total-payable { border:0; border-top:1px dashed var(--line); margin:0; padding:20px 0 4px; }
    .lux-co .total-payable .value { color:var(--ink); font-size:1rem; }
    .lux-co .checkout-sidebar-price-table .total-payable .price { font-weight:700; font-size:1.8rem; color:var(--blue); }
    .lux-co .price-table-btn { margin-top:22px; }
    .lux-co .price-table-btn .btn { width:100%; padding:17px; background:var(--blue); color:#fff; border:0; border-radius:4px; font-weight:700; font-size:1rem; transition:background .2s; }
    .lux-co .price-table-btn .btn::before, .lux-co .price-table-btn .btn::after { content:none; }
    .lux-co .price-table-btn .btn:hover { background:var(--navy); color:#fff; }
    .lux-co .price-table-btn .btn:focus-visible { outline:2px solid var(--blue); outline-offset:3px; }

    @media (max-width:991px) { .lux-co .checkout-sidebar { position:static; } }
    @media (max-width:575px) {
      .checkout-wrapper.lux-co { padding:32px 0 56px; }
      .lux-co .checkout-steps-form-style-1 li > .title { padding:18px 20px; }
      .lux-co .checkout-steps-form-content { padding:8px 20px 24px; }
    }
    @media (prefers-reduced-motion:reduce) { .lux-co * { transition:none !important; } }
  </style>

  <div class="breadcrumbs lux-co">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 col-12">
          <div class="breadcrumbs-content">
            <h1 class="page-title">Checkout</h1>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
          <ul class="breadcrumb-nav">
            <li><a href="{{ route('home.index') }}"><i class="lni lni-home"></i> Home</a></li>
            <li><a href="{{ route('show-cart') }}">Cart</a></li>
            <li>Checkout</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <section class="checkout-wrapper section lux-co">
    <div class="container">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="checkout-steps-form-style-1">
              <ul>
                <li>
                  <h6 class="title">Delivery Details</h6>
                  <section class="checkout-steps-form-content">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="single-form form-default">
                          <label>Full Name</label>
                          <div class="form-input form">
                            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="single-form form-default">
                          <label>Phone Number</label>
                          <div class="form-input form">
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="single-form form-default">
                          <label>Email Address</label>
                          <div class="form-input form">
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="single-form form-default">
                          <label>Delivery Address <span class="addr-optional" hidden>(optional)</span></label>
                          <div class="form-input form">
                            <input type="text" name="address" value="{{ old('address') }}">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="single-form form-default">
                          <label>City <span class="addr-optional" hidden>(optional)</span></label>
                          <div class="form-input form">
                            <input type="text" name="city" value="{{ old('city') }}">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="single-form form-default">
                          <label>Post Code</label>
                          <div class="form-input form">
                            <input type="text" name="post_code" value="{{ old('post_code') }}">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="single-form form-default">
                          <label>Order Note (optional)</label>
                          <div class="form-input form">
                            <input type="text" name="note" value="{{ old('note') }}">
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
                </li>
                <li>
                  <h6 class="title">Payment Method</h6>
                  <section class="checkout-steps-form-content">
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod"
                        @checked(old('payment_method', 'cod') === 'cod')>
                      <label class="form-check-label" for="cod">Cash on Delivery</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="payment_method" id="online" value="online"
                        @checked(old('payment_method') === 'online')>
                      <label class="form-check-label" for="online">Online Payment (bKash, Nagad, Card)</label>
                    </div>

                    <div id="online-options" class="ms-4 mt-2">
                      @foreach (['bkash' => 'bKash', 'mobile' => 'Nagad and other mobile banking', 'card' => 'Visa, Mastercard, Amex', 'net' => 'Net Banking'] as $value => $label)
                        <div class="form-check mb-1">
                          <input class="form-check-input" type="radio" name="method" id="method-{{ $value }}"
                            value="{{ $value }}" @checked(old('method', 'bkash') === $value)>
                          <label class="form-check-label" for="method-{{ $value }}">{{ $label }}</label>
                        </div>
                      @endforeach
                    </div>
                  </section>
                </li>
              </ul>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="checkout-sidebar">
              <div class="checkout-sidebar-price-table">
                <h5 class="title">Order Summary</h5>
                <div class="sub-total-price">
                  @foreach ($items as $item)
                    <div class="total-price">
                      <p class="value">{{ $item['product']->name }} &times; {{ $item['quantity'] }}</p>
                      <p class="price">${{ number_format($item['subtotal'], 2) }}</p>
                    </div>
                  @endforeach
                </div>
                <div class="sub-total-price">
                  <div class="total-price">
                    <p class="value">Subtotal:</p>
                    <p class="price">${{ number_format($subtotal, 2) }}</p>
                  </div>
                  <div class="total-price shipping">
                    <p class="value">Shipping:</p>
                    <p class="price">{{ $shipping > 0 ? '$' . number_format($shipping, 2) : 'Free' }}</p>
                  </div>
                  <div class="total-price discount">
                    <p class="value">You Save:</p>
                    <p class="price">${{ number_format($discount, 2) }}</p>
                  </div>
                </div>
                <div class="total-payable">
                  <div class="payable-price">
                    <p class="value">Total Payable:</p>
                    <p class="price">${{ number_format($total, 2) }}</p>
                  </div>
                </div>
                <div class="price-table-btn button">
                  <button type="submit" class="btn btn-alt">Place Order</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

      <script>
        (function () {
          const radios = document.querySelectorAll('input[name="payment_method"]');
          function toggleAddress() {
            const online = document.getElementById('online').checked;
            document.querySelectorAll('input[name="address"], input[name="city"]')
              .forEach(el => el.required = !online);
            document.querySelectorAll('.addr-optional')
              .forEach(el => el.hidden = !online);
          }
          radios.forEach(r => r.addEventListener('change', toggleAddress));
          toggleAddress();
        })();
      </script>
    </div>
  </section>
@endsection