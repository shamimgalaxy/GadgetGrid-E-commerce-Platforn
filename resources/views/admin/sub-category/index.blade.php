@extends('admin.master')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add Sub Category</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('sub-category.new') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.sub-category.form', ['subCategory' => null])
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Create Sub Category</button>
            </div>
        </form>
    </div>
</div>
@endsection