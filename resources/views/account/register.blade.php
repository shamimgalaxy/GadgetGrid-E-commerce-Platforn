@extends('account.layout')

@section('title', 'Register')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="mb-3">Create your account</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('account.register.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Shamim Ahmed" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" inputmode="numeric" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Verify with a code sent by</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="channel" id="ch-email" value="email" @checked(old('channel', 'email') === 'email')>
                    <label class="form-check-label" for="ch-email">Email</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="channel" id="ch-sms" value="sms" @checked(old('channel') === 'sms')>
                    <label class="form-check-label" for="ch-sms">SMS</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register and send code</button>
        </form>

        <p class="text-center mt-3 mb-0">Already have an account? <a href="{{ route('account.login') }}">Sign in</a></p>
    </div>
</div>
@endsection