@extends('website.home.master')

@section('title', $title)

@section('body')
<section class="product-grids section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-12">
                <div class="product-sidebar">
                    <form id="filterForm" action="{{ route('product-category') }}" method="GET">
                        @if ($categoryId)
                            <input type="hidden" name="category" value="{{ $categoryId }}">
                        @endif
                        @if ($subCategoryId)
                            <input type="hidden" name="sub_category" value="{{ $subCategoryId }}">
                        @endif

                        <div class="single-widget search">
                            <h3>Search Product</h3>
                            <div style="position:relative">
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Here..." class="form-control">
                                <button type="submit" class="btn btn-primary mt-2 w-100"><i class="lni lni-search-alt"></i> Search</button>
                            </div>
                        </div>

                        <div class="single-widget">
                            <h3>All Categories</h3>
                            <ul class="list">
                                <li><a href="{{ route('product-category') }}">All Products</a></li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('product-category', ['category' => $category->id]) }}" class="{{ $categoryId == $category->id ? 'fw-bold' : '' }}">{{ $category->name }}</a>
                                        <span>({{ $category->products_count }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        @if ($subCategories->isNotEmpty())
                            <div class="single-widget">
                                <h3>Sub Categories</h3>
                                <ul class="list">
                                    @foreach ($subCategories as $subCategory)
                                        <li>
                                            <a href="{{ route('product-category', ['category' => $categoryId, 'sub_category' => $subCategory->id]) }}" class="{{ $subCategoryId == $subCategory->id ? 'fw-bold' : '' }}">{{ $subCategory->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="single-widget condition">
                            <h3>Price Range (৳)</h3>
                            <div class="d-flex gap-2">
                                <input type="number" name="min_price" min="0" value="{{ request('min_price') }}" placeholder="Min" class="form-control">
                                <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Max" class="form-control">
                            </div>
                        </div>

                        <div class="single-widget condition">
                            <h3>Filter by Brand</h3>
                            @forelse ($brands as $brand)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="brands[]" value="{{ $brand->id }}" id="brand{{ $brand->id }}" @checked(in_array($brand->id, $brandIds))>
                                    <label class="form-check-label" for="brand{{ $brand->id }}">{{ $brand->name }} ({{ $brand->products_count }})</label>
                                </div>
                            @empty
                                <p>No brands found.</p>
                            @endforelse
                            <button type="submit" class="btn btn-primary mt-3 w-100">Apply Filters</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-9 col-12">
                <div class="product-grids-head">
                    <div class="product-grid-topbar">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-8 col-12">
                                <div class="product-sorting">
                                    <label for="sorting">Sort by:</label>
                                    <select class="form-control" id="sorting" name="sort" form="filterForm" onchange="this.form.submit()">
                                        @foreach (['latest' => 'Newest', 'price_low' => 'Low - High Price', 'price_high' => 'High - Low Price', 'name_az' => 'A - Z Order', 'name_za' => 'Z - A Order'] as $value => $label)
                                            <option value="{{ $value }}" @selected(request('sort', 'latest') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <h3 class="total-show-product">Showing: <span>{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }}</span></h3>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-4 col-12">
                                <nav>
                                    <div class="nav nav-tabs" role="tablist">
                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nav-grid" type="button" role="tab"><i class="lni lni-grid-alt"></i></button>
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-list" type="button" role="tab"><i class="lni lni-list"></i></button>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>

                    <h4 class="my-3">{{ $title }}</h4>

                    <div class="tab-content">
                        @foreach (['grid', 'list'] as $mode)
                            <div class="tab-pane fade {{ $mode === 'grid' ? 'show active' : '' }}" id="nav-{{ $mode }}" role="tabpanel">
                                <div class="row">
                                    @forelse ($products as $product)
                                        <div class="{{ $mode === 'grid' ? 'col-lg-4 col-md-6 col-12' : 'col-12' }}">
                                            <div class="single-product">
                                                <div class="row align-items-center">
                                                    <div class="{{ $mode === 'grid' ? 'col-12' : 'col-md-4 col-12' }}">
                                                        <div class="product-image">
                                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%;aspect-ratio:1/1;object-fit:contain;">
                                                            @if ($product->regular_price > $product->selling_price)
                                                                <span class="sale-tag">-{{ round((($product->regular_price - $product->selling_price) / $product->regular_price) * 100) }}%</span>
                                                            @endif
 <div class="button card-actions">
    @if ($product->stock > 0)
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button type="submit" class="btn"><i class="lni lni-cart"></i> Cart</button>
        </form>
    @else
        <span class="btn disabled">Sold Out</span>
    @endif

    <a href="{{ route('product-detail', ['product' => $product->id]) }}" class="btn"><i class="lni lni-eye"></i> Details</a>
</div>
                                                        </div>
                                                    </div>
                                                    <div class="{{ $mode === 'grid' ? 'col-12' : 'col-md-8 col-12' }}">
                                                        <div class="product-info">
                                                            <span class="category">{{ $product->category->name }}</span>
                                                            <h4 class="title"><a href="{{ route('product-detail', ['product' => $product->id]) }}">{{ $product->name }}</a></h4>
                                                            @if ($mode === 'list')
                                                                <p>{{ \Illuminate\Support\Str::limit($product->short_description, 150) }}</p>
                                                            @endif
                                                            <div class="price">
                                                                <span>৳{{ number_format($product->selling_price, 2) }}</span>
                                                                @if ($product->regular_price > $product->selling_price)
                                                                    <span class="discount-price">৳{{ number_format($product->regular_price, 2) }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center py-5">
                                            <p>No products found.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .product-grids .single-product .product-image .button.card-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        left: 0;
        right: 0;
        width: 100%;
        padding: 0 10px;
        transform: none;
        box-sizing: border-box;
    }

    .product-grids .single-product .product-image .button.card-actions form {
        margin: 0;
        width: 100%;
    }

    .product-grids .single-product .product-image .button.card-actions .btn {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        width: 100%;
        height: 40px;
        padding: 0 5px;
        font-size: 13px;
        white-space: nowrap;
    }
</style>
@endsection