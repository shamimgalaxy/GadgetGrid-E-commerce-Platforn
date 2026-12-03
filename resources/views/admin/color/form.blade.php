@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-group row">
    <label class="col-sm-3 control-label">Color Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" class="form-control" value="{{ old('name', $color->name ?? '') }}" placeholder="Midnight Black" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Pick Color</label>
    <div class="col-sm-9">
        <input type="color" name="code" class="form-control form-control-color" value="{{ old('code', $color->code ?? '#000000') }}" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" class="form-control">{{ old('description', $color->description ?? '') }}</textarea>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Publication Status</label>
    <div class="col-sm-9">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $color->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $color->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>