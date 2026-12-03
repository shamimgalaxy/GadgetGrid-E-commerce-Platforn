@extends('admin.master')

@section('title', 'Edit Color')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit Color</h4>
        <hr>

        <form action="{{ route('color.update', $color) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.color.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update Color</button>
                <a href="{{ route('color.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection