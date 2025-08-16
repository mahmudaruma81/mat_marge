@extends('frontend.layouts.app')

@section('content')
    <style>
        .aiz-carousel .slick-arrow {
            background: #F2F4F5;
        }
        .home-slider {
            max-width: 100% !important;
        }
        .home-slider .slick-slider .slick-list {
            position: relative;
        }
        .home-slider .slick-slider .slick-list::before {
            position: absolute;
            content: '';
            height: 100%;
            width: 100%;
            left: 0;
            top: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(0deg,rgba(255, 255, 255, 1) 0%, rgba(0, 0, 0, 0.10) 100%);
            z-index: 1;
        }
        .home-slider .aiz-carousel .slick-arrow {
            top: 30%;
            transform: translateY(-30%);
            -webkit-transform: translateY(-30%);
        }
        .featured-categories{
            margin-top: 1rem;
        }

        @media (min-width: 768px){
            .featured-categories{
                margin-top: -200px;
            }
        }

    </style>

    @php
        $lang = get_system_language()->code;
        $decoded_slider_images = json_decode(get_setting('home_slider_images', null, $lang), true);
        $sliders = get_slider_images($decoded_slider_images);
        $ads = App\Models\Ad::isActiveApproved()
                    ->whereDate('starts_at', '<=', now()->toDateString())
                    ->where(function ($query) {
                        $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', now()->toDateString());
                    })
                    ->get()->shuffle()->take(3);
    @endphp

    <!-- Sliders -->
    @if(count($sliders) > 0)
    <section class="home-slider mb-3">
        @php
            $home_slider_links = get_setting('home_slider_links', null, $lang);
        @endphp
        <div class="aiz-carousel overflow-hidden" data-autoplay="true" data-infinite="true" data-arrows="true">
            @foreach ($sliders as $key => $slider)
            <div class="carousel-box">
                <a class="d-block h-lg-400px h-xl-450px overflow-hidden" href="{{ isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '' }}">
                    <img
                        class="d-block mw-100 img-fit h-100"
                        src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                        alt="{{ env('APP_NAME')}} promo"
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';"
                    >
                </a>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Featured Categories -->
    @if ((count($featured_categories) > 0) && (get_setting('home_featured_categories_section') == 1))
        <section class="featured-categories mb-3 mb-md-4">
            <div class="container">
                <div class="aiz-carousel sm-gutters-5 arrow-inactive-none arrow-x-0" data-items="4" data-xxl-items="4" data-xl-items="3" data-lg-items="3"  data-md-items="2"
                    data-sm-items="1.5" data-xs-items="1" data-arrows='true' data-infinite='false'>
                    @foreach ($featured_categories->toQuery()->inRandomOrder()->get() as $key => $category)
                    @php
                        $category_name = $category->getTranslation('name');
                    @endphp
                    <div class="mb-0 px-sm-5px">
                        <div class="bg-white rounded-2 p-3 h-100">
                            <p class="mb-2 fs-16 fw-600 text-truncate-2 px-2">
                                <a class="text-reset hov-text-primary" title="{{ $category_name }}"
                                    href="{{ route('products.category', $category->slug) }}"
                                    style="width: max-content;">
                                    {{ $category_name }}
                                </a>
                                <div class="row gutters-5">
                                    @foreach ($category->childrenCategories->take(4) as $key => $childcategory)
                                    @php
                                        $childcategory_name = $childcategory->getTranslation('name');
                                    @endphp
                                    <div class="col-6 mt-3">
                                        <div class="overflow-hidden mb-2">
                                            <a class="d-block w-100 h-150px overflow-hidden hov-scale-img border" href="{{ route('products.category', $childcategory->slug) }}">
                                                <img src="{{ isset($childcategory->bannerImage->file_name) ? my_asset($childcategory->bannerImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                    class="lazyload img-fit h-100 mx-auto has-transition"
                                                    alt="{{ $childcategory_name }}">
                                            </a>
                                        </div>
                                        <p class="mb-0 fs-14 fw-400 text-center text-truncate-1 px-2">
                                            <a class="text-reset hov-text-primary" title="{{ $childcategory_name }}"
                                                href="{{ route('products.category', $childcategory->slug) }}"
                                                style="width: max-content;">
                                                {{ $childcategory_name }}
                                            </a>
                                        </p>
                                    </div>
                                    @endforeach
                                </div>
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ads 1 -->
    @if(count($ads) > 0)
    <section class="mt-3 mt-md-4 mb-3 mb-md-4">
        <div class="container">
            <div class="p-md-3 rounded-3 overflow-hidden bg-light shadow-md has-transition hov-shadow-lg hov-scale-img">
                <div class="row align-items-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="h-200px w-100 rounded-2 overflow-hidden mb-3 mb-md-0">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                data-src="{{ uploaded_asset($ads[0]->banner) }}" alt="{{ env('APP_NAME') }} promo"
                                class="img-fit lazyload h-100 has-transition"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4 class="fs-15 fw-600 text-truncate-1 px-3 mb-2">{{ $ads[0]->name }}</h4>
                        <p class="fs-12 px-3 mb-4">{{ $ads[0]->description }}</p>
                        <div class="d-lg-none px-3 mb-4 mb-md-0">
                            <a href="{{ route('ads-details', encrypt($ads[0]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                    <div class="col d-none d-lg-block">
                        <div class="text-md-right">
                            <a href="{{ route('ads-details', encrypt($ads[0]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Flash Deal -->
    @php
        $flash_deal = get_featured_flash_deal();
    @endphp
    @if (($flash_deal != null) && (get_setting('home_flash_deals_section') == 1))
        <section class="mt-3 mt-md-4 mb-3 mb-md-4" id="flash_deal">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">{{ translate('Limited Deals') }}</h3>
                    <!-- Link -->
                    <a class="fs-13 fs-md-14 fw-700 text-primary animate-underline-primary"
                            href="{{ route('flash-deals') }}">{{ translate('See All Deals') }}</a>
                </div>
                <div class="row gutters-5 align-items-center">
                    <!-- Flash Deals Baner -->
                    <div class="col-auto">
                        <div class="h-210px h-md-240px h-lg-300px w-160px w-sm-180px w-md-220px w-lg-280px rounded-2 overflow-hidden bg-white">
                            <div class="h-100 d-flex flex-column align-items-center justify-content-center">
                                <!-- Title -->
                                <h4 class="fs-14 fs-md-18">{{ $flash_deal->title }}</h4>
                                <h5 class="text-warning fs-14 mb-4">{{ translate("Don't Miss Out!") }}</h5>
                                <p class="text-gray fs-14 fw-500 mb-1">{{ translate('Sale Ends in') }}</p>
                                <!-- Countdown -->
                                <div class="mb-4">
                                    <div class="aiz-count-down align-items-center" data-date="{{ date('Y/m/d H:i:s', $flash_deal->end_date) }}"></div>
                                </div>
                                <!-- See All Products -->
                                <a class="fs-13 fs-md-14 fw-700 btn btn-secondary-base px-4"
                                    href="{{ route('flash-deal-details', $flash_deal->slug) }}">{{ translate('See All Products') }}</a>
                            </div>
                        </div>
                    </div>

                    <!-- Flash Deals Products -->
                    <div class="col">
                        @php
                            $flash_deal_products = get_flash_deal_products($flash_deal->id);
                        @endphp
                        <div class="py-md-1 px-2 h-210px h-md-240px h-lg-300px rounded-2 overflow-hidden bg-white">
                            <div class="aiz-carousel gutters-16 arrow-inactive-none arrow-x-10"
                                data-items="5" data-xxl-items="5" data-xl-items="4" data-lg-items="3" data-md-items="2.5"
                                data-sm-items="2" data-xs-items="1" data-arrows="true" data-dots="false">
                                @foreach ($flash_deal_products as $key => $flash_deal_product)
                                    <div class="carousel-box position-relative has-transition hov-shadow-out">
                                        @if ($flash_deal_product->product != null && $flash_deal_product->product->published != 0)
                                            @php
                                                $product_url = route('product', $flash_deal_product->product->slug);
                                                if ($flash_deal_product->product->auction_product == 1) {
                                                    $product_url = route('auction-product', $flash_deal_product->product->slug);
                                                }
                                            @endphp
                                            <div
                                                class="aiz-card-box h-200px h-md-240px h-lg-280px flash-deal-item position-relative hov-scale-img">
                                                <a href="{{ $product_url }}"
                                                    class="d-block overflow-hidden"
                                                    title="{{ $flash_deal_product->product->getTranslation('name') }}">
                                                    <!-- Image -->
                                                    <img src="{{ get_image($flash_deal_product->product->thumbnail) }}"
                                                        class="lazyload h-100px h-md-120px h-lg-170px mw-100 mx-auto has-transition rounded-2"
                                                        alt="{{ $flash_deal_product->product->getTranslation('name') }}">
                                                    <!-- Product name -->
                                                    <h3 class="fs-14 fw-400 text-truncate-2 lh-1-2 mb-0 h-35px pt-1 px-1 mt-1">
                                                        <a href="{{ $product_url }}" class="d-block text-reset hov-text-primary"
                                                            title="{{ $flash_deal_product->product->getTranslation('name') }}">{{ $flash_deal_product->product->getTranslation('name') }}</a>
                                                    </h3>
                                                    <!-- reviews -->
                                                    <div class="w-100 w-sm-auto d-flex flex-wrap align-items-center mt-1">
                                                        @php
                                                            $total_reviews = 0;
                                                            $total_reviews += $flash_deal_product->product->reviews->where('status', 1)->count();
                                                        @endphp
                                                        <span class="rating rating-sm">
                                                            {{ renderStarRating($flash_deal_product->product->rating) }}
                                                        </span>
                                                        <span class="ml-1 fs-12">({{ $total_reviews }})</span>
                                                    </div>
                                                    <!-- Price -->
                                                    <h4 class="fs-14 d-flex mt-3">
                                                        @if ($flash_deal_product->auction_product == 0)
                                                            <!-- price -->
                                                            <span class="fw-700 text-primary">{{ home_discounted_base_price($flash_deal_product->product) }}</span>
                                                            <!-- Previous price -->
                                                            @if (home_base_price($flash_deal_product->product) != home_discounted_base_price($flash_deal_product->product))
                                                                <del class="fw-400 text-secondary ml-2">{{ home_base_price($flash_deal_product->product) }}</del>
                                                            @endif
                                                        @endif
                                                    </h4>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Banner Section 1 -->
    @php $homeBanner1Images = get_setting('home_banner1_images', null, $lang);   @endphp
    @if ($homeBanner1Images != null)
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                @php
                    $banner_1_imags = json_decode($homeBanner1Images);
                    $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
                    $home_banner1_links = get_setting('home_banner1_links', null, $lang);
                @endphp
                <div class="aiz-carousel gutters-5 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_1_imags) }}" data-xxl-items="{{ count($banner_1_imags) }}"
                    data-xl-items="{{ count($banner_1_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_1_imags as $key => $value)
                        <div class="carousel-box overflow-hidden">
                            <a href="{{ isset(json_decode($home_banner1_links, true)[$key]) ? json_decode($home_banner1_links, true)[$key] : '' }}"
                                class="d-block text-reset rounded-2 hov-scale-img overflow-hidden" style="border-radius: 6px;">
                                <img src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fluid lazyload w-100 has-transition">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Promoted Products -->
    @if((count(get_promoted_products()) > 0) && (get_setting('home_promoted_products_section') == 1))
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Promoted Products') }}</span>
                    </h3>
                </div>
                <!-- Products Section -->
                <div class="px-sm-3 bg-white rounded-3">
                    <div class="aiz-carousel sm-gutters-16 arrow-inactive-none arrow-x-0" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3"
                        data-sm-items="2" data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                        @foreach (get_promoted_products() as $key => $product)
                        <div class="carousel-box position-relative px-3 has-transition hov-shadow-out">
                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Banner Section 2 -->
    @if (get_setting('home_banner2_images', null, $lang) != null)
        @php
            $banner_2_imags = array_slice(json_decode(get_setting('home_banner2_images', null, $lang)), 0, 4);
            $home_banner2_links = get_setting('home_banner2_links', null, $lang);
        @endphp
        @php
            $home_banner2_links = get_setting('home_banner2_links', null, $lang);

            $banner_2_imags = array_slice(json_decode(get_setting('home_banner2_images', null, $lang)), 0, 4);
            $banner_2_imags_count = count($banner_2_imags);
            $col_val = 'col-lg-12';
            if (in_array($banner_2_imags_count, [2,4])) {
                $col_val = 'col-lg-6';
            }
            if ($banner_2_imags_count == 3) {
                $col_val = 'col-lg-4';
            }
        @endphp
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Exclusive Offers') }}</span>
                    </h3>
                </div>
                <div class="row gutters-5">
                    @if(isset($banner_2_imags[0]))
                        <div class="{{ $col_val }}">
                            <a href="{{ isset(json_decode($home_banner2_links, true)[0]) ? json_decode($home_banner2_links, true)[0] : '' }}"
                                class="d-block h-md-310px h-lg-450px h-xl-370px overflow-hidden hov-scale-img home-category-banner mb-3 mb-lg-0" style="border-radius: 6px;">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($banner_2_imags[0]) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fit lazyload h-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                        </div>
                    @endif
                    @if (in_array($banner_2_imags_count, [2,3]))
                        <div class="{{ $col_val }}">
                            <a href="{{ isset(json_decode($home_banner2_links, true)[1]) ? json_decode($home_banner2_links, true)[1] : '' }}"
                                class="d-block h-md-310px h-lg-450px h-xl-370px overflow-hidden hov-scale-img home-category-banner mb-3 mb-lg-0" style="border-radius: 6px;">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($banner_2_imags[1]) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fit lazyload h-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                        </div>
                        <div class="{{ $col_val }}">
                            <a href="{{ isset(json_decode($home_banner2_links, true)[2]) ? json_decode($home_banner2_links, true)[2] : '' }}"
                                class="d-block h-md-310px h-lg-450px h-xl-370px overflow-hidden hov-scale-img home-category-banner mb-3 mb-lg-0" style="border-radius: 6px;">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($banner_2_imags[3]) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fit lazyload h-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                        </div>
                    @elseif ($banner_2_imags_count == 4)
                        <div class="col-lg-6">
                            @if(isset($banner_2_imags[1]) && isset($banner_2_imags[2]))
                                <div class="row gutters-5 pt-10px pt-lg-0">
                                    <div class="col-6">
                                        <a href="{{ isset(json_decode($home_banner2_links, true)[1]) ? json_decode($home_banner2_links, true)[1] : '' }}"
                                            class="d-block h-150px h-md-220px h-xl-180px overflow-hidden hov-scale-img home-category-banner" style="border-radius: 6px;">
                                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                                data-src="{{ uploaded_asset($banner_2_imags[1]) }}" alt="{{ env('APP_NAME') }} promo"
                                                class="img-fit lazyload h-100 has-transition"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ isset(json_decode($home_banner2_links, true)[2]) ? json_decode($home_banner2_links, true)[2] : '' }}"
                                            class="d-block h-150px h-md-220px h-xl-180px overflow-hidden hov-scale-img home-category-banner" style="border-radius: 6px;">
                                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                                data-src="{{ uploaded_asset($banner_2_imags[2]) }}" alt="{{ env('APP_NAME') }} promo"
                                                class="img-fit lazyload h-100 has-transition"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                        </a>
                                    </div>
                                </div>
                            @endif
                            @if(isset($banner_2_imags[3]))
                                <div class="w-100 pt-10px">
                                    <a href="{{ isset(json_decode($home_banner2_links, true)[3]) ? json_decode($home_banner2_links, true)[3] : '' }}"
                                        class="d-block h-150px h-md-220px h-xl-180px overflow-hidden hov-scale-img home-category-banner" style="border-radius: 6px;">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ uploaded_asset($banner_2_imags[3]) }}" alt="{{ env('APP_NAME') }} promo"
                                            class="img-fit lazyload h-100 has-transition"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- ads 2 -->
    @if(count($ads) > 1)
    <section class="mt-3 mt-md-4 mb-3 mb-md-4">
        <div class="container">
            <div class="p-md-3 rounded-md-3 overflow-hidden bg-light shadow-md has-transition hov-shadow-lg hov-scale-img">
                <div class="row align-items-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="h-200px w-100 rounded-2 overflow-hidden mb-3 mb-md-0">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                data-src="{{ uploaded_asset($ads[1]->banner) }}" alt="{{ env('APP_NAME') }} promo"
                                class="img-fit lazyload h-100 has-transition"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4 class="fs-15 fw-600 text-truncate-1 px-3 mb-2">{{ $ads[1]->name }}</h4>
                        <p class="fs-12 px-3 mb-4">{{ $ads[1]->description }}</p>
                        <div class="d-lg-none px-3 mb-4 mb-md-0">
                            <a href="{{ route('ads-details', encrypt($ads[1]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                    <div class="col d-none d-lg-block">
                        <div class="text-md-right">
                            <a href="{{ route('ads-details', encrypt($ads[1]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Today's deal -->
    @php
        $todays_deal_products = filter_products(App\Models\Product::where('todays_deal', '1'))->orderBy('id', 'desc')->get();
    @endphp
    @if((count($todays_deal_products) > 0) && (get_setting('home_todays_deal_section') == 1))
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Todays Hot Deals') }}</span>
                    </h3>
                    <!-- Link -->
                    <a class="fs-13 fs-md-14 fw-700 text-primary animate-underline-primary"
                            href="{{ route('todays-deal') }}">{{ translate('See All') }}</a>
                </div>
                <!-- Products Section -->
                <div class="px-sm-3 bg-white rounded-3">
                    <div class="aiz-carousel sm-gutters-16 arrow-inactive-none arrow-x-0" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3"
                        data-sm-items="2" data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                        @foreach ($todays_deal_products as $key => $product)
                        <div class="carousel-box position-relative px-3 has-transition hov-shadow-out">
                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Cupon -->
    @if ((get_setting('coupon_system') == 1) && (get_setting('home_coupon_section') == 1))
        @php
            $cupon_text_color = (get_setting('cupon_text_color') != null) ? 'text-'.get_setting('cupon_text_color') : 'text-dark';
        @endphp
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                <div class="rounded-3 overflow-hidden" style="background-color: {{ get_setting('cupon_background_color', '#fff9ed') }}">
                    <div class="p-3 p-lg-4">
                        <div class="row align-items-center">
                            <div class="col-lg-4 d-none d-lg-block">
                                <div class="h-120px mw-100 rounded-2 overflow-hidden">
                                    <img class="h-100 img-fit" src="{{ uploaded_asset(get_setting('coupon_background_image', null, $lang)) }}"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';"
                                    alt="{{ env('APP_NAME') }} promo">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="text-center text-lg-left">
                                    <h5 class="fs-16 fs-md-18 fw-700 mb-2 {{ $cupon_text_color }}">{{ translate(get_setting('cupon_title')) }}</h5>
                                    <h5 class="fs-12 fw-400 mb-0 {{ $cupon_text_color }}">{{ translate(get_setting('cupon_subtitle')) }}</h5>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="pt-3 pt-lg-0 text-center text-lg-right">
                                    <a href="{{ route('coupons.all') }}" class="btn btn-dark btn-sm rounded-2 fs-14 px-3">{{ translate('View All') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Top Sellers -->
    @if ((get_setting('vendor_system_activation') == 1) && (get_setting('home_top_sellers_section') == 1))
        @php
            $best_selers = get_top_seller_objects(6);
            $sellers_section_bg = get_setting('sellers_section_bg_color');
        @endphp
        @if (count($best_selers) > 0)
        <section class="py-3 py-md-4" style="background: #F2F4F5;">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="pb-3">{{ translate('Top Sellers') }}</span>
                    </h3>
                    <!-- Links -->
                    <div class="d-flex">
                        <a class="fs-10 fs-md-12 fw-700 text-primary animate-underline-primary"
                            href="{{ route('sellers') }}">{{ translate('View All Sellers') }}</a>
                    </div>
                </div>
                <!-- Sellers Section -->
                <div class="aiz-carousel slick-left sm-gutters-5 arrow-x-0 arrow-inactive-none" data-items="5"
                    data-xxl-items="5" data-xl-items="4.5" data-lg-items="4" data-md-items="3" data-sm-items="2"
                    data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                    @foreach ($best_selers as $key => $seller)
                        <div class="carousel-box px-sm-5px position-relative">
                            <div class="d-flex flex-column align-items-center bg-white rounded-2 py-3 has-transition hov-shadow-out z-1">
                                <!-- Shop logo & Verification Status -->
                                <div class="position-relative">
                                    <a href="{{ route('shop.visit', $seller->slug) }}"
                                        class="d-block mx-auto size-100px size-lg-120px border overflow-hidden hov-scale-img"
                                        tabindex="0"
                                        style="border: 1px solid #e5e5e5; border-radius: 50%; box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ uploaded_asset($seller->logo) }}" alt="{{ $seller->name }}"
                                            class="img-fit h-100 lazyload has-transition"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                    <div class="absolute-top-left z-1 ml-2 mt-1 rounded-content bg-white">
                                        @if ($seller->verification_status == 1)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24.001" height="24"
                                                viewBox="0 0 24.001 24">
                                                <g id="Group_25929" data-name="Group 25929"
                                                    transform="translate(-480 -345)">
                                                    <circle id="Ellipse_637" data-name="Ellipse 637" cx="12"
                                                        cy="12" r="12" transform="translate(480 345)"
                                                        fill="#fff" />
                                                    <g id="Group_25927" data-name="Group 25927"
                                                        transform="translate(480 345)">
                                                        <path id="Union_5" data-name="Union 5"
                                                            d="M0,12A12,12,0,1,1,12,24,12,12,0,0,1,0,12Zm1.2,0A10.8,10.8,0,1,0,12,1.2,10.812,10.812,0,0,0,1.2,12Zm1.2,0A9.6,9.6,0,1,1,12,21.6,9.611,9.611,0,0,1,2.4,12Zm5.115-1.244a1.083,1.083,0,0,0,0,1.529l3.059,3.059a1.081,1.081,0,0,0,1.529,0l5.1-5.1a1.084,1.084,0,0,0,0-1.53,1.081,1.081,0,0,0-1.529,0L11.339,13.05,9.045,10.756a1.082,1.082,0,0,0-1.53,0Z"
                                                            transform="translate(0 0)" fill="#85b567" />
                                                    </g>
                                                </g>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24.001" height="24"
                                                viewBox="0 0 24.001 24">
                                                <g id="Group_25929" data-name="Group 25929"
                                                    transform="translate(-480 -345)">
                                                    <circle id="Ellipse_637" data-name="Ellipse 637" cx="12"
                                                        cy="12" r="12" transform="translate(480 345)"
                                                        fill="#fff" />
                                                    <g id="Group_25927" data-name="Group 25927"
                                                        transform="translate(480 345)">
                                                        <path id="Union_5" data-name="Union 5"
                                                            d="M0,12A12,12,0,1,1,12,24,12,12,0,0,1,0,12Zm1.2,0A10.8,10.8,0,1,0,12,1.2,10.812,10.812,0,0,0,1.2,12Zm1.2,0A9.6,9.6,0,1,1,12,21.6,9.611,9.611,0,0,1,2.4,12Zm5.115-1.244a1.083,1.083,0,0,0,0,1.529l3.059,3.059a1.081,1.081,0,0,0,1.529,0l5.1-5.1a1.084,1.084,0,0,0,0-1.53,1.081,1.081,0,0,0-1.529,0L11.339,13.05,9.045,10.756a1.082,1.082,0,0,0-1.53,0Z"
                                                            transform="translate(0 0)" fill="red" />
                                                    </g>
                                                </g>
                                            </svg>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-2 text-center">
                                    <!-- Shop name -->
                                    <h2 class="fs-14 fw-700 text-dark text-truncate-2 mb-1 mt-2 text-center">
                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                            class="text-reset hov-text-primary" tabindex="0">{{ $seller->name }}</a>
                                    </h2>
                                    <!-- Shop Rating -->
                                    <div class="rating rating-sm  text-dark mb-2">
                                        {{ renderStarRating($seller->rating) }}
                                        <span class="opacity-60 fs-14">({{ $seller->num_of_reviews }}
                                            {{ translate('Reviews') }})</span>
                                    </div>
                                    <!-- Visit Button -->
                                    <a href="{{ route('shop.visit', $seller->slug) }}" class="visit-btn text-uppercase">
                                        <span class="button-text">{{ ucfirst(translate('Visit Store')) }}</span>
                                        <span class="icon-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    @endif

    <!-- ads 3 -->
    @if(count($ads) > 2)
    <section class="mt-3 mt-md-4 mb-3 mb-md-4">
        <div class="container">
            <div class="p-md-3 rounded-3 overflow-hidden bg-light shadow-md has-transition hov-shadow-lg hov-scale-img">
                <div class="row align-items-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="h-200px w-100 rounded-2 overflow-hidden mb-3 mb-md-0">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                data-src="{{ uploaded_asset($ads[2]->banner) }}" alt="{{ env('APP_NAME') }} promo"
                                class="img-fit lazyload h-100 has-transition"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4 class="fs-15 fw-600 text-truncate-1 px-3 mb-2">{{ $ads[2]->name }}</h4>
                        <p class="fs-12 px-3 mb-4">{{ $ads[2]->description }}</p>
                        <div class="d-lg-none px-3 mb-4 mb-md-0">
                            <a href="{{ route('ads-details', encrypt($ads[2]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                    <div class="col d-none d-lg-block">
                        <div class="text-md-right">
                            <a href="{{ route('ads-details', encrypt($ads[2]->id)) }}"
                                class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                                {{ translate('See Products') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if(get_setting('home_new_products_section') == 1)
    <!-- New Products -->
    <div id="section_newest">

    </div>
    @endif

    <!-- Top Brands -->
    @if ((get_setting('top_brands') != null) && (get_setting('home_top_brands_section') == 1))
        <section class="mt-3 mt-md-4 mb-3 mb-md-4">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Top Brands') }}</span>
                    </h3>
                    <!-- Link -->
                    <a class="fs-13 fs-md-14 fw-700 text-primary animate-underline-primary"
                            href="{{ route('brands.all') }}">{{ translate('View All Brands') }}</a>
                </div>
                <!-- Brands Section -->
                @php
                    $top_brands = json_decode(get_setting('top_brands'));
                    $brands = get_brands($top_brands);
                @endphp
                <div class="aiz-carousel slick-left arrow-inactive-none arrow-x-0" data-items="9" data-xxl-items="9" data-xl-items="8"
                    data-lg-items="6" data-md-items="5" data-sm-items="3.5" data-xs-items="2.5" data-arrows="true">
                    @foreach ($brands as $key => $brand)
                        @php
                            $brand_name = $brand->getTranslation('name');
                        @endphp
                        <div class="carousel-box">
                            <div class="d-flex flex-column align-items-center overflow-hidden">
                                <div class="overflow-hidden mb-2" style="">
                                    <a class="d-block size-90px overflow-hidden hov-scale-img border" href="{{ route('products.brand', $brand->slug) }}" style="border-radius: 50%;">
                                        <img src="{{ isset($brand->brandLogo->file_name) ? my_asset($brand->brandLogo->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                            class="lazyload img-fit h-100 mx-auto has-transition"
                                            alt="{{ $brand_name }}"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    </a>
                                </div>
                                <p class="mb-0 fs-15 text-center text-truncate-2 px-2">
                                    <a class="text-reset hov-text-primary"
                                        href="{{ route('products.brand', $brand->slug) }}"
                                        style="width: max-content;">
                                        {{ $brand_name }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

