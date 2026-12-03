@extends('admin.master')

@section('title', 'Edit User')

@section('body')
<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Edit User</h4>
        <hr>

        <form action="{{ route('user.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.user.form')
            <div class="offset-sm-3 col-sm-9">
                <button type="submit" class="btn btn-success text-white">Update User</button>
                <a href="{{ route('user.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection