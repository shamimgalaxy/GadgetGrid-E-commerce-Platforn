@extends('admin.master')

@section('title', 'Edit Brand')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit Brand</h4>
        <hr>

        <form action="{{ route('brand.update', $brand) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.brand.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update Brand</button>
                <a href="{{ route('brand.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection