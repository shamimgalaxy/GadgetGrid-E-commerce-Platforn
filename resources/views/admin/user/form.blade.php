@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-group row">
    <label class="col-sm-3 control-label">Full Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" placeholder="Shamim Ahmed" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Email</label>
    <div class="col-sm-9">
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" placeholder="admin@example.com" required>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Phone</label>
    <div class="col-sm-9">
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" placeholder="01XXXXXXXXX">
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Password</label>
    <div class="col-sm-9">
        <input type="password" name="password" class="form-control" placeholder="{{ isset($user) ? 'Leave blank to keep current password' : 'Minimum 8 characters' }}" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Confirm Password</label>
    <div class="col-sm-9">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-3 control-label">Publication Status</label>
    <div class="col-sm-9">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $user->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $user->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>