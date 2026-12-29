@extends('admin.master')

@section('body')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $banner->exists ? 'Edit Banner' : 'Add Banner' }}</h4>

                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" enctype="multipart/form-data"
                    action="{{ $banner->exists ? route('banner.update', $banner) : route('banner.store') }}">
                    @csrf
                    @if ($banner->exists)
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Position</label>
                            <select name="position" class="form-control">
                                @foreach (['slider' => 'Main slider', 'side' => 'Top side banner', 'promo' => 'Bottom promo box'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('position', $banner->position) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Price Label</label>
                            <input type="text" name="price_label" class="form-control" value="{{ old('price_label', $banner->price_label) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Price</label>
                            <input type="text" name="price" class="form-control" value="{{ old('price', $banner->price) }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $banner->description) }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shop Now Link</label>
                            <input type="text" name="link" class="form-control" value="{{ old('link', $banner->link) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" @selected(old('status', (int) $banner->status) == 1)>Published</option>
                                <option value="0" @selected(old('status', (int) $banner->status) == 0)>Hidden</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Image (JPG, PNG or WebP, up to 2 MB)</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                            @if ($banner->image)
                                <img src="{{ asset($banner->image) }}" alt="Current banner" class="mt-2" height="80">
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">{{ $banner->exists ? 'Update' : 'Save' }}</button>
                    @if ($banner->exists)
                        <a href="{{ route('banner.index') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">All Banners</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Position</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($banners as $item)
                                <tr>
                                    <td>
                                        @if ($item->image)
                                            <img src="{{ asset($item->image) }}" alt="" height="50">
                                        @endif
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ ucfirst($item->position) }}</td>
                                    <td>{{ $item->sort_order }}</td>
                                    <td>{{ $item->status ? 'Published' : 'Hidden' }}</td>
                                    <td>
                                        <a href="{{ route('banner.edit', $item) }}" class="btn btn-sm btn-info">Edit</a>
                                        <form method="POST" action="{{ route('banner.destroy', $item) }}" class="d-inline"
                                            onsubmit="return confirm('Delete this banner?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">No banners yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
