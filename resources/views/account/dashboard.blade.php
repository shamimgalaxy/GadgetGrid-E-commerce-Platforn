@extends('website.home.master')

@section('title', 'My Dashboard')

@section('body')
@php
    $initial = mb_strtoupper(mb_substr($customer->name, 0, 1));
    $contacts = [
        ['Phone', 'lni-phone', $customer->phone, $customer->phone_verified_at],
        ['Email', 'lni-envelope', $customer->email, $customer->email_verified_at],
    ];
@endphp

<style>
    .acc { --brand:#0167f3; --ink:#0f172a; --muted:#64748b; --line:#e8edf5; background:#f5f7fb; padding:48px 0 72px; }
    .acc-card { background:#fff; border:1px solid var(--line); border-radius:20px; box-shadow:0 10px 30px rgba(15,23,42,.05); }
    .acc-side { padding:14px; }
    .acc-link { display:flex; align-items:center; gap:12px; width:100%; padding:13px 16px; border:0; border-radius:12px; background:none; color:var(--ink); font-weight:600; text-align:left; transition:.2s; }
    a.acc-link:hover { background:#eef5ff; color:var(--brand); }
    a.acc-link.active { background:var(--brand); color:#fff; box-shadow:0 8px 18px rgba(1,103,243,.28); }
    .acc-link.soon { color:#94a3b8; }
    .acc-link small { margin-left:auto; padding:2px 8px; border-radius:99px; background:#f1f5f9; font-size:11px; }
    .acc-link.out { color:#dc2626; }
    .acc-link.out:hover { background:#fef2f2; }
    .acc-hero { display:flex; flex-wrap:wrap; align-items:center; gap:20px; padding:32px; border-radius:20px; color:#fff; background:linear-gradient(125deg,#081828 0%,#0b3d91 55%,#0167f3 100%); }
    .acc-avatar { display:grid; place-items:center; flex:0 0 76px; height:76px; border-radius:22px; background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.3); font-size:30px; font-weight:700; }
    .acc-hero h2 { color:#fff; font-size:26px; margin-bottom:4px; overflow-wrap:anywhere; }
    .acc-hero p { color:rgba(255,255,255,.75); margin:0; }
    .acc-btn { margin-left:auto; padding:12px 22px; border-radius:12px; background:#fff; color:#0b3d91; font-weight:700; transition:.2s; }
    .acc-btn:hover { transform:translateY(-2px); color:var(--brand); }
    .acc-tile { display:flex; gap:16px; height:100%; padding:22px; }
    .acc-icon { display:grid; place-items:center; flex:0 0 48px; height:48px; border-radius:14px; background:#eef5ff; color:var(--brand); font-size:20px; }
    .acc-tile span { display:block; color:var(--muted); font-size:13px; }
    .acc-tile strong { display:block; color:var(--ink); overflow-wrap:anywhere; }
    .acc-tag { display:inline-block; margin-top:8px; padding:3px 10px; border-radius:99px; font-size:12px; font-style:normal; font-weight:700; }
    .acc-tag.ok { background:#dcfce7; color:#15803d; }
    .acc-tag.no { background:#fef3c7; color:#b45309; }
</style>

<section class="acc">
    <div class="container">
        <div class="row g-4">

            <aside class="col-lg-3 col-12">
                <nav class="acc-card acc-side" aria-label="Account">
                    <a href="{{ route('account.dashboard') }}" class="acc-link active"><i class="lni lni-grid-alt"></i> Dashboard</a>
                    <a href="{{ route('show-cart') }}" class="acc-link"><i class="lni lni-cart"></i> My Cart</a>
                    <span class="acc-link soon"><i class="lni lni-package"></i> My Orders <small>Soon</small></span>
                    <span class="acc-link soon"><i class="lni lni-map-marker"></i> Addresses <small>Soon</small></span>
                    <form action="{{ route('account.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="acc-link out"><i class="lni lni-exit"></i> Logout</button>
                    </form>
                </nav>
            </aside>

            <div class="col-lg-9 col-12">
                <div class="acc-hero mb-4">
                    <div class="acc-avatar">{{ $initial }}</div>
                    <div>
                        <h2>Welcome back, {{ $customer->name }}</h2>
                        <p>Member since {{ $customer->created_at->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('home.index') }}" class="acc-btn">Continue Shopping</a>
                </div>

                <div class="row g-4">
                    @foreach ($contacts as [$label, $icon, $value, $verified])
                        <div class="col-md-6 col-12">
                            <div class="acc-card acc-tile">
                                <div class="acc-icon"><i class="lni {{ $icon }}"></i></div>
                                <div>
                                    <span>{{ $label }}</span>
                                    <strong>{{ $value ?: 'Not added' }}</strong>
                                    @if ($value)
                                        <em class="acc-tag {{ $verified ? 'ok' : 'no' }}">{{ $verified ? 'Verified' : 'Not verified' }}</em>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
@endsection