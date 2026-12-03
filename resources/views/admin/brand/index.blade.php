@extends('admin.master')

@section('title', 'Add Brand')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add Brand</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('brand.new') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.brand.form', ['brand' => null])
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Create Brand</button>
            </div>
        </form>
    </div>
</div>
@endsection