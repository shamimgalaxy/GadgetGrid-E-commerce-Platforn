@extends('admin.master')

@section('title', 'Add Product')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add Product</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('product.new') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.product.form', ['product' => null])
            <button type="submit" class="btn btn-success text-white">Create Product</button>
        </form>
    </div>
</div>
@endsection