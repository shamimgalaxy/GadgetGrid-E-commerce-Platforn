@extends('admin.master')

@section('title', 'Customer Details')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">Customer Details</h4>
            <a href="{{ route('customer.manage') }}" class="btn btn-secondary">Back</a>
        </div>
        <hr>

        <table class="table table-bordered">
            <tr><th style="width:200px">Name</th><td>{{ $customer->name }}</td></tr>
            <tr><th>Email</th><td>{{ $customer->email ?? '—' }}</td></tr>
            <tr><th>Phone</th><td>{{ $customer->phone }}</td></tr>
            <tr>
                <th>Phone Verified</th>
                <td>{{ $customer->phone_verified_at ? $customer->phone_verified_at->format('d M Y, h:i A') : 'Not verified' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge {{ $customer->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $customer->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
            <tr><th>Joined</th><td>{{ $customer->created_at->format('d M Y, h:i A') }}</td></tr>
        </table>

        <h5 class="mt-4">Addresses</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr><th>Full Name</th><th>Phone</th><th>Address</th><th>City</th><th>Default</th></tr>
                </thead>
                <tbody>
                    @forelse ($customer->addresses as $address)
                        <tr>
                            <td>{{ $address->full_name }}</td>
                            <td>{{ $address->phone }}</td>
                            <td>{{ $address->address_line }}</td>
                            <td>{{ $address->city }}</td>
                            <td>
                                @if ($address->is_default)
                                    <span class="badge bg-success">Default</span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No addresses saved.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection