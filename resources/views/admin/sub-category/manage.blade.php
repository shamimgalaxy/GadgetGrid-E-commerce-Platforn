@extends('admin.master')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">Manage Sub Categories</h4>
            <a href="{{ route('sub-category.index') }}" class="btn btn-success text-white">Add Sub Category</a>
        </div>
        <hr>

        @if (session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>SL</th><th>Image</th><th>Category</th><th>Name</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subCategories as $subCategory)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($subCategory->image)
                                    <img src="{{ asset('storage/' . $subCategory->image) }}" width="60" alt="{{ $subCategory->name }}">
                                @else
                                    No image
                                @endif
                            </td>
                            <td>{{ $subCategory->category->name }}</td>
                            <td>{{ $subCategory->name }}</td>
                            <td>{{ $subCategory->status == 1 ? 'Published' : 'Unpublished' }}</td>
                            <td>
                                <a href="{{ route('sub-category.edit', $subCategory) }}" class="btn btn-info btn-sm text-white"><i class="ti-pencil"></i></a>
                                <form action="{{ route('sub-category.destroy', $subCategory) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this sub category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm text-white"><i class="ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No sub categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection