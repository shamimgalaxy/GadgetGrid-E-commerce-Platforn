@extends('admin.master')

@section('title', 'Manage Sizes')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">Manage Sizes</h4>
            <a href="{{ route('size.index') }}" class="btn btn-success text-white">Add Size</a>
        </div>
        <hr>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>SL</th><th>Name</th><th>Code</th><th>Description</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sizes as $size)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $size->name }}</td>
                            <td>{{ $size->code }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($size->description, 60) }}</td>
                            <td>{{ $size->status == 1 ? 'Published' : 'Unpublished' }}</td>
                            <td>
                                <a href="{{ route('size.edit', $size) }}" class="btn btn-info btn-sm text-white"><i class="ti-pencil"></i></a>
                                <form action="{{ route('size.destroy', $size) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this size?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm text-white"><i class="ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No sizes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection