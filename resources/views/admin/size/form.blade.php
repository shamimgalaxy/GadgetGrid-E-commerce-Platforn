@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-group row">
    <label class="col-sm-3 control-label">Size Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" class="form-control" value="{{ old('name', $size->name ?? '') }}" placeholder="Medium" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Size Code</label>
    <div class="col-sm-9">
        <input type="text" name="code" class="form-control" value="{{ old('code', $size->code ?? '') }}" placeholder="M" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" class="form-control">{{ old('description', $size->description ?? '') }}</textarea>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Publication Status</label>
    <div class="col-sm-9">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $size->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $size->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>