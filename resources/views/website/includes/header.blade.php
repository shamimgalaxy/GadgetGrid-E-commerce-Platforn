<div class="preloader">
    <div class="preloader-inner">
        <div class="preloader-icon">
            <span></span>
            <span></span>
        </div>
    </div>
</div>


<header class="header navbar-area">

    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-4 col-12">
                    <div class="top-left">
                        <ul class="menu-top-link">
                            <li>
                                <div class="select-position">
                                    <select id="select4">
                                        <option value="0" selected>$ USD</option>
                                        <option value="1">€ EURO</option>
                                        <option value="2">$ CAD</option>
                                        <option value="3">₹ INR</option>
                                        <option value="4">¥ CNY</option>
                                        <option value="5">৳ BDT</option>
                                    </select>
                                </div>
                            </li>
                            <li>
                                <div class="select-position">
                                    <select id="select5">
                                        <option value="0" selected>English</option>
                                        <option value="1">Español</option>
                                        <option value="2">Filipino</option>
                                        <option value="3">Français</option>
                                        <option value="4">العربية</option>
                                        <option value="5">हिन्दी</option>
                                        <option value="6">বাংলা</option>
                                    </select>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-12">
                    <div class="top-middle">
                        <ul class="useful-links">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="about-us.html">About Us</a></li>
                            <li><a href="contact.html">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-12">
                    <div class="top-end">
                        <div class="user">
                            <i class="lni lni-user"></i>
                            @auth('customer')
                                Hello, {{ \Illuminate\Support\Str::limit(auth('customer')->user()->name, 15) }}
                            @else
                                Hello
                            @endauth
                        </div>
                        <ul class="user-login">
                            @auth('customer')
                                <li>
                                    <a href="{{ route('account.dashboard') }}">My Account</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"
                                        onclick="document.getElementById('customer-logout-form').submit()">Logout</a>
                                    <form id="customer-logout-form" action="{{ route('account.logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('account.login') }}">Sign In</a>
                                </li>
                                <li>
                                    <a href="{{ route('account.register') }}">Register</a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="header-middle">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-3 col-7">

                    <a class="navbar-brand" href="{{ route('home.index') }}">
                        <img src="{{ asset('website/assets/images/logo/logos.png') }}" alt="Logo">
                    </a>

                </div>
                <div class="col-lg-5 col-md-7 d-xs-none">

                    <x-header-search />

                </div>
                <div class="col-lg-4 col-md-2 col-5">
                    <div class="middle-right-area">
                        <div class="nav-hotline">
                            <i class="lni lni-phone"></i>
                            <h3>Hotline:
                                <span>(+100) 123 456 7890</span>
                            </h3>
                        </div>
                        @php
                            $headerItems = collect($headerCart['items'] ?? []);
                            $headerCount = $headerItems->sum('quantity');
                            $headerTotal = $headerCart['total'] ?? 0;
                        @endphp

                        <div class="navbar-cart">
                            <div class="wishlist">
                                <a href="javascript:void(0)">
                                    <i class="lni lni-heart"></i>
                                    <span class="total-items">0</span>
                                </a>
                            </div>

                            <div class="cart-items header-cart">
                                <a href="{{ route('show-cart') }}" class="main-btn header-cart-toggle"
                                    aria-expanded="false">
                                    <i class="lni lni-cart"></i>
                                    <span class="total-items">{{ $headerCount }}</span>
                                </a>
                                <span class="header-cart-amount">৳{{ number_format($headerTotal, 2) }}</span>

                                <div class="shopping-item">
                                    <div class="dropdown-cart-header">
                                        <span>{{ $headerCount }}
                                            {{ \Illuminate\Support\Str::plural('Item', $headerCount) }}</span>
                                        <a href="{{ route('show-cart') }}">View Cart</a>
                                    </div>

                                    <ul class="shopping-list">
                                        @forelse ($headerItems as $item)
                                            <li>
                                                <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="remove border-0 bg-transparent p-0"
                                                        title="Remove this item">
                                                        <i class="lni lni-close"></i>
                                                    </button>
                                                </form>
                                                <div class="cart-img-head">
                                                    <a class="cart-img" href="{{ route('show-cart') }}">
                                                        <img src="{{ asset('storage/' . $item['product']->image) }}"
                                                            alt="{{ $item['product']->name }}" style="object-fit:contain;">
                                                    </a>
                                                </div>
                                                <div class="content">
                                                    <h4><a href="{{ route('show-cart') }}">{{ $item['product']->name }}</a>
                                                    </h4>
                                                    <p class="quantity">{{ $item['quantity'] }}x -
                                                        <span
                                                            class="amount">৳{{ number_format($item['subtotal'], 2) }}</span>
                                                    </p>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="text-center">Your cart is empty.</li>
                                        @endforelse
                                    </ul>

                                    @if ($headerItems->isNotEmpty())
                                        <div class="bottom">
                                            <div class="total">
                                                <span>Total</span>
                                                <span class="total-amount">৳{{ number_format($headerTotal, 2) }}</span>
                                            </div>
                                            <div class="button">
                                                <a href="{{ route('checkout') }}" class="btn animate">Checkout</a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @once
                                <style>
                                    .header-cart {
                                        display: flex;
                                        align-items: center;
                                        gap: 12px;
                                    }

                                    .header-cart-amount {
                                        font-weight: 700;
                                        font-size: 14px;
                                        white-space: nowrap;
                                    }

                                    .header-cart.is-open .shopping-item {
                                        opacity: 1 !important;
                                        visibility: visible !important;
                                        z-index: 999;
                                    }
                                </style>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const key = 'openCart';
                                        const carts = document.querySelectorAll('.header-cart');

                                        function setOpen(cart, open) {
                                            cart.classList.toggle('is-open', open);
                                            cart.querySelector('.header-cart-toggle').setAttribute('aria-expanded', open);
                                        }

                                        carts.forEach(function (cart) {
                                            cart.querySelector('.header-cart-toggle').addEventListener('click', function (event) {
                                                event.preventDefault();
                                                setOpen(cart, !cart.classList.contains('is-open'));
                                            });
                                        });

                                        document.addEventListener('click', function (event) {
                                            carts.forEach(function (cart) {
                                                if (!cart.contains(event.target)) setOpen(cart, false);
                                            });
                                        });

                                        // Remember an "Add to Cart" click, then open the cart on the next page load.
                                        document.addEventListener('submit', function (event) {
                                            if ((event.target.getAttribute('action') || '').includes('/cart/add/')) {
                                                try { sessionStorage.setItem(key, '1'); } catch (e) { }
                                            }
                                        });

                                        try {
                                            if (sessionStorage.getItem(key)) {
                                                sessionStorage.removeItem(key);
                                                carts.forEach(cart => setOpen(cart, true));
                                            }
                                        } catch (e) { }
                                    });
                                </script>
                            @endonce
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-6 col-12">
                <div class="nav-inner">

                    <div class="mega-category-menu">
                        <span class="cat-button"><i class="lni lni-menu"></i>All Categories</span>
                        <ul class="sub-category">
                            @forelse ($menuCategories as $category)
                                <li>
                                    <a href="{{ route('product-category', ['category' => $category->id]) }}">
                                        {{ $category->name }}
                                        @if ($category->subCategories->isNotEmpty())
                                            <i class="lni lni-chevron-right"></i>
                                        @endif
                                    </a>

                                    @if ($category->subCategories->isNotEmpty())
                                        <ul class="inner-sub-category">
                                            @foreach ($category->subCategories as $subCategory)
                                                <li>
                                                    <a
                                                        href="{{ route('product-category', ['category' => $category->id, 'sub_category' => $subCategory->id]) }}">{{ $subCategory->name }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @empty
                                <li><a href="javascript:void(0)">No categories found</a></li>
                            @endforelse
                        </ul>
                    </div>


                    <nav class="navbar navbar-expand-lg">
                        <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a href="index.html" class="active" aria-label="Toggle navigation">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#submenu-1-2" aria-controls="navbarSupportedContent"
                                        aria-expanded="false" aria-label="Toggle navigation">Pages</a>
                                    <ul class="sub-menu collapse" id="submenu-1-2">
                                        <li class="nav-item"><a href="about-us.html">About Us</a></li>
                                        <li class="nav-item"><a href="faq.html">Faq</a></li>
                                        @auth('customer')
                                            <li class="nav-item"><a href="{{ route('account.dashboard') }}">My Account</a>
                                            </li>
                                        @else
                                            <li class="nav-item"><a href="{{ route('account.login') }}">Sign In</a></li>
                                            <li class="nav-item"><a href="{{ route('account.register') }}">Register</a></li>
                                        @endauth
                                        <li class="nav-item"><a href="mail-success.html">Mail Success</a></li>
                                        <li class="nav-item"><a href="404.html">404 Error</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#submenu-1-3" aria-controls="navbarSupportedContent"
                                        aria-expanded="false" aria-label="Toggle navigation">Shop</a>
                                    <ul class="sub-menu collapse" id="submenu-1-3">
                                        <li class="nav-item"><a href="product-grids.html">Shop Grid</a></li>
                                        <li class="nav-item"><a href="product-list.html">Shop List</a></li>
                                        <li class="nav-item"><a href="product-details.html">shop Single</a></li>
                                        <li class="nav-item"><a href="cart.html">Cart</a></li>
                                        <li class="nav-item"><a href="checkout.html">Checkout</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#submenu-1-4" aria-controls="navbarSupportedContent"
                                        aria-expanded="false" aria-label="Toggle navigation">Blog</a>
                                    <ul class="sub-menu collapse" id="submenu-1-4">
                                        <li class="nav-item"><a href="blog-grid-sidebar.html">Blog Grid Sidebar</a>
                                        </li>
                                        <li class="nav-item"><a href="blog-single.html">Blog Single</a></li>
                                        <li class="nav-item"><a href="blog-single-sidebar.html">Blog Single
                                                Sibebar</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a href="contact.html" aria-label="Toggle navigation">Contact Us</a>
                                </li>
                            </ul>
                        </div>
                    </nav>

                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">

                <div class="nav-social">
                    <h5 class="title">Follow Us:</h5>
                    <ul>
                        <li>
                            <a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><i class="lni lni-instagram"></i></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

</header>