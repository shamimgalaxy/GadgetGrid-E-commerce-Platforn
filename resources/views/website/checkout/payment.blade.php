@extends('website.home.master')

@section('title')
  Payment Method
@endsection

@section('body')
  <section class="checkout-wrapper section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6">
          @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
          @endif

          <div class="checkout-sidebar">
            <div class="checkout-sidebar-price-table">
              <h5 class="title">Choose Payment Method</h5>
              <p>Total Payable: <strong>{{ number_format($order->total, 2) }} BDT</strong></p>

              <form action="{{ route('checkout.pay', $order) }}" method="POST">
                @csrf
                @foreach (['bkash' => 'bKash', 'mobile' => 'Nagad and other mobile banking', 'card' => 'Visa, Mastercard, Amex'] as $value => $label)
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="method" id="method-{{ $value }}" value="{{ $value }}" @checked(old('method', 'bkash') === $value)>
                    <label class="form-check-label" for="method-{{ $value }}">{{ $label }}</label>
                  </div>
                @endforeach

                <div class="price-table-btn button">
                  <button type="submit" class="btn btn-alt">Pay Now</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection