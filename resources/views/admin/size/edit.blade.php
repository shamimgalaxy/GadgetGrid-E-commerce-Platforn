@extends('admin.master')

@section('title', 'Edit Size')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit Size</h4>
        <hr>

        <form action="{{ route('size.update', $size) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.size.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update Size</button>
                <a href="{{ route('size.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection