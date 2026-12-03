@extends('account.layout')

@section('title', 'Verify code')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="mb-1">Enter the code</h5>
        <p class="text-muted">Enter the 6-digit code we sent to your {{ $channel === 'email' ? 'email' : 'phone' }}.</p>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('account.otp.verify') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input type="text" name="otp" class="form-control form-control-lg text-center" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" required autofocus>
            </div>

            <button type="submit" class="btn btn-primary w-100">Verify and continue</button>
        </form>

        <div class="d-flex justify-content-between mt-3">
            <form action="{{ route('account.otp.resend') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link p-0">Resend code</button>
            </form>
            <a href="{{ route('account.login') }}">Back</a>
        </div>
    </div>
</div>
@endsection