@extends('admin.master')

@section('title', 'Manage Brands')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">Manage Brands</h4>
            <a href="{{ route('brand.index') }}" class="btn btn-success text-white">Add Brand</a>
        </div>
        <hr>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>SL</th><th>Logo</th><th>Name</th><th>Description</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($brand->image)
                                    <img src="{{ asset('storage/' . $brand->image) }}" width="60" alt="{{ $brand->name }}">
                                @else
                                    No logo
                                @endif
                            </td>
                            <td>{{ $brand->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($brand->description, 60) }}</td>
                            <td>{{ $brand->status == 1 ? 'Published' : 'Unpublished' }}</td>
                            <td>
                                <a href="{{ route('brand.edit', $brand) }}" class="btn btn-info btn-sm text-white"><i class="ti-pencil"></i></a>
                                <form action="{{ route('brand.destroy', $brand) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this brand?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm text-white"><i class="ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No brands found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection