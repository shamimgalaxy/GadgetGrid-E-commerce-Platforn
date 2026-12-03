@extends('admin.master')
@section('body')

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Category Form</h4>
                <hr/>

                <h4 class="text-center text-success">{{ session('message') }}</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('category.new') }}" method="POST" enctype="multipart/form-data" class="form-horizontal p-t-20">
                    @csrf

                    <div class="form-group row">
                        <label for="name" class="col-sm-3 control-label">Category Name</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti-user"></i></span>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Category Name" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="description" class="col-sm-3 control-label">Category Description</label>
                        <div class="col-sm-9">
                            <textarea name="description" id="description" class="form-control" placeholder="Category Description" required>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="image" class="col-sm-3 control-label">Category Image</label>
                        <div class="col-sm-9">
                            <input type="file" name="image" id="image" class="dropify" accept="image/*">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Publication Status</label>
                        <div class="col-sm-9">
                            <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', '1') == '1')> Published</label>
                            <label><input type="radio" name="status" value="2" @checked(old('status') == '2')> Unpublished</label>
                        </div>
                    </div>

                    <div class="form-group row m-b-0">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-success waves-effect waves-light text-white">Create New Category</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection