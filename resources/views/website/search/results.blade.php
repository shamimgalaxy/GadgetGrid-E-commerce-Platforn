@extends('website.home.master')

@section('title')
    Search
@endsection

@section('body')
    <section class="trending-product section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>Search Results</h2>
                        <p>{{ $products->total() }} product(s) found{{ $term !== '' ? ' for "' . $term . '"' : '' }}.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($products as $product)
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="single-product">
                            <div class="product-image">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width:100%;aspect-ratio:1/1;object-fit:contain;">

                                <div class="button product-actions">
                                    <a href="{{ route('product-detail', ['product' => $product->id]) }}" class="btn"><i
                                            class="lni lni-eye"></i> Details</a>
                                    @include('website.partials.add-to-cart')
                                </div>
                            </div>

                            <div class="product-info">
                                <span class="category">{{ $product->category?->name }}</span>
                                <h4 class="title">
                                    <a href="{{ route('product-detail', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                </h4>
                                <div class="price">
                                    <span>৳{{ number_format($product->selling_price, 2) }}</span>
                                    @if ($product->regular_price > $product->selling_price)
                                        <span class="discount-price">৳{{ number_format($product->regular_price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No products found.</p>
                    </div>
                @endforelse
            </div>

            <div class="row">
                <div class="col-12 mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
@endsection