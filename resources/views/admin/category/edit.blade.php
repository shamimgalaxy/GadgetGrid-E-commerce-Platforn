@extends('admin.master')

@section('title', 'Edit Category')

@section('body')
<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Category</h4>
                <hr>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('category.update', $category) }}" method="POST" enctype="multipart/form-data" class="form-horizontal p-t-20">
                    @csrf
                    @method('PUT')

                    <div class="form-group row">
                        <label for="name" class="col-sm-3 control-label">Category Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="description" class="col-sm-3 control-label">Category Description</label>
                        <div class="col-sm-9">
                            <textarea name="description" id="description" class="form-control" required>{{ old('description', $category->description) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="image" class="col-sm-3 control-label">Category Image</label>
                        <div class="col-sm-9">
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="100" class="mt-2">
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Publication Status</label>
                        <div class="col-sm-9">
                            <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $category->status) == 1)> Published</label>
                            <label><input type="radio" name="status" value="2" @checked(old('status', $category->status) == 2)> Unpublished</label>
                        </div>
                    </div>

                    <div class="form-group row m-b-0">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-success text-white">Update Category</button>
                            <a href="{{ route('category.manage') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection