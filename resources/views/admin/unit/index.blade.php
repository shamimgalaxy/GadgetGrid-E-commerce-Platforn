@extends('admin.master')

@section('title', 'Add Unit')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add Unit</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('unit.new') }}" method="POST">
            @csrf
            @include('admin.unit.form', ['unit' => null])
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Create Unit</button>
            </div>
        </form>
    </div>
</div>
@endsection