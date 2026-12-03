@extends('admin.master')

@section('title', 'Add User')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Add User</h4>
        <hr>
        <h4 class="text-center text-success">{{ session('message') }}</h4>

        <form action="{{ route('user.new') }}" method="POST">
            @csrf
            @include('admin.user.form', ['user' => null])
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Create User</button>
            </div>
        </form>
    </div>
</div>
@endsection