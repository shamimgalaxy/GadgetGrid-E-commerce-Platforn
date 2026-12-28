<aside class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('dashboard') }}" aria-expanded="false"><i
                            class="icon-speedometer"></i><span class="hide-menu">Dashboard</span></a>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-layout-grid2"></i><span class="hide-menu">Category</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('category.index') }}">Add Category</a></li>
                        <li><a href="{{ route('category.manage') }}">Manage Categories</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-email"></i><span class="hide-menu">Sub Category</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('sub-category.index') }}">Add Sub Category</a></li>
                        <li><a href="{{ route('sub-category.manage') }}">Manage Sub Categories</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-palette"></i><span class="hide-menu">Brands</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('brand.index') }}">Add Brand</a></li>
                        <li><a href="{{ route('brand.manage') }}">Manage Brands</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-layout-media-right-alt"></i><span class="hide-menu">Units</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('unit.index') }}">Add Unit</a></li>
                        <li><a href="{{ route('unit.manage') }}">Manage Units</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-layout-accordion-merged"></i><span class="hide-menu">Colors</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('color.index') }}">Add Color</a></li>
                        <li><a href="{{ route('color.manage') }}">Manage Colors</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-ruler-pencil"></i><span class="hide-menu">Sizes</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('size.index') }}">Add Size</a></li>
                        <li><a href="{{ route('size.manage') }}">Manage Sizes</a></li>
                    </ul>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-gallery"></i><span class="hide-menu">Products</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('product.index') }}">Add Product</a></li>
                        <li><a href="{{ route('product.manage') }}">Manage Products</a></li>
                    </ul>
                </li>

                <li>
    <a class="waves-effect waves-dark" href="{{ route('banner.index') }}">
        <i class="ti-image"></i>
        <span class="hide-menu">Banners</span>
    </a>
</li>

                <li>
                    <a class="waves-effect waves-dark" href="{{ route('customer.manage') }}" aria-expanded="false"><i
                            class="ti-id-badge"></i><span class="hide-menu">Customers</span></a>
                </li>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                            class="ti-user"></i><span class="hide-menu">Users</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{ route('user.index') }}">Add User</a></li>
                        <li><a href="{{ route('user.manage') }}">Manage Users</a></li>
                    </ul>
                </li>


                @foreach ([




                        ['Orders', 'ti-files', ['Manage Orders']],


                        ['Coupons', 'ti-location-pin', ['Add Coupons', 'Manage Coupons']],
                        ['Settings', 'ti-align-left', ['Company Settings', 'Tax Settings', 'Shipping Settings']],
                    ] as [$title, $icon, $links])
                    <li>
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="{{ $icon }}"></i><span class="hide-menu">{{ $title }}</span></a>
                        <ul aria-expanded="false" class="collapse">
                            @foreach ($links as $link)
                                <li><a href="javascript:void(0)">{{ $link }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>