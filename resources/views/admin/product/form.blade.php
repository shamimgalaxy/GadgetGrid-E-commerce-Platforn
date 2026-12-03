@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row">
    @foreach (['category_id' => ['Category', $categories], 'sub_category_id' => ['Sub Category', $subCategories], 'brand_id' => ['Brand', $brands], 'unit_id' => ['Unit', $units]] as $field => [$label, $items])
        <div class="col-md-6 mb-3">
            <label>{{ $label }}</label>
            <select name="{{ $field }}" id="{{ $field }}" class="form-control" required>
                <option value="">-- Select {{ $label }} --</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" data-category="{{ $item->category_id }}" @selected(old($field, $product?->$field) == $item->id)>{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
    @endforeach

    @foreach (['name' => ['Product Name', 'text'], 'code' => ['Product Code', 'text'], 'regular_price' => ['Regular Price', 'number'], 'selling_price' => ['Selling Price', 'number'], 'stock' => ['Stock', 'number']] as $field => [$label, $type])
        <div class="col-md-6 mb-3">
            <label>{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $field }}" class="form-control" value="{{ old($field, $product?->$field) }}" @if ($type === 'number') min="0" step="{{ $field === 'stock' ? '1' : '0.01' }}" @endif required>
        </div>
    @endforeach

    @foreach (['colors' => ['Colors', $colors], 'sizes' => ['Sizes', $sizes]] as $field => [$label, $items])
        <div class="col-md-6 mb-3">
            <label>{{ $label }} (hold Ctrl to select many)</label>
            <select name="{{ $field }}[]" class="form-control" multiple>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" @selected(in_array($item->id, old($field, $product?->$field->pluck('id')->all() ?? [])))>{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
    @endforeach

    <div class="col-12 mb-3">
        <label>Short Description</label>
        <textarea name="short_description" class="form-control" rows="2" required>{{ old('short_description', $product?->short_description) }}</textarea>
    </div>

    <div class="col-12 mb-3">
        <label>Long Description</label>
        <textarea name="long_description" class="form-control" rows="5">{{ old('long_description', $product?->long_description) }}</textarea>
    </div>

    <div class="col-md-6 mb-3">
        <label>Main Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" @required(!$product)>
        @if ($product)
            <img src="{{ asset('storage/' . $product->image) }}" width="90" class="mt-2" alt="">
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label>Gallery Images (max 6; new uploads replace old)</label>
        <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
        @foreach ($product?->images ?? [] as $photo)
            <img src="{{ asset('storage/' . $photo->image) }}" width="60" class="mt-2" alt="">
        @endforeach
    </div>

    <div class="col-12 mb-3">
        <label class="me-3"><input type="radio" name="status" value="1" @checked(old('status', $product?->status ?? 1) == 1)> Published</label>
        <label><input type="radio" name="status" value="2" @checked(old('status', $product?->status ?? 1) == 2)> Unpublished</label>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        const options = $('#sub_category_id option[value!=""]').clone();

        function filterSubCategories() {
            const categoryId = $('#category_id').val();
            const selected = $('#sub_category_id').val();
            $('#sub_category_id option[value!=""]').remove();
            $('#sub_category_id').append(options.filter(function () {
                return String($(this).data('category')) === categoryId;
            }).clone());
            $('#sub_category_id').val(selected);
            if ($('#sub_category_id').val() === null) $('#sub_category_id').val('');
        }

        $('#category_id').on('change', filterSubCategories);
        filterSubCategories();
    });
</script>
@endpush