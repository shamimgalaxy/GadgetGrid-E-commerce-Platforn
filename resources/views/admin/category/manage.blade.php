@extends('admin.master')

@section('title', 'Manage Categories')

@section('body')
<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Manage Categories</h4>
                    <a href="{{ route('category.index') }}" class="btn btn-success text-white">
                        <i class="ti-plus"></i> Add Category
                    </a>
                </div>
                <hr>

                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <div class="mb-3 col-md-4 ps-0">
                    <input type="text" id="categorySearch" class="form-control" placeholder="Search category...">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTable">
                            @forelse ($categories ?? [] as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($category->image)
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="60" height="50">
                                        @else
                                            <span class="text-muted">No image</span>
                                        @endif
                                    </td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($category->description, 60) }}</td>
                                    <td>
                                        <span class="badge {{ $category->status == 1 ? 'bg-success' : 'bg-warning' }}">
                                            {{ $category->status == 1 ? 'Published' : 'Unpublished' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if (Route::has('category.edit'))
                                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-info btn-sm text-white" title="Edit">
                                                <i class="ti-pencil"></i>
                                            </a>
                                        @endif

                                        @if (Route::has('category.destroy'))
                                            <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-white" title="Delete">
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#categorySearch').on('input', function () {
        const term = $(this).val().toLowerCase();

        $('#categoryTable tr').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(term));
        });
    });
</script>
@endpush