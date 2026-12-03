@extends('account.layout')

@section('title', 'Sign in')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="mb-3">Sign in</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('account.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Phone or email</label>
                <input type="text" name="identifier" class="form-control" value="{{ old('identifier') }}" placeholder="01XXXXXXXXX or you@example.com" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Send my code by</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="channel" id="ch-email" value="email" @checked(old('channel', 'email') === 'email')>
                    <label class="form-check-label" for="ch-email">Email</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="channel" id="ch-sms" value="sms" @checked(old('channel') === 'sms')>
                    <label class="form-check-label" for="ch-sms">SMS</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Send code</button>
        </form>

        <p class="text-center mt-3 mb-0">New here? <a href="{{ route('account.register') }}">Create an account</a></p>
    </div>
</div>
@endsection