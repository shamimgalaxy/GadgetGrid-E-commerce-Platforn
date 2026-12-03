@extends('admin.master')

@section('title', 'Manage Colors')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">Manage Colors</h4>
            <a href="{{ route('color.index') }}" class="btn btn-success text-white">Add Color</a>
        </div>
        <hr>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>SL</th><th>Color</th><th>Name</th><th>Code</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($colors as $color)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span style="display:inline-block;width:30px;height:30px;border:1px solid #ccc;background:{{ $color->code }}"></span></td>
                            <td>{{ $color->name }}</td>
                            <td>{{ $color->code }}</td>
                            <td>{{ $color->status == 1 ? 'Published' : 'Unpublished' }}</td>
                            <td>
                                <a href="{{ route('color.edit', $color) }}" class="btn btn-info btn-sm text-white"><i class="ti-pencil"></i></a>
                                <form action="{{ route('color.destroy', $color) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this color?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm text-white"><i class="ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No colors found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection