@extends('admin.master')

@section('title', 'Manage Customers')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Manage Customers</h4>
        <hr>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>SL</th><th>Name</th><th>Email</th><th>Phone</th><th>Addresses</th><th>Joined</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email ?? '—' }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->addresses_count }}</td>
                            <td>{{ $customer->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $customer->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $customer->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('customer.show', $customer) }}" class="btn btn-info btn-sm text-white"><i class="ti-eye"></i></a>
                                <form action="{{ route('customer.status', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Change this customer\'s status?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm text-white {{ $customer->status ? 'btn-danger' : 'btn-success' }}">
                                        {{ $customer->status ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection