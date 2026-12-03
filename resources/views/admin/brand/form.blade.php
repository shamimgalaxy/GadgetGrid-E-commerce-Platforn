@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-group row">
    <label class="col-sm-3 control-label">Brand Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" class="form-control" value="{{ old('name', $brand->name ?? '') }}" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" class="form-control">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Brand Logo</label>
    <div class="col-sm-9">
        <input type="file" name="image" class="form-control" accept="image/*">
        @if (!empty($brand?->image))
            <img src="{{ asset('storage/' . $brand->image) }}" width="100" class="mt-2" alt="{{ $brand->name }}">
        @endif
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Publication Status</label>
    <div class="col-sm-9">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $brand->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $brand->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>