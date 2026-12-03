@extends('admin.master')

@section('title', 'Add Color')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add Color</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('color.new') }}" method="POST">
            @csrf
            @include('admin.color.form', ['color' => null])
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Create Color</button>
            </div>
        </form>
    </div>
</div>
@endsection