@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-group row">
    <label class="col-sm-3 control-label">Category</label>
    <div class="col-sm-9">
        <select name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $subCategory->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Sub Category Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" class="form-control" value="{{ old('name', $subCategory->name ?? '') }}" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" class="form-control" required>{{ old('description', $subCategory->description ?? '') }}</textarea>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Image</label>
    <div class="col-sm-9">
        <input type="file" name="image" class="form-control" accept="image/*">
        @if (!empty($subCategory?->image))
            <img src="{{ asset('storage/' . $subCategory->image) }}" width="100" class="mt-2" alt="{{ $subCategory->name }}">
        @endif
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Publication Status</label>
    <div class="col-sm-9">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $subCategory->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $subCategory->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>