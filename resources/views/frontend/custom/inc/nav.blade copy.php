<!--- Header -->
<div class="header-adjustment-control d-flex flex-column">
    <div class="header__top order-1 order-lg-0">
        <div class="container custom-container">
            <div class="header__inner">
                <div class="header__top-left">
                    <a href="{{ route('home') }}" class="top-logo">

                        @php
                            $header_logo = get_setting('header_logo');
                        @endphp
                        @if ($header_logo != null)
                            <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-30px h-md-40px" height="40">
                        @else
                            <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-30px h-md-40px" height="40">
                        @endif
                    </a>

                    <!-- Search field -->
                    <div class="flex-grow-1 front-header-search d-flex align-items-center bg-white mx-xl-5">
                        <div class="position-relative flex-grow-1">
                            <form action="{{ route('search') }}" method="GET" class="search-form">

                                {{-- <div class="d-lg-none" data-toggle="class-toggle" data-target=".front-header-search">
                                    <button class="btn px-2" type="button"><i
                                            class="la la-2x la-long-arrow-left"></i></button>
                                </div> --}}

                                <input type="text" class="" id="search" name="keyword"
                                    @isset($query)
                                            value="{{ $query }}"
                                        @endisset
                                    placeholder="{{ translate('I am shopping for...') }}" autocomplete="off">

                                <button>
                                    <i class="las la-search"></i>
                                </button>


                            </form>
                            <div class="typed-search-box stop-propagation document-click-d-none d-none bg-white rounded shadow-lg position-absolute left-0 top-100 w-100"
                                style="min-height: 200px;z-index: 100">
                                <div class="search-preloader absolute-top-center">
                                    <div class="dot-loader">
                                        <div></div>
                                        <div></div>
                                        <div></div>
                                    </div>
                                </div>
                                <div class="search-nothing d-none p-3 text-center fs-16">

                                </div>
                                <div id="search-content" class="text-left">

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Search box -->
                </div>
                <ul class="header__top-account d-lg-flex d-none">
                    {{-- <li>
                        <a href="#" class="dropdown drop-icon">
                            <button class="dropdown-toggle" type="button">
                                <i class="las la-bell"></i>
                                <span class="us-name">Account</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="dropdown-item text-center">Empty</div>
                                <div class="dropdown-item"></div>
                                <div class="dropdown-item"></div>
                            </div>
                        </a>
                    </li> --}}
                    <li>
                        <a href="{{ route('user.login') }}">
                            <i class="las la-user"></i>
                            <span class="us-name">{{ translate('Account')}}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('shops.create') }}">
                            <i class="las la-coins"></i>
                            <span class="us-name">{{ translate('Sell')}}</span>
                        </a>
                    </li>
                    @if (Auth::check() && auth()->user()->user_type == 'customer')
                        <li>
                            <a href="{{ route('compare') }}">
                                <i class="las la-exchange-alt"></i>
                                <span class="us-name position-relative">
                                    {{ translate('Compare') }}
                                    @if (Session::has('compare'))
                                        <span
                                            class="badge badge-primary badge-inline badge-pill absolute-top-right--10px">{{ count(Session::get('compare')) }}</span>
                                    @endif
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="lar la-heart"></i>
                                <span class="us-name">{{ translate('Wishlist')}}</span>
                                @if(Auth::check())
                                    @php $wishlistProductCount = get_wishlists()->count(); @endphp
                                    @if($wishlistProductCount > 0)
                                        <span class="badge badge-primary badge-inline badge-pill absolute-top-right--10px">{{ $wishlistProductCount}}</span>
                                    @endif
                                @endif
                            </a>
                        </li>
                    @endif
                    {{-- <li class="cart-areas">
                        <div class="dropdown">
                            <button class="cart-adding-togggle" type="button">
                                <i class="las la-shopping-cart"></i>
                                <span class="us-name">Cart</span>
                            </button>
                        </div>


                    </li> --}}
                </ul>
            </div>
        </div>
        <div class="container custom-container">
            <div class="all-deals-mobiles d-lg-none d-block">
                <ul class="hot__deals-market">
                    <li>
                        <a href="#">
                            Daily Deals
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-fire-alt"></i>
                            Hot Deals
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-meteor"></i>
                            What’s New
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-tag"></i>
                            Daily Deals
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-crown"></i>
                            Best Sellers
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="header__mobile d-lg-none d-block">
        <div class="container custom-container">
            <div class="header__mobile-inner">
                <div class="logo-adjust d-flex align-items-center">
                    <button class="sidebar-remove-icon bar-toggles">
                        <i class="las la-bars"></i>
                    </button>
                    <a href="{{ route('home') }}" class="top-logo">

                        @php
                            $header_logo = get_setting('header_logo');
                        @endphp
                        @if ($header_logo != null)
                            <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}" class=""
                                height="40">
                        @else
                            <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="" height="40">
                        @endif
                    </a>

                </div>

                <ul class="icon-inner">
                    <li class="cart-areas drop-icon">
                        <div class="dropdown">
                            <button class="cart-adding-togggle" type="button">
                                <i class="las la-shopping-cart"></i>
                            </button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="main__header-section sidebar-wrapper">
    <div class="container custom-container">
        <button class="sidebar-remove-icon bar-toggles d-lg-none d-block">
            <i class="las la-times"></i>
        </button>
        <div class="mobile-device-category-wrapper d-lg-none d-block">
            <div class="category-mobile-items">
                <a href="#" class="mobile-user">
                    <i class="las la-user"></i>
                    <span>Account</span>
                </a>
            </div>
            <div class="category-mobile-items">
                <h5 class="mb-3">
                    Shop by Category
                </h5>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Women's clothing and fashion <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Menswear and Fashon <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Computer and Accessories <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Cars and motrcycles <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Children and toys <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Jewelry & Qatches <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Cell Phones <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Home and Tools <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Decoration & Application <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Menswear and Fashon <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Computer and Accessories <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Cars and motrcycles <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Toys <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
            <div class="category-mobile-items mb-3">
                <div class="category-icon-area">
                    <button type="button" class="category-mobile-btn">
                        Art & Fashion <i class="las la-angle-right"></i>
                    </button>
                </div>
                <div class="mobile-category-list">
                    <ul class="all-listing d-grid gap-2">
                        <li class="cta-ttile">Smart Watch</li>
                        <li><a href="#">Party Dress</a></li>
                        <li><a href="#">Beauty & Helth</a></li>
                        <li><a href="#">Jeans</a></li>
                        <li><a href="#">Skirts</a></li>
                        <li><a href="#">Watch</a></li>
                        <li><a href="#">Gloves</a></li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="main__header-wrapper d-lg-flex d-none">
            <div class="adjust-categorys">
                <div class="category-wrapper">



                    <!-- Menu Bar -->
                    <div class="d-none d-lg-block position-relative h-50px">
                        <div class="custom-container h-100">
                            <div class="d-flex h-100">
                                <!-- Categoty Menu Button -->
                                <div class="d-none d-xl-block all-category has-transition" id="category-menu-bar">
                                    <div class="px-3 h-100"
                                        style="padding-top: 12px;padding-bottom: 12px; width:270px; cursor: pointer;">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div style="color: #404a60!important;">
                                                <span class="fw-500 mr-3">{{ translate('Categories') }}</span>
                                                <a href="{{ route('categories.all') }}"
                                                    class="text-reset categoriesAll">
                                                    <span
                                                        class="d-none d-lg-inline-block animate-underline-white">({{ translate('See All') }})</span>
                                                </a>
                                            </div>
                                            <i class="las la-angle-down has-transition" id="category-menu-bar-icon"
                                                style="font-size: 1.2rem !important"></i>
                                        </div>
                                    </div>
                                </div>
                                <!-- Header Menus -->

                                @php
                                    $nav_txt_color =
                                        get_setting('header_nav_menu_text') == 'light' ||
                                        get_setting('header_nav_menu_text') == null
                                            ? 'text-white'
                                            : 'text-dark';
                                @endphp

                                <ul class="hot__deals-market">
                                    @if (get_setting('header_menu_labels') != null)
                                        @foreach (json_decode(get_setting('header_menu_labels'), true) as $key => $value)
                                            <li class="">
                                                <a href="{{ json_decode(get_setting('header_menu_links'), true)[$key] }}"
                                                    class="@if (url()->current() == json_decode(get_setting('header_menu_links'), true)[$key]) active @endif">

                                                    {{ translate($value) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>


                            </div>
                        </div>
                        <!-- Categoty Menus -->
                        <div class="hover-category-menu position-absolute w-100 top-100 left-0 right-0 z-3 d-none"
                            id="click-category-menu">
                            <div class="custom-container">
                                <div class="d-flex position-relative">
                                    <div class="position-static">
                                        @include(
                                            'frontend.' .
                                                get_setting('homepage_select') .
                                                '.partials.category_menu')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- <ul class="hot__deals-market">
                    <li>
                        <a href="#">
                            <i class="las la-fire-alt"></i>
                            Hot Deals
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-meteor"></i>
                            What’s New
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-tag"></i>
                            Daily Deals
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-crown"></i>
                            Best Sellers
                        </a>
                    </li>
                    <!-- <li>
                                <a href="#">
                                    <i class="las la-percent"></i>
                                    Clearance
                                </a>
                            </li> -->
                </ul> --}}
            </div>
            <ul class="browsing-history position-relative">
                {{-- <li class="browse-inner">
                    <a href="#">Browsing History</a>
                    <ul>
                        <li class="titles">
                            Browsing History
                        </li>
                        <li>

                        </li>
                        <li>
                            No Products
                        </li>
                        <li>

                        </li>
                        <li>
                            <a href="#" class="see-alls">
                                See All History
                            </a>
                        </li>
                    </ul>
                </li> --}}
                <li>
                    <a href="{{ route('orders.track') }}">
                        {{ translate('Track Order') }}
                    </a>
                </li>
                {{-- <li>
                    <a href="#">
                        Help Center
                    </a>
                </li> --}}
                <li>
                    {{-- <div class="dropdown drop-icon">
                        <button class="dropdown-toggle" type="button">
                            <i class="las la-bell"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-item text-center">Empty</div>
                            <div class="dropdown-item"></div>
                            <div class="dropdown-item"></div>
                        </div>
                    </div> --}}

                    <!-- Cart -->

                    <div class="dropdown drop-icon" id="cart_items" style="width: max-content;">
                        @include('frontend.custom.partials.cart')
                    </div>

                </li>
            </ul>
        </div>
    </div>
</div>
<!--- Header -->

<!-- Common Overlay -->
<div class="cmn-overlay"></div>
<!-- Common Overlay -->

<!-- Modal -->
<div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div id="order-details-modal-body">

            </div>
        </div>
    </div>
</div>

@section('script')
    <script type="text/javascript">
        function show_order_details(order_id) {
            $('#order-details-modal-body').html(null);

            if (!$('#modal-size').hasClass('modal-lg')) {
                $('#modal-size').addClass('modal-lg');
            }

            $.post('{{ route('orders.details') }}', {
                _token: AIZ.data.csrf,
                order_id: order_id
            }, function(data) {
                $('#order-details-modal-body').html(data);
                $('#order_details').modal();
                $('.c-preloader').hide();
                AIZ.plugins.bootstrapSelect('refresh');
            });
        }
    </script>
@endsection
