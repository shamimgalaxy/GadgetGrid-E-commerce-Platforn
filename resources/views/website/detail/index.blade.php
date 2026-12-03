@extends('website.home.master')

@section('title')
    {{ $product->name }}
@endsection

@section('body')
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">{{ $product->name }}</h1>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                    <ul class="breadcrumb-nav">
                        <li><a href="{{ route('home.index') }}"><i class="lni lni-home"></i> Home</a></li>
                        <li><a
                                href="{{ route('product-category', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a>
                        </li>
                        <li>{{ $product->name }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section class="item-details section">
        <div class="container">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="top-area">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="product-images">
                            <main id="gallery">
                                <div class="main-img">
                                    <img src="{{ asset('storage/' . $product->image) }}" id="current"
                                        alt="{{ $product->name }}" style="width:100%;height:450px;object-fit:contain;">
                                </div>
                                <div class="images">
                                    @foreach ($product->images->pluck('image')->prepend($product->image) as $photo)
                                        <img src="{{ asset('storage/' . $photo) }}" class="img" alt="{{ $product->name }}"
                                            style="height:90px;object-fit:contain;cursor:pointer;"
                                            onclick="document.getElementById('current').src = this.src">
                                    @endforeach
                                </div>
                            </main>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="product-info">
                            <h2 class="title">{{ $product->name }}</h2>
                            <p class="category"><i class="lni lni-tag"></i> {{ $product->category->name }}:
                                <a
                                    href="{{ route('product-category', ['category' => $product->category_id, 'sub_category' => $product->sub_category_id]) }}">{{ $product->subCategory->name }}</a>
                            </p>
                            <h3 class="price">৳{{ number_format($product->selling_price, 2) }}
                                @if ($product->regular_price > $product->selling_price)
                                    <span>৳{{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </h3>
                            <p class="info-text">{{ $product->short_description }}</p>

                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <div class="row">
                                    @if ($product->colors->isNotEmpty())
                                        <div class="col-lg-4 col-md-4 col-12">
                                            <div class="form-group">
                                                <label>Choose color</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach ($product->colors as $color)
                                                        <label title="{{ $color->name }}" style="cursor:pointer;">
                                                            <input type="radio" name="color_id" value="{{ $color->id }}" required
                                                                @checked(old('color_id') == $color->id)>
                                                            <span
                                                                style="display:inline-block;width:22px;height:22px;border-radius:50%;border:1px solid #ccc;vertical-align:middle;background:{{ $color->code }}"></span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($product->sizes->isNotEmpty())
                                        <div class="col-lg-4 col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="size_id">Size</label>
                                                <select class="form-control" name="size_id" id="size_id" required>
                                                    <option value="">Select</option>
                                                    @foreach ($product->sizes as $size)
                                                        <option value="{{ $size->id }}" @selected(old('size_id') == $size->id)>
                                                            {{ $size->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="form-group quantity">
                                            <label for="quantity">Quantity</label>
                                            <input type="number" class="form-control" name="quantity" id="quantity"
                                                value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="bottom-content">
                                    <div class="row align-items-end">
                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="button cart-button">
                                                <button type="submit" class="btn" style="width:100%;"
                                                    @disabled($product->stock < 1)>
                                                    {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="wish-button">
                                                <a class="btn" style="width:100%;" href="{{ route('show-cart') }}"><i
                                                        class="lni lni-cart"></i> View Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="product-details-info">
                <div class="single-block">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <div class="info-body custom-responsive-margin">
                                <h4>Details</h4>
                                <p>{!! nl2br(e($product->long_description ?: $product->short_description)) !!}</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="info-body">
                                <h4>Specifications</h4>
                                <ul class="normal-list">
                                    <li><span>Brand:</span> {{ $product->brand->name }}</li>
                                    <li><span>Product Code:</span> {{ $product->code }}</li>
                                    <li><span>Unit:</span> {{ $product->unit->name }}</li>
                                    <li><span>Stock:</span> {{ $product->stock }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('website.detail.reviews')
            @if ($relatedProducts->isNotEmpty())
                <h4 class="mt-5 mb-3">Related Products</h4>
                <div class="row">
                    @foreach ($relatedProducts as $related)
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="single-product">
                                <div class="product-image">
                                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}"
                                        style="width:100%;aspect-ratio:1/1;object-fit:contain;">
                                </div>
                                <div class="product-info">
                                    <h4 class="title"><a
                                            href="{{ route('product-detail', ['product' => $related->id]) }}">{{ $related->name }}</a>
                                    </h4>
                                    <div class="price"><span>৳{{ number_format($related->selling_price, 2) }}</span></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection