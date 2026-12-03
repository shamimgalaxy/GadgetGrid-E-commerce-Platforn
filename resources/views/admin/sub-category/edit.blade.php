@extends('admin.master')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit Sub Category</h4>
        <hr>

        <form action="{{ route('sub-category.update', $subCategory) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.sub-category.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update Sub Category</button>
                <a href="{{ route('sub-category.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection