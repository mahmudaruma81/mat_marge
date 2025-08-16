@extends('frontend.layouts.app')

@section('content')
    <style>
        #section_featured .slick-slider .slick-list {
            background: #fff;
        }

        #section_featured .slick-slider .slick-list .slick-slide,
        #section_best_selling .slick-slider .slick-list .slick-slide,
        #section_newest .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }

        .hov-animate-outline:hover::before,
        .hov-animate-outline:hover::after {
            width: calc(100% - 2px);
        }

        .ecom-banner .shuffle-img {
            object-fit: cover;
        }

        .quick-adding {
            position: absolute;
            transition: all 0.6s;
            right: -60px;
            top: 8px;
            display: grid;
            gap: 5px;
        }
        .quick-adding .quick-cart {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid var(--soft-light);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s;
        }
        .quick-adding .quick-cart i {
            color: var(--n500);
            transition: all 0.4s;
        }
        /* .quick-adding .quick-cart:hover {
            background: var(--p1);
        } */
        .quick-adding .quick-cart:hover i {
            color: var(--n0);
        }
        .product-card:hover .quick-adding {
            right: 8px;
        }

        @media (max-width: 575px) {
            #section_featured .slick-slider .slick-list .slick-slide {
                margin-bottom: -4px;
            }
            .index-other-img {
                height: 160px;
            }
        }

        @media (min-width: 576px) {
            .index-other-img {
                height: 240px;
            }
        }

        @media (min-width: 768px) {
            .ecom-banner .shuffle-img {
                height: 130px;
            }
            .index-one-img {
                height: 200px;
            }
            .index-other-img {
                height: 96px;
            }
        }

        @media (min-width: 992px) {
            .ecom-banner .shuffle-img {
                height: 200px;
            }
            .index-one-img {
                height: 278px;
            }
            .index-other-img {
                height: 135px;
            }
            .aiz-count-down-box-div {
                position: absolute;
                top: 70%;
                left: 50%;
                -webkit-transform: translate(-50%, -50%);
                transform: translate(-50%, -50%);
            }
        }
        @media (min-width: 1200px) {
            .index-one-img {
                height: 328px;
            }
            .index-other-img {
                height: 160px;
            }
        }
    </style>

    @php
        $lang = get_system_language()->code;
        $cart_added = [];
    @endphp

    <main class="ecom-main-content">

        <!-- Banner -->
        @php
            $decoded_slider_images = json_decode(get_setting('home_slider_images', null, $lang), true);
            $sliders = get_slider_images($decoded_slider_images);
            $home_slider_links = get_setting('home_slider_links', null, $lang);
        @endphp
        @if (get_setting('home_slider_images', null, $lang) != null)
            <div class="ecom-banner">
                <div class="container">
                    <div class="row g-2">
                        @foreach ($sliders as $key => $slider)
                            <div
                                class="{{ $key == 0 || $key == 1 ? 'col-md-6' : ($key == 2 || $key == 4 ? 'col-md-4 col-lg-3' : 'col-md-4 col-lg-6') }}">
                                <a href="{{ isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '' }}"
                                    class="d-block hov-scale-img overflow-hidden h-lg-200px h-xl-260px">
                                    <img src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ env('APP_NAME') }}" class="has-transition {{ $key >= 2 ? 'shuffle-img w-100' : 'img-fit  h-100' }}">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Shop By Categories -->
        @if ((count($featured_categories) > 0) && (get_setting('home_featured_categories_section') == 1))
            <div class="ecom-categories py-8">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="sec-heading text-center">
                                <p>{{ translate('Our Categories') }}</p>
                                <h2>{{ translate('Shop By Categories') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach ($featured_categories->take(3) as $index => $category)
                            <div class="col-md-4">
                                <div class="cat-card p-3">
                                    <h5>{{ $category->getTranslation('name') }}</h5>
                                    @if ($index == 1)
                                        <a href="{{ route('products.category', $category->slug) }}" class="index-one-img d-block w-100 hov-scale-img overflow-hidden my-3">
                                            <img class="img-fit h-100 has-transition"
                                                src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                alt="Kitchen" style="object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="my-3">
                                            <div class="row g-2">
                                                @foreach ($category->products->take(4) as $product)
                                                    <div class="col-6">
                                                        <a href="{{ route('product', $product->slug) }}" class="index-other-img d-block w-100 hov-scale-img overflow-hidden">
                                                            <img src="{{ get_image($product->thumbnail) }}" class="img-fit h-100 has-transition"
                                                                alt="{{ $product->getTranslation('name') }}">
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    <a href="{{ route('products.category', $category->slug) }}"
                                        class="more-btn">{{ translate('See More') }} <i
                                            class="las la-arrow-right fs-24 mb-1"></i></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Deals Products -->
        @php
            $todays_deal_banner = get_setting('todays_deal_banner', null, $lang);
            $todays_deal_banner_small = get_setting('todays_deal_banner_small', null, $lang);
            $todays_deal_products = Cache::rememberForever('todays_deal_products', function () {
                return filter_products(\App\Models\Product::with('thumbnail')->where('todays_deal', '1'))->get();
            });
        @endphp
        @if((count($todays_deal_products) > 0) && (get_setting('home_todays_deal_section') == 1))
            <div class="ecom-deals-products pt-5 pb-0" id="ecom-deals-products">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-baseline justify-content-between">
                                <!-- Title -->
                                <div class="sec-heading">
                                    <p class="text-white">{{ translate('Limited-Time Deals') }}</p>
                                    <h2 class="text-white">{{ translate('Today’s Deals') }}</h2>
                                </div>
                                <!-- Links -->
                                <div class="d-flex">
                                    <a type="button" class="arrow-prev slide-arrow link-disable text-white bg-primary mr-2 p-1" onclick="clickToSlide('slick-prev','ecom-deals-products')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                                    <a type="button" class="arrow-next slide-arrow text-white bg-primary ml-2 p-1" onclick="clickToSlide('slick-next','ecom-deals-products')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="product-slider">
                            <div class="aiz-carousel sm-gutters-16 arrow-none shadow-none" data-items="5" data-xxl-items="5" data-xl-items="4" data-lg-items="4"  data-md-items="2.5" data-sm-items="1.5" data-xs-items="1" data-arrows='true' data-infinite='false'>
                                @foreach ($todays_deal_products as $key => $product)
                                <div class="carousel-box position-relative has-transition shadow-none">
                                    <div class="product-card position-relative overflow-hidden shadow-none bg-transparent p-0 mb-0">
                                        <a href="{{ route('product', $product->slug) }}" class="d-block hov-scale-img overflow-hidden">
                                            <div class="product-image mb-3 h-230px h-lg-250px w-100 overflow-hidden">
                                                <img src="{{ get_image($product->thumbnail) }}" alt="Table" class="img-fit h-100 has-transition">
                                            </div>
                                            <div class="quick-adding">
                                                <a href="javascript:void(0)" class="quick-cart" onclick="addToWishList({{ $product->id }})"
                                                    data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" data-placement="left">
                                                    <i class="lar la-heart"></i>
                                                </a>
                                                <a href="{{ route('product', $product->slug) }}" class="quick-cart" data-toggle="tooltip"
                                                    data-title="{{ translate('View') }}" data-placement="left">
                                                    <i class="lar la-eye"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="quick-cart" onclick="addToCompare({{ $product->id }})"
                                                    data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" data-placement="left">
                                                    <i class="las la-exchange-alt"></i>
                                                </a>
                                                @if (
                                                    $product->auction_product == 1 &&
                                                        $product->auction_start_date <= strtotime('now') &&
                                                        $product->auction_end_date >= strtotime('now'))
                                                    <!-- Place Bid -->
                                                    @php
                                                        $cart_added = [];
                                                        $carts = get_user_cart();
                                                        if (count($carts) > 0) {
                                                            $cart_added = $carts->pluck('product_id')->toArray();
                                                        }
                                                        $highest_bid = $product->bids->max('amount');
                                                        $min_bid_amount = $highest_bid != null ? $highest_bid + 1 : $product->starting_bid;
                                                    @endphp
                                                    <a href="javascript:void(0)" onclick="bid_single_modal({{ $product->id }}, {{ $min_bid_amount }})"
                                                        class="quick-cart" data-toggle="tooltip" data-title="{{ translate('Bid') }}" data-placement="left">
                                                        <i class="las la-gavel"></i>
                                                    </a>
                                                @else
                                                    <a href="javascript:void(0)" onclick="showAddToCartModal({{ $product->id }})" class="quick-cart"
                                                        data-toggle="tooltip" data-title="{{ translate('Add to Cart') }}" data-placement="left">
                                                        <i class="las la-shopping-cart"></i>
                                                    </a>
                                                @endif

                                            </div>
                                            <div class="product-info">
                                                <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 h-25px">
                                                    @if (discount_in_percentage($product) > 0)
                                                        <span class="tag h-25px">{{ discount_in_percentage($product) }}%
                                                            Off</span>
                                                    @endif
                                                    <p class="category text-white">{{ translate('Limited-Time Deal') }}</p>
                                                </div>
                                                <p class="price text-white mt-3">{{ home_discounted_base_price($product) }}
                                                    @if (home_base_price($product) != home_discounted_base_price($product))
                                                        <del>{{ home_base_price($product) }}</del>
                                                    @endif
                                                </p>
                                                <a href="{{ route('product', $product->slug) }}"
                                                    class="title text-white mt-2 mb-3">{{ $product->getTranslation('name') }}</a>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Best Selling Products -->
        @php
            $best_selling_products = get_best_selling_products(20);
        @endphp
        @if (get_setting('best_selling') == 1 && count($best_selling_products) > 0)
            <div class="ecom-best-products pt-5 pb-8" id="ecom-best-products">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-baseline justify-content-between">
                                <!-- Title -->
                                <div class="sec-heading">
                                    <p>{{ translate('Trending Products') }}</p>
                                    <h2>{{ translate('Best Selling Products') }}</h2>
                                </div>
                                <!-- Links -->
                                <div class="d-flex">
                                    <a type="button" class="arrow-prev slide-arrow link-disable text-white bg-primary mr-2 p-1" onclick="clickToSlide('slick-prev','ecom-best-products')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                                    <a type="button" class="arrow-next slide-arrow text-white bg-primary ml-2 p-1" onclick="clickToSlide('slick-next','ecom-best-products')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="product-slider">
                            <div class="aiz-carousel sm-gutters-16 arrow-none shadow-none" data-items="5" data-xxl-items="5" data-xl-items="4" data-lg-items="4"  data-md-items="2.5" data-sm-items="1.5" data-xs-items="1" data-arrows='true' data-infinite='false'>
                                @foreach ($best_selling_products as $key => $product)
                                <div class="carousel-box position-relative has-transition shadow-none">
                                    @include('frontend.matendes_classic.partials.product_box', [
                                        'product' => $product,
                                    ])
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Promotion Banner -->
        @php
            $homeBanner1Images = get_setting('home_banner1_images', null, $lang);
            $banner_1_imags = json_decode($homeBanner1Images);
            $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
            $home_banner1_links = get_setting('home_banner1_links', null, $lang);
        @endphp
        @if ($homeBanner1Images != null)
            <div class="ecom-promo pb-8">
                <div class="container">
                    <div class="row g-2">
                        @foreach (array_slice($banner_1_imags, 0, 2) as $key => $value)
                            <div class="col-md-6">
                                <a class="d-block hov-scale-img overflow-hidden"
                                    href="{{ isset(json_decode($home_banner1_links, true)[$key]) ? json_decode($home_banner1_links, true)[$key] : '' }}">
                                    <img src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }}" class="img-fit h-100 has-transition">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Store products  -->
        @if(get_setting('store_products_section') == 1)
        @php
            $seller_ids = array_slice(verified_sellers_id(), 0, 3);
            $shops = \App\Models\Shop::whereIn('user_id', $seller_ids)->get();
        @endphp
        <div class="ecom-categories pb-8">
            <div class="container">
                <div class="row g-2">
                    @foreach ($shops as $key => $shop)
                        <div class="col-md-4">
                            <div class="cat-card p-3">
                                <h5>{{ $shop->name }}</h5>
                                <div class="my-3">
                                    <div class="row gfa-2">
                                        @foreach ($shop->user->products->take(4) as $product)
                                            <div class="col-6">
                                                <a href="{{ route('product', $product->slug) }}" class="index-other-img d-block w-100 hov-scale-img overflow-hidden">
                                                    <img src="{{ get_image($product->thumbnail) }}" class="img-fit h-100 has-transition"
                                                        alt="{{ $product->name }}">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <a href="{{ route('shop.visit', $shop->slug) }}"
                                    class="more-btn">{{ translate('See More ') }}<i
                                        class="las la-arrow-right fs-24 mb-1"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Promotion Banner 2-->
        @php
            $homeBanner3Images = get_setting('home_banner3_images', null, $lang);
            $banner_3_imags = json_decode($homeBanner3Images);
            $data_md = count($banner_3_imags) >= 2 ? 2 : 1;
            $home_banner3_links = get_setting('home_banner3_links', null, $lang);
        @endphp
        @if ($homeBanner3Images != null)
            <div class="ecom-promo pb-8">
                <div class="container">
                    <div class="row g-2">
                        @foreach ($banner_3_imags as $key => $value)
                            <div class="col-md-4">
                                <a class="d-block hov-scale-img overflow-hidden"
                                    href="{{ isset(json_decode($home_banner3_links, true)[$key]) ? json_decode($home_banner3_links, true)[$key] : '' }}">
                                    <img src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }}" class="img-fit h-100 has-transition">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif


        <!-- Category Wise Products -->
        @if ((get_setting('home_categories') != null) && (get_setting('home_category_products_section') == 1))
            @php
                $home_categories = json_decode(get_setting('home_categories'));
                $categories = get_category($home_categories);
            @endphp
            @foreach ($categories as $category_key => $category)
                @php
                    $category_name = $category->getTranslation('name');
                @endphp
                <div class="ecom-toys">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="sec-heading">
                                    <p>{{ translate('Category Products') }}</p>
                                    <h2>{{ $category_name }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 d-none d-lg-block">
                                <div class="overflow-hidden" style="height: calc(100% - 40px);">
                                    <img src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ $category_name }}" class="img-fit h-100">
                                </div>
                            </div>
                            <div class="col-12 col-lg-9">
                                <div class="product-slider">
                                    <div class="aiz-carousel sm-gutters-16 arrow-none shadow-none" data-items="4" data-xxl-items="4" data-xl-items="3" data-lg-items="2.5"  data-md-items="2" data-sm-items="1.5" data-xs-items="1" data-arrows='true' data-infinite='false'>
                                        @foreach (get_cached_products($category->id) as $product_key => $product)
                                        <div class="carousel-box position-relative has-transition shadow-none">
                                            @include('frontend.matendes_classic.partials.product_box', [
                                                'product' => $product,
                                            ])
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <!-- Offers -->
        @php
            $flash_deals = get_active_flash_deals()->take(3);
        @endphp
        @if (($flash_deals != null) && (get_setting('home_flash_deals_section') == 1))
            <div class="ecom-offers pb-8">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="sec-heading">
                                <h2>{{ translate('Flash Deals') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 g-sm-4">
                        @foreach ($flash_deals as $key => $flash_deal)
                            <div class="col-sm-6 col-md-4">
                                <div class="offer-card">
                                    <div class="offer-image">
                                        <a href="{{ route('flash-deal-details', $flash_deal->slug) }}" class="d-block hov-scale-img overflow-hidden">
                                            <img src="{{ uploaded_asset($flash_deal->banner) }}" alt="Bags" class="has-transition">
                                        </a>
                                    </div>
                                    <div class="offer-info text-center">
                                        {{-- <a href="#" class="ecom-btn secondary-btn">Free Delivery</a> --}}
                                        <a href="{{ route('flash-deal-details', $flash_deal->slug) }}" class="title">{{ $flash_deal->title }}</a>
                                        <div class="times">
                                            <span><img
                                                    src="{{ matendes_classic_static_asset('images/icons/calendar.svg') }}"
                                                    alt="calendar">
                                                {{ \Carbon\Carbon::createFromTimestamp($flash_deal->end_date)->format('F d, Y') }}</span>
                                            <span class="ms-lg-3"><img
                                                    src="{{ matendes_classic_static_asset('images/icons/time.svg') }}"
                                                    alt="time">
                                                {{ \Carbon\Carbon::createFromTimestamp($flash_deal->end_date)->format('h:ia') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
            </div>
        @endif


        <!-- Top Sellers -->
        @if ((get_setting('vendor_system_activation') == 1) && (get_setting('home_top_sellers_section') == 1))
            @php
                $best_selers = get_best_sellers(3);
            @endphp

            @if (count($best_selers) > 0)
                <!-- Top Sellers -->
                <div class="ecom-best-products pb-8">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="sec-heading mt-4 d-flex align-items-center justify-content-between">
                                    <h2>{{ translate('Top Sellers') }}</h2>
                                    <a class="text-blue fs-13 fs-md-14 fw-700 hov-text-primary animate-underline-primary"
                                        href="{{ route('sellers') }}">{{ translate('View All Sellers') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="brand-slider">
                                @php
                                @endphp
                                <div class="aiz-carousel sm-gutters-16 arrow-inactive-none arrow-x-0 shadow-none" data-items="5" data-xxl-items="5" data-xl-items="4" data-lg-items="4"  data-md-items="2.5" data-sm-items="1.5" data-xs-items="1" data-arrows='true' data-infinite='false'>
                                    @foreach ($best_selers as $key => $seller)
                                        @if ($seller->user != null)
                                            <div class="carousel-box position-relative has-transition shadow-none">
                                                <div class="brand-card position-relative overflow-hidden shadow-none py-3">
                                                    <div class="brand-image p-4">
                                                        <a href="{{ route('shop.visit', $seller->slug) }}"><img
                                                                src="{{ uploaded_asset($seller->logo) }}"
                                                                alt="{{ $seller->name }}"></a>
                                                    </div>
                                                    <div class="brand-info text-center">
                                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                                            class="name">{{ $seller->name }}</a>
                                                        <div class="ratings">
                                                            <span><i class="las la-star"></i></span>
                                                            <span><i class="las la-star"></i></span>
                                                            <span><i class="las la-star"></i></span>
                                                            <span><i class="las la-star"></i></span>
                                                            <span><i class="las la-star"></i></span>

                                                            <span>[{{ $seller->num_of_reviews }}
                                                                {{ translate('Reviews') }}]</span>
                                                        </div>

                                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                                            class="more-btn">{{ translate('Visit Store') }}<i
                                                                class="las la-arrow-right fs-24 mb-1"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </main>

@endsection
