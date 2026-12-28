@extends('website.home.master')

@section('title')
  Order Complete
@endsection

@section('body')
  <div class="section">
    <div class="container text-center">
      <h2>Thank you, {{ $order->name }}!</h2>
      <p class="mt-3">Your order #{{ $order->id }} has been placed.</p>
      <p>Please pay ${{ number_format($order->total, 2) }} in cash on delivery.</p>
      <div class="button mt-4">
        <a href="{{ route('home.index') }}" class="btn">Continue Shopping</a>
      </div>
    </div>
  </div>
@endsection