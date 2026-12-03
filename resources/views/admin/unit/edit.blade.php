@extends('admin.master')

@section('title', 'Edit Unit')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit Unit</h4>
        <hr>

        <form action="{{ route('unit.update', $unit) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.unit.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update Unit</button>
                <a href="{{ route('unit.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection