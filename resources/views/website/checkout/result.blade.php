@extends('website.home.master')

@section('title')
  Payment Result
@endsection

@section('body')
  <section class="section">
    <div class="container text-center">
      @if ($order->payment_status === 'paid')
        <h3>Payment successful</h3>
      @elseif ($order->payment_status === 'failed')
        <h3>Payment failed</h3>
      @elseif ($order->payment_status === 'cancelled')
        <h3>Payment cancelled</h3>
      @else
        <h3>Payment not confirmed yet</h3>
      @endif

      <p class="mt-3">Order #{{ $order->id }} &middot; {{ number_format($order->total, 2) }} BDT</p>
      <p>Transaction ID: {{ $order->transaction_id }}</p>

      <a href="{{ route('home.index') }}" class="btn btn-primary mt-3">Back to Home</a>
    </div>
  </section>
@endsection