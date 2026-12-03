@extends('admin.master')

@section('title', 'My Dashboard')

@section('body')
<section class="section" style="padding: 60px 0;">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;font-size:28px;">
                            {{ strtoupper(mb_substr($customer->name, 0, 1)) }}
                        </div>
                        <h5 class="mb-1">{{ $customer->name }}</h5>
                        <p class="text-muted mb-0">{{ $customer->phone }}</p>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('account.dashboard') }}" class="list-group-item list-group-item-action active">Dashboard</a>
                        <span class="list-group-item text-muted">My Orders <small>(coming soon)</small></span>
                        <span class="list-group-item text-muted">My Addresses <small>(coming soon)</small></span>
                        <a href="javascript:void(0)" onclick="document.getElementById('dashboard-logout-form').submit()" class="list-group-item list-group-item-action text-danger">Logout</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Welcome back, {{ $customer->name }}</h4>

                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width:180px">Name</th>
                                <td>{{ $customer->name }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>
                                    {{ $customer->phone }}
                                    @if ($customer->phone_verified_at)
                                        <span class="badge bg-success">Verified</span>
                                    @else
                                        <span class="badge bg-secondary">Not verified</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    {{ $customer->email ?? '—' }}
                                    @if ($customer->email)
                                        @if ($customer->email_verified_at)
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-secondary">Not verified</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Member since</th>
                                <td>{{ $customer->created_at->format('d M Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<form id="dashboard-logout-form" action="{{ route('account.logout') }}" method="POST" class="d-none">
    @csrf
</form>
@endsection