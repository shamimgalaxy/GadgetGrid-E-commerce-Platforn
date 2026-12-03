@extends('account.layout')

@section('title', 'My Account')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="mb-3">Welcome, {{ $customer->name }}</h5>

        <table class="table table-borderless mb-3">
            <tr><th style="width:120px">Phone</th><td>{{ $customer->phone }}</td></tr>
            <tr><th>Email</th><td>{{ $customer->email ?? '—' }}</td></tr>
        </table>

        <form action="{{ route('account.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Sign out</button>
        </form>
    </div>
</div>
@endsection