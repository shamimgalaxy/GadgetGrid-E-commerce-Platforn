@extends('website.home.master')

@section('title')
    Online Shopping in Bangladesh
@endsection

@section('body')

 @php
    $banners = \App\Models\Banner::where('status', true)
        ->orderBy('sort_order')
        ->latest('id')
        ->get()
        ->groupBy('position');

    $slides = $banners->get('slider', collect());
    $side = $banners->get('side', collect())->first();
    $promo = $banners->get('promo', collect())->first();
@endphp

<section class="hero-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 custom-padding-right">
                <div class="slider-head">
                    <div class="hero-slider">
                        @foreach ($slides as $slide)
                            <div class="single-slider"
                                @if ($slide->image) style="background-image: url('{{ asset($slide->image) }}');" @endif>
                                <div class="content">
                                    <h2>
                                        @if ($slide->subtitle)
                                            <span>{{ $slide->subtitle }}</span>
                                        @endif
                                        {{ $slide->title }}
                                    </h2>
                                    @if ($slide->description)
                                        <p>{{ $slide->description }}</p>
                                    @endif
                                    @if ($slide->price)
                                        <h3><span>{{ $slide->price_label }}</span> {{ $slide->price }}</h3>
                                    @endif
                                    <div class="button">
                                        <a href="{{ route('product-category') }}" class="btn">Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="row">
                    @if ($side)
                        <div class="col-lg-12 col-md-6 col-12 md-custom-padding">
                            <div class="hero-small-banner"
                                @if ($side->image) style="background-image: url('{{ asset($side->image) }}');" @endif>
                                <div class="content">
                                    <h2>
                                        @if ($side->subtitle)
                                            <span>{{ $side->subtitle }}</span>
                                        @endif
                                        {{ $side->title }}
                                    </h2>
                                    @if ($side->price)
                                        <h3>{{ $side->price }}</h3>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($promo)
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="hero-small-banner style2">
                                <div class="content">
                                    <h2>{{ $promo->title }}</h2>
                                    @if ($promo->description)
                                        <p>{{ $promo->description }}</p>
                                    @endif
                                    <div class="button">
                                         <a href="{{ route('product-category') }}" class="btn">Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>


    <section class="featured-categories section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>Featured Categories</h2>
                        <p>Browse gadgets by category and find what you need.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($featuredCategories as $category)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-category">
                            <h3 class="heading">{{ $category->name }}</h3>
                            <ul>
                                @foreach ($category->subCategories->take(4) as $subCategory)
                                    <li>
                                        <a
                                            href="{{ route('product-category', ['category' => $category->id, 'sub_category' => $subCategory->id]) }}">{{ $subCategory->name }}</a>
                                    </li>
                                @endforeach
                                <li><a href="{{ route('product-category', ['category' => $category->id]) }}">View All</a></li>
                            </ul>

                            @if ($category->image)
                                <div class="images">
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                        style="width:180px;height:180px;object-fit:contain;">
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No categories found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <section class="trending-product section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>Trending Product</h2>
                        <p>Check out the latest gadgets in our store.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($trendingProducts as $product)
                    @php
                        $hasDiscount = $product->regular_price > $product->selling_price;
                        $discount = $hasDiscount ? round((($product->regular_price - $product->selling_price) / $product->regular_price) * 100) : 0;
                    @endphp

                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="single-product">
                            <div class="product-image">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width:100%;aspect-ratio:1/1;object-fit:contain;">

                                @if ($discount > 0)
                                    <span class="sale-tag">-{{ $discount }}%</span>
                                @endif

                                <div class="button product-actions">
                                    <a href="{{ route('product-detail', ['product' => $product->id]) }}" class="btn"><i
                                            class="lni lni-eye"></i> Details</a>
                                    @include('website.partials.add-to-cart')
                                </div>
                            </div>

                            <div class="product-info">
                                <span class="category">{{ $product->category->name }}</span>
                                <h4 class="title">
                                    <a
                                        href="{{ route('product-detail', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                </h4>
                                <div class="price">
                                    <span>৳{{ number_format($product->selling_price, 2) }}</span>
                                    @if ($hasDiscount)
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
        </div>
    </section>


    @if ($bannerProducts->isNotEmpty())
        <section class="banner section">
            <div class="container">
                <div class="row">
                    @foreach ($bannerProducts as $product)
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="single-banner {{ $loop->first ? '' : 'custom-responsive-margin' }}"
                                style="background-image:url('{{ asset('website/assets/images/banner/banner-' . $loop->iteration . '-bg.jpg') }}')">
                                <div class="content">
                                    <h2>{{ \Illuminate\Support\Str::limit($product->name, 30) }}</h2>
                                    <p>{{ \Illuminate\Support\Str::limit($product->short_description, 70) }}</p>
                                    <div class="button product-actions" style="justify-content:flex-start;">
                                        <a href="{{ route('product-detail', ['product' => $product->id]) }}" class="btn">View
                                            Details</a>
                                        @include('website.partials.add-to-cart')
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    @if ($offerProducts->isNotEmpty())
        @php
            $mainOffer = $offerProducts->first();
            $gridOffers = $offerProducts->slice(1, 3);
            $bannerOffer = $offerProducts->get(4);
            $discountOf = fn($p) => round((($p->regular_price - $p->selling_price) / $p->regular_price) * 100);
        @endphp

        <section class="special-offer section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <h2>Special Offer</h2>
                            <p>Our best discounts on gadgets right now.</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @if ($gridOffers->isNotEmpty())
                        <div class="col-lg-8 col-md-12 col-12">
                            <div class="row">
                                @foreach ($gridOffers as $product)
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="single-product">
                                            <div class="product-image">
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                    style="width:100%;aspect-ratio:1/1;object-fit:contain;">
                                                <span class="sale-tag">-{{ $discountOf($product) }}%</span>
                                                <div class="button product-actions">
                                                    <a href="{{ route('product-detail', ['product' => $product->id]) }}" class="btn"><i
                                                            class="lni lni-eye"></i> Details</a>
                                                    @include('website.partials.add-to-cart')
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <span class="category">{{ $product->category->name }}</span>
                                                <h4 class="title">
                                                    <a
                                                        href="{{ route('product-detail', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                                </h4>
                                                <div class="price">
                                                    <span>৳{{ number_format($product->selling_price, 2) }}</span>
                                                    <span class="discount-price">৳{{ number_format($product->regular_price, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if ($bannerOffer)
                                <div class="single-banner right"
                                    style="background-image:url('{{ asset('website/assets/images/banner/banner-3-bg.jpg') }}');margin-top:30px;">
                                    <div class="content">
                                        <h2>{{ \Illuminate\Support\Str::limit($bannerOffer->name, 30) }}</h2>
                                        <p>{{ \Illuminate\Support\Str::limit($bannerOffer->short_description, 70) }}</p>
                                        <div class="price">
                                            <span>৳{{ number_format($bannerOffer->selling_price, 2) }}</span>
                                        </div>
                                        <div class="button product-actions" style="justify-content:flex-end;">
                                            <a href="{{ route('product-detail', ['product' => $bannerOffer->id]) }}" class="btn">Details</a>
                                            @include('website.partials.add-to-cart', ['product' => $bannerOffer])
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="col-lg-4 col-md-12 col-12">
                        <div class="offer-content">
                            <div class="image">
                                <img src="{{ asset('storage/' . $mainOffer->image) }}" alt="{{ $mainOffer->name }}"
                                    style="width:100%;aspect-ratio:1/1;object-fit:contain;">
                                <span class="sale-tag">-{{ $discountOf($mainOffer) }}%</span>
                            </div>
                            <div class="text">
                                <h2><a
                                        href="{{ route('product-detail', ['product' => $mainOffer->id]) }}">{{ $mainOffer->name }}</a>
                                </h2>
                                <div class="price">
                                    <span>৳{{ number_format($mainOffer->selling_price, 2) }}</span>
                                    <span class="discount-price">৳{{ number_format($mainOffer->regular_price, 2) }}</span>
                                </div>
                                <p>{{ \Illuminate\Support\Str::limit($mainOffer->short_description, 120) }}</p>
                                <div class="button product-actions">
                                    <a href="{{ route('product-detail', ['product' => $mainOffer->id]) }}" class="btn">Details</a>
                                    @include('website.partials.add-to-cart', ['product' => $mainOffer])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    <section class="home-product-list section">
        <div class="container">
            <div class="row">
                @foreach (['Best Deals' => $bestDeals, 'New Arrivals' => $newArrivals, 'Budget Picks' => $budgetProducts] as $title => $items)
                    <div class="col-lg-4 col-md-4 col-12 {{ $loop->last ? '' : 'custom-responsive-margin' }}">
                        <h4 class="list-title">{{ $title }}</h4>

                        @forelse ($items as $product)
                            <div class="single-list">
                                <div class="list-image">
                                    <a href="{{ route('product-detail', ['product' => $product->id]) }}">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                            style="width:100px;height:100px;object-fit:contain;">
                                    </a>
                                </div>
                                <div class="list-info">
                                    <h3>
                                        <a
                                            href="{{ route('product-detail', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                    </h3>
                                    <span>৳{{ number_format($product->selling_price, 2) }}</span>
                                    <div class="button">
                                        @include('website.partials.add-to-cart')
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No products found.</p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    @if ($brands->isNotEmpty())
        <div class="brands">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                        <h2 class="title">Popular Brands</h2>
                    </div>
                </div>
                <div class="brands-logo-wrapper">
                    <div class="brands-logo-carousel d-flex align-items-center justify-content-between">
                        @foreach ($brands as $brand)
                            <div class="brand-logo">
                                <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}"
                                    title="{{ $brand->name }}" style="width:120px;height:60px;object-fit:contain;">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif


    <section class="blog-section section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>Our Latest News</h2>
                        <p>There are many variations of passages of Lorem
                            Ipsum available, but the majority have suffered alteration in some form.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="single-blog">
                        <div class="blog-img">
                            <a href="blog-single-sidebar.html">
                                <img src="{{ asset('website/assets/images/blog/blog-1.jpg') }}" alt="#">
                            </a>
                        </div>
                        <div class="blog-content">
                            <a class="category" href="javascript:void(0)">eCommerce</a>
                            <h4>
                                <a href="blog-single-sidebar.html">What information is needed for shipping?</a>
                            </h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt.</p>
                            <div class="button">
                                <a href="javascript:void(0)" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="single-blog">
                        <div class="blog-img">
                            <a href="blog-single-sidebar.html">
                                <img src="{{ asset('website/assets/images/blog/blog-2.jpg') }}" alt="#">
                            </a>
                        </div>
                        <div class="blog-content">
                            <a class="category" href="javascript:void(0)">Gaming</a>
                            <h4>
                                <a href="blog-single-sidebar.html">Interesting fact about gaming consoles</a>
                            </h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt.</p>
                            <div class="button">
                                <a href="javascript:void(0)" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="single-blog">
                        <div class="blog-img">
                            <a href="blog-single-sidebar.html">
                                <img src="{{ asset('website/assets/images/blog/blog-3.jpg') }}" alt="#">
                            </a>
                        </div>
                        <div class="blog-content">
                            <a class="category" href="javascript:void(0)">Electronic</a>
                            <h4>
                                <a href="blog-single-sidebar.html">Electronics, instrumentation & control engineering
                                </a>
                            </h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt.</p>
                            <div class="button">
                                <a href="javascript:void(0)" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <section class="shipping-info">
        <div class="container">
            <ul>

                <li>
                    <div class="media-icon">
                        <i class="lni lni-delivery"></i>
                    </div>
                    <div class="media-body">
                        <h5>Free Shipping</h5>
                        <span>On order over $99</span>
                    </div>
                </li>

                <li>
                    <div class="media-icon">
                        <i class="lni lni-support"></i>
                    </div>
                    <div class="media-body">
                        <h5>24/7 Support.</h5>
                        <span>Live Chat Or Call.</span>
                    </div>
                </li>

                <li>
                    <div class="media-icon">
                        <i class="lni lni-credit-cards"></i>
                    </div>
                    <div class="media-body">
                        <h5>Online Payment.</h5>
                        <span>Secure Payment Services.</span>
                    </div>
                </li>

                <li>
                    <div class="media-icon">
                        <i class="lni lni-reload"></i>
                    </div>
                    <div class="media-body">
                        <h5>Easy Return.</h5>
                        <span>Hassle Free Shopping.</span>
                    </div>
                </li>
            </ul>
        </div>
    </section>
@endsection