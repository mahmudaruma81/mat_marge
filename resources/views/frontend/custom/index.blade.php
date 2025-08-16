@extends('frontend.layouts.custom')

@section('content')
    <style>
        .top-sellers {
            border: 1px solid var(--n30);
            border-radius: 8px;
        }

        .top-sellers:hover {
            box-shadow: -1px 0px 40px -10px rgb(0 0 0 / 16%) !important;
        }

        .btn-soft-primary {
            background-color: #d0090645;
            color: var(--primary);
        }

        .btn-soft-primary:hover {
            background-color: #d00906;
            border-color: #d00906;
            color: var(--white);
        }



        .swipe-eloader-overlay {
            position: relative;
            z-index: 9;
            background: #fafafa2d;
            width: 100%;
            height: 100%;
        }


        .swipe-eloader {
            position: absolute;
            top: 50%;
            left: 45%;
            width: 50px;
            aspect-ratio: 1;
            border-radius: 50%;
            background:
                radial-gradient(farthest-side, #ff2516 94%, #0000) top/8px 8px no-repeat,
                conic-gradient(#0000 30%, #ff1616);
            -webkit-mask: radial-gradient(farthest-side, #0000 calc(100% - 8px), #000 0);
            animation: l13 1s infinite linear;
        }

        @keyframes l13 {
            100% {
                transform: rotate(1turn)
            }
        }
    </style>
    <main>
        <!-- Hero Section-->
        <section class="hero__section">
            <div class="swiper hero-wrapper position-relative">
                <!-- Sliders -->
                @if (get_setting('home_slider_images', null, $lang) != null)
                    <div class="swiper-wrapper">
                        @php
                            $decoded_slider_images = json_decode(get_setting('home_slider_images', null, $lang), true);
                            $sliders = get_slider_images($decoded_slider_images);
                            $home_slider_links = get_setting('home_slider_links', null, $lang);
                        @endphp
                        @foreach ($sliders as $key => $slider)
                            <div class="swiper-slide">

                                <a class="d-block"
                                    href="{{ isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '' }}">
                                    <img class="d-block mw-100 img-fit h-180px h-md-320px h-lg-530px"
                                        src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ env('APP_NAME') }} promo"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="hero-slide-btn d-flex align-items-center justify-content-between">
                    <button type="button" class="cmn-stl hero-pre"><i class="las la-angle-left"></i></button>
                    <button type="button" class="cmn-stl hero-next"><i class="las la-angle-right"></i></button>
                </div>
            </div>
        </section>



        @if (get_setting('home_support_feature_section') == 1)
            <!-- Support Feature -->
            <section class="support__fetaure">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <span class="swipe-eloader-overlay new-eloader">
                                <span class="swipe-eloader"></span>
                            </span>
                            <div class="swiper support-feature-wrap position-relative">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".3s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/free-sevice.png" alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('Free Delivery') }}
                                            </h4>
                                            <span>
                                                {{ translate('Free shipping on all US order or order above $200') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".4s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/support-man.png" alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('24/7 Support') }}
                                            </h4>
                                            <span>
                                                {{ translate('Contact us 24 hours a day, 7 days a week') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".5s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/return-percel.png"
                                            alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('30Days Return') }}
                                            </h4>
                                            <span>
                                                {{ translate('Simply return it within 30 days for an exchange') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".6s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/payment-cart.png"
                                            alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('Payment Secure') }}
                                            </h4>
                                            <span>
                                                {{ translate('Payment Secure details') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".7s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/return-percel.png"
                                            alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('30Days Return') }}
                                            </h4>
                                            <span>
                                                {{ translate('Simply return it within 30 days for an exchange') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide support-feature-item wow fadeInDown" data-wow-delay=".8s">
                                        <img src="{{ static_asset('assets/custom/') }}/img/payment-cart.png"
                                            alt="img">
                                        <div class="content">
                                            <h4>
                                                {{ translate('Payment Secure') }}
                                            </h4>
                                            <span>
                                                {{ translate('Contact us 24 hours a day, 7 days a week') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="feature-btn-grp d-xl-none d-flex align-items-center justify-content-between">
                                    <div class="cmn-stl sup-pre"><i class="las la-angle-left"></i></div>
                                    <div class="cmn-stl sup-next"><i class="las la-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Support Feature -->
        @endif


        @if (get_setting('advertisement_system_status') == 1)
            @if (get_active_ads('970x250'))
                @php
                    $ads = get_active_ads('970x250');
                    $product_url = route('product', $ads->product->slug);
                @endphp
                <section class="flash__deals">
                    <div class="container">
                        <a href="{{ $product_url }}">
                            <img src="{{ uploaded_asset($ads->banner) }}" alt="" class="img-fluid"
                                style="height:250px;width:100%">
                        </a>
                    </div>
                </section>
            @endif
        @endif



        @if (get_setting('home_flash_deals_section') == 1)

            @php
                $flash_deal = get_featured_flash_deal();
                $flash_deal_bg = get_setting('flash_deal_bg_color');
            @endphp
            @if ($flash_deal != null)
                <!-- Flash Deals -->
                <section class="flash__deals">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="swipe-eloader-overlay new-eloader">
                                    <span class="swipe-eloader"></span>
                                </span>
                                <div class="flash_header d-flex align-items-center justify-content-between flex-wrap gap-4">
                                    <h2 class="wow fadeInDown" data-wow-duration="1s">
                                        {{ translate('Flash') }} <span>{{ translate('Deals') }}</span>
                                    </h2>
                                    <div class="time-countdown wow fadeInDown" data-wow-duration="1.2s">
                                        <div id="countdown1" class="countdown">
                                            <div class="countdown-item">
                                                <span id="days1"></span>
                                                <span class="text text-uppercase">D</span>
                                            </div>
                                            <div class="countdown-item">
                                                <span id="hours1"></span>
                                                <span class="text text-uppercase">H</span>
                                            </div>
                                            <div class="countdown-item">
                                                <span id="minutes1"></span>
                                                <span class="text text-uppercase">M</span>
                                            </div>
                                            <div class="countdown-item">
                                                <span id="seconds1"></span>
                                                <span class="text text-uppercase">S</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper flash-deals-wrap position-relative">
                                    <div class="swiper-wrapper">
                                        @php
                                            $flash_deal_products = get_flash_deal_products($flash_deal->id);
                                        @endphp
                                        @foreach ($flash_deal_products as $key => $flash_deal_product)
                                            @include('frontend.custom.partials.product_box_1', [
                                                'product' => $flash_deal_product->product,
                                            ])
                                        @endforeach

                                    </div>
                                    <div
                                        class="feature-btn-grp d-lg-none d-flex align-items-center justify-content-between">
                                        <div class="cmn-stl sup-pre"><i class="las la-angle-left"></i></div>
                                        <div class="cmn-stl sup-next"><i class="las la-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Flash Deals -->
            @endif
        @endif

        @if (get_setting('home_featured_products_section') == 1)
            <!-- Featured Products -->
            <section class="flash__deals" id="section_featured">

            </section>
        @endif


        <!-- Category wise Products -->
        @if (get_setting('home_categories') != null && get_setting('home_category_products_section') == 1)
            @php
                $home_categories = json_decode(get_setting('home_categories'));
                $categories = get_category($home_categories);
            @endphp
            @if (count($categories) > 0)
                <section class="today-offers">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-3 col-md-5 col-sm-5">
                                <div class="today-offer-thumb wow fadeInRight">


                                    @if (get_setting('advertisement_system_status') == 1)
                                        
                                            @php
                                                $ads = get_active_ads('320x580');
                                                $product_url = route('product', $ads?->product->slug ?? 'none');
                                            @endphp
										@if ($ads)
                                            //<a href="#">
                                              <a href="{{ $product_url }}">
                                                <img src="{{ uploaded_asset($ads->banner) }}" alt=""
                                                    class="img-fluid" style="height:580px;width:100%">
                                            </a>
                                        @else
                                            <img src="{{ uploaded_asset(get_setting('default_side_ads_banner')) }}"
                                                alt="" class="img-fluid" style="height:580px;width:100%">
                                        @endif
                                    @else
                                        <img src="{{ uploaded_asset(get_setting('default_side_ads_banner')) }}"
                                            alt="" class="img-fluid" style="height:580px;width:100%">
                                    @endif


                                </div>
                            </div>
                            <div class="col-lg-9 col-md-7 col-sm-7">
                                <span class="swipe-eloader-overlay new-eloader">
                                    <span class="swipe-eloader"></span>
                                </span>
                                <div class="today-offer-body">
                                    <div class="singleTab">
                                        <ul class="tablinks">
                                            @foreach ($categories as $category_key => $category)
                                                @php
                                                    $category_name = $category->getTranslation('name');
                                                @endphp
                                                <li class="nav-links active">
                                                    <button class="tablink">
                                                        {{ $category_name }}
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="tabContents">
                                            @foreach ($categories as $category_key => $category)
                                                <div class="tabItem {{ $category_key == 0 ? 'active' : '' }}">
                                                    <div class="swiper offer-wrappers">
                                                        <div class="swiper-wrapper">
                                                            @foreach (get_cached_products($category->id) as $product_key => $product)
                                                                @include(
                                                                    'frontend.custom.partials.product_box_1',
                                                                    [
                                                                        'product' => $product,
                                                                    ]
                                                                )
                                                            @endforeach
                                                        </div>
                                                        <div class="swiper-pagination-at"></div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        @endif


        <!-- Banner section 1 -->

        @php $homeBanner1Images = get_setting('home_banner1_images', null, $lang);   @endphp
        @if ($homeBanner1Images != null)
            <section class="monthly-offer">
                <div class="container">
                    @php
                        $banner_1_imags = json_decode($homeBanner1Images);
                        $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
                        $home_banner1_links = get_setting('home_banner1_links', null, $lang);
                    @endphp
                    <div class="row custom-gutter justify-content-center" data-items="{{ count($banner_1_imags) }}"
                        data-xxl-items="{{ count($banner_1_imags) }}" data-xl-items="{{ count($banner_1_imags) }}"
                        data-lg-items="{{ $data_md }}" data-md-items="{{ $data_md }}" data-sm-items="1"
                        data-xs-items="1" data-arrows="true" data-dots="false">
                        @foreach ($banner_1_imags as $key => $value)
                            <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInDown" data-wow-delay="as">
                                <div class="monthly-offer-item"
                                    style="background: url({{ static_asset('assets/img/placeholder-rect.jpg') }} no-repeat center center">
                                    <a href="{{ isset(json_decode($home_banner1_links, true)[$key]) ? json_decode($home_banner1_links, true)[$key] : '' }}"
                                        class="d-block text-reset rounded-2 overflow-hidden">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                            class="img-fluid lazyload w-100 has-transition"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </section>
        @endif


        <!-- Banner Section 2 -->
        @php $homeBanner2Images = get_setting('home_banner2_images', null, $lang);   @endphp
        @if ($homeBanner2Images != null)
            <section class="monthly-offer">
                <div class="container">
                    @php
                        $banner_2_imags = json_decode($homeBanner2Images);
                        $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
                        $home_banner2_links = get_setting('home_banner2_links', null, $lang);
                    @endphp
                    <div class="rounded-2 overflow-hidden">
                        <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                            data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}"
                            data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}"
                            data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                            data-dots="false">
                            @foreach ($banner_2_imags as $key => $value)
                                <div class="carousel-box overflow-hidden hov-scale-img">
                                    <a href="{{ isset(json_decode($home_banner2_links, true)[$key]) ? json_decode($home_banner2_links, true)[$key] : '' }}"
                                        class="d-block text-reset rounded-2 overflow-hidden">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                            class="img-fluid lazyload w-100 has-transition" style="height:250px"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif



        @if (count($featured_categories) > 0 && get_setting('home_featured_categories_section') == 1)
            <!-- Accessories Items -->
            <section class="accessories-section">
                <div class="container">
                    <div class="">
                        <div class="swiper accessories-inner position-relative">
                            <div class="swiper-wrapper">
                                @foreach ($featured_categories as $key => $category)
                                    @php
                                        $category_name = $category->getTranslation('name');
                                    @endphp
                                    <div class="swiper-slide wow fadeOut" data-wow-delay=".1s">
                                        <a href="{{ route('products.category', $category->slug) }}"
                                            class="accessories-items">
                                            {{-- <span class="off-badge">
                                            3100 Items
                                        </span> --}}
                                            <img src="{{ isset($category->bannerImage->file_name) ? my_asset($category->bannerImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                class="lazyload w-100px mx-auto has-transition"
                                                style="margin: auto;padding-bottom: 9px;"
                                                alt="{{ $category->getTranslation('name') }}"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                            <span class="content">
                                                <span class="titles"
                                                    style="font-size: 14px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;">
                                                    {{ $category_name }}
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="feature-btn-grp d-lg-none d-flex align-items-center justify-content-between">
                                <div class="cmn-stl sup-pre"><i class="las la-angle-left"></i></div>
                                <div class="cmn-stl sup-next"><i class="las la-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Accessories Items -->
        @endif
        @if (get_setting('coupon_system') == 1 && get_setting('home_coupon_section') == 1)
            <!-- Weekly Sale -->
            <section class="weekly-sale-section">
                <div class="container">
                    <a href="{{ route('coupons.all') }}"class="weekly-sale-wrap wow fadeInUp" data-wow-delay=".3s">

                        <div class="offbox mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="109.602" height="93.34" viewBox="0 0 109.602 93.34">
                                <defs>
                                    <clipPath id="clip-pathcup">
                                        <path id="Union_10" data-name="Union 10" d="M12263,13778v-15h64v-41h12v56Z"
                                            transform="translate(-11966 -8442.865)" fill="none" stroke="#222e48"
                                            stroke-width="2"></path>
                                    </clipPath>
                                </defs>
                                <g id="Group_24326" data-name="Group 24326" transform="translate(-274.201 -5254.611)">
                                    <g id="Mask_Group_23" data-name="Mask Group 23"
                                        transform="translate(-3652.459 1785.452) rotate(-45)"
                                        clip-path="url(#clip-pathcup)">
                                        <g id="Group_24322" data-name="Group 24322" transform="translate(207 18.136)">
                                            <g id="Subtraction_167" data-name="Subtraction 167"
                                                transform="translate(-12177 -8458)" fill="none">
                                                <path
                                                    d="M12335,13770h-56a8.009,8.009,0,0,1-8-8v-8a8,8,0,0,0,0-16v-8a8.009,8.009,0,0,1,8-8h56a8.009,8.009,0,0,1,8,8v8a8,8,0,0,0,0,16v8A8.009,8.009,0,0,1,12335,13770Z"
                                                    stroke="none"></path>
                                                <path
                                                    d="M 12335.0009765625 13768.0009765625 C 12338.3095703125 13768.0009765625 12341.0009765625 13765.30859375 12341.0009765625 13762 L 12341.0009765625 13755.798828125 C 12336.4423828125 13754.8701171875 12333.0009765625 13750.8291015625 12333.0009765625 13746 C 12333.0009765625 13741.171875 12336.4423828125 13737.130859375 12341.0009765625 13736.201171875 L 12341.0009765625 13729.9990234375 C 12341.0009765625 13726.6904296875 12338.3095703125 13723.9990234375 12335.0009765625 13723.9990234375 L 12278.9990234375 13723.9990234375 C 12275.6904296875 13723.9990234375 12272.9990234375 13726.6904296875 12272.9990234375 13729.9990234375 L 12272.9990234375 13736.201171875 C 12277.5576171875 13737.1298828125 12280.9990234375 13741.1708984375 12280.9990234375 13746 C 12280.9990234375 13750.828125 12277.5576171875 13754.869140625 12272.9990234375 13755.798828125 L 12272.9990234375 13762 C 12272.9990234375 13765.30859375 12275.6904296875 13768.0009765625 12278.9990234375 13768.0009765625 L 12335.0009765625 13768.0009765625 M 12335.0009765625 13770.0009765625 L 12278.9990234375 13770.0009765625 C 12274.587890625 13770.0009765625 12270.9990234375 13766.412109375 12270.9990234375 13762 L 12270.9990234375 13754 C 12275.4111328125 13753.9990234375 12278.9990234375 13750.4111328125 12278.9990234375 13746 C 12278.9990234375 13741.5888671875 12275.41015625 13738 12270.9990234375 13738 L 12270.9990234375 13729.9990234375 C 12270.9990234375 13725.587890625 12274.587890625 13721.9990234375 12278.9990234375 13721.9990234375 L 12335.0009765625 13721.9990234375 C 12339.412109375 13721.9990234375 12343.0009765625 13725.587890625 12343.0009765625 13729.9990234375 L 12343.0009765625 13738 C 12338.5888671875 13738.0009765625 12335.0009765625 13741.5888671875 12335.0009765625 13746 C 12335.0009765625 13750.4111328125 12338.58984375 13754 12343.0009765625 13754 L 12343.0009765625 13762 C 12343.0009765625 13766.412109375 12339.412109375 13770.0009765625 12335.0009765625 13770.0009765625 Z"
                                                    stroke="none" fill="#222e48"></path>
                                            </g>
                                        </g>
                                    </g>
                                    <g id="Group_24321" data-name="Group 24321"
                                        transform="translate(-3514.477 1653.317) rotate(-45)">
                                        <g id="Subtraction_167-2" data-name="Subtraction 167"
                                            transform="translate(-12177 -8458)" fill="none">
                                            <path
                                                d="M12335,13770h-56a8.009,8.009,0,0,1-8-8v-8a8,8,0,0,0,0-16v-8a8.009,8.009,0,0,1,8-8h56a8.009,8.009,0,0,1,8,8v8a8,8,0,0,0,0,16v8A8.009,8.009,0,0,1,12335,13770Z"
                                                stroke="none"></path>
                                            <path
                                                d="M 12335.0009765625 13768.0009765625 C 12338.3095703125 13768.0009765625 12341.0009765625 13765.30859375 12341.0009765625 13762 L 12341.0009765625 13755.798828125 C 12336.4423828125 13754.8701171875 12333.0009765625 13750.8291015625 12333.0009765625 13746 C 12333.0009765625 13741.171875 12336.4423828125 13737.130859375 12341.0009765625 13736.201171875 L 12341.0009765625 13729.9990234375 C 12341.0009765625 13726.6904296875 12338.3095703125 13723.9990234375 12335.0009765625 13723.9990234375 L 12278.9990234375 13723.9990234375 C 12275.6904296875 13723.9990234375 12272.9990234375 13726.6904296875 12272.9990234375 13729.9990234375 L 12272.9990234375 13736.201171875 C 12277.5576171875 13737.1298828125 12280.9990234375 13741.1708984375 12280.9990234375 13746 C 12280.9990234375 13750.828125 12277.5576171875 13754.869140625 12272.9990234375 13755.798828125 L 12272.9990234375 13762 C 12272.9990234375 13765.30859375 12275.6904296875 13768.0009765625 12278.9990234375 13768.0009765625 L 12335.0009765625 13768.0009765625 M 12335.0009765625 13770.0009765625 L 12278.9990234375 13770.0009765625 C 12274.587890625 13770.0009765625 12270.9990234375 13766.412109375 12270.9990234375 13762 L 12270.9990234375 13754 C 12275.4111328125 13753.9990234375 12278.9990234375 13750.4111328125 12278.9990234375 13746 C 12278.9990234375 13741.5888671875 12275.41015625 13738 12270.9990234375 13738 L 12270.9990234375 13729.9990234375 C 12270.9990234375 13725.587890625 12274.587890625 13721.9990234375 12278.9990234375 13721.9990234375 L 12335.0009765625 13721.9990234375 C 12339.412109375 13721.9990234375 12343.0009765625 13725.587890625 12343.0009765625 13729.9990234375 L 12343.0009765625 13738 C 12338.5888671875 13738.0009765625 12335.0009765625 13741.5888671875 12335.0009765625 13746 C 12335.0009765625 13750.4111328125 12338.58984375 13754 12343.0009765625 13754 L 12343.0009765625 13762 C 12343.0009765625 13766.412109375 12339.412109375 13770.0009765625 12335.0009765625 13770.0009765625 Z"
                                                stroke="none" fill="#222e48"></path>
                                        </g>
                                        <g id="Group_24325" data-name="Group 24325">
                                            <rect id="Rectangle_18578" data-name="Rectangle 18578" width="8"
                                                height="2" transform="translate(120 5287)" fill="#222e48"></rect>
                                            <rect id="Rectangle_18579" data-name="Rectangle 18579" width="8"
                                                height="2" transform="translate(132 5287)" fill="#222e48"></rect>
                                            <rect id="Rectangle_18581" data-name="Rectangle 18581" width="8"
                                                height="2" transform="translate(144 5287)" fill="#222e48"></rect>
                                            <rect id="Rectangle_18580" data-name="Rectangle 18580" width="8"
                                                height="2" transform="translate(108 5287)" fill="#222e48"></rect>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="this-border"></span>
                        <div class="weekly-body">
                            <h4>
                                {{ translate(get_setting('cupon_title')) }}
                            </h4>
                            <div class="best-sale">
                                <span>
                                    {{ translate(get_setting('cupon_subtitle')) }}
                                </span>

                            </div>
                        </div>
                        <img class="camera-element"
                            src="{{ uploaded_asset(get_setting('coupon_background_image', null, $lang)) }}"
                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/coupon.svg') }}';"
                            alt="{{ env('APP_NAME') }} promo">
                    </a>

                </div>
            </section>
            <!-- Weekly Sale -->
        @endif

        <!-- Auction Product -->
        @if (addon_is_activated('auction') && get_setting('home_auction_products_section') == 1)
            <section class="auction__product" id="auction_products">

            </section>
        @endif


        @if (get_setting('home_top_sellers_section') == 1)
            <!-- Top Sellers -->
            @if (get_setting('vendor_system_activation') == 1)
                @php
                    $best_selers = get_best_sellers(6);
                    $sellers_section_bg = 'transparent'; //get_setting('sellers_section_bg_color');
                @endphp
                @if (count($best_selers) > 0)
                    <section class="auction__product classifieds-product">
                        <div class="container">
                            <div class="flash_header">
                                <h2 class="wow fadeInRight" data-wow-delay=".3s">
                                    {{ translate('Top') }} <span>{{ translate('Sellers') }}</span>
                                </h2>
                                <a href="{{ route('sellers') }}" class="auction-btn wow fadeInRight"
                                    data-wow-delay=".5s">
                                    {{ translate('View All Sellers') }}
                                    <i class="las la-arrow-right"></i>
                                </a>
                            </div>
                            <div class="p-0 p-md-0 rounded-2 @if (get_setting('sellers_section_outline') == 1) border @endif"
                                style="background: {{ $sellers_section_bg != null ? $sellers_section_bg : '#fff9ed' }}; border-color: {{ get_setting('sellers_section_outline_color') }} !important; padding-bottom: 1rem !important;">
                                <!-- Sellers Section -->
                                <div class="row mx-0">
                                    @foreach ($best_selers as $key => $seller)
                                        <div
                                            class="col-xl-4 col-md-6 pl-0">
                                            <div class="d-flex align-items-center p-3 py-md-4 has-transition hov-shadow-out z-1 top-sellers mb-3">
                                                <!-- Shop logo & Verification Status -->
                                                <div class="position-relative">
                                                    <a href="{{ route('shop.visit', $seller->slug) }}"
                                                        class="d-block mx-auto size-100px size-lg-120px border overflow-hidden hov-scale-img"
                                                        tabindex="0"
                                                        style="border: 1px solid #e5e5e5; border-radius: 50%; box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);">
                                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                                            data-src="{{ uploaded_asset($seller->logo) }}"
                                                            alt="{{ $seller->name }}"
                                                            class="img-fit h-100 lazyload has-transition"
                                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                                    </a>
                                                    <div class="absolute-top-left z-1 ml-2 mt-1 rounded-content bg-white">
                                                        @if ($seller->verification_status == 1)
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24.001"
                                                                height="24" viewBox="0 0 24.001 24">
                                                                <g id="Group_25929" data-name="Group 25929"
                                                                    transform="translate(-480 -345)">
                                                                    <circle id="Ellipse_637" data-name="Ellipse 637"
                                                                        cx="12" cy="12" r="12"
                                                                        transform="translate(480 345)" fill="#fff" />
                                                                    <g id="Group_25927" data-name="Group 25927"
                                                                        transform="translate(480 345)">
                                                                        <path id="Union_5" data-name="Union 5"
                                                                            d="M0,12A12,12,0,1,1,12,24,12,12,0,0,1,0,12Zm1.2,0A10.8,10.8,0,1,0,12,1.2,10.812,10.812,0,0,0,1.2,12Zm1.2,0A9.6,9.6,0,1,1,12,21.6,9.611,9.611,0,0,1,2.4,12Zm5.115-1.244a1.083,1.083,0,0,0,0,1.529l3.059,3.059a1.081,1.081,0,0,0,1.529,0l5.1-5.1a1.084,1.084,0,0,0,0-1.53,1.081,1.081,0,0,0-1.529,0L11.339,13.05,9.045,10.756a1.082,1.082,0,0,0-1.53,0Z"
                                                                            transform="translate(0 0)" fill="#85b567" />
                                                                    </g>
                                                                </g>
                                                            </svg>
                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24.001"
                                                                height="24" viewBox="0 0 24.001 24">
                                                                <g id="Group_25929" data-name="Group 25929"
                                                                    transform="translate(-480 -345)">
                                                                    <circle id="Ellipse_637" data-name="Ellipse 637"
                                                                        cx="12" cy="12" r="12"
                                                                        transform="translate(480 345)" fill="#fff" />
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

                                                <div class="ml-2 ml-lg-4">
                                                    <!-- Shop name -->
                                                    <h2 class="fs-14 fw-700 text-dark text-truncate-2 mb-1">
                                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                                            class="text-reset hov-text-primary"
                                                            tabindex="0">{{ $seller->name }}</a>
                                                    </h2>
                                                    <!-- Shop Rating -->
                                                    <div class="rating rating-mr-1 text-dark mb-2">
                                                        {{ renderStarRating($seller->rating) }}
                                                        <span class="opacity-60 fs-14">({{ $seller->num_of_reviews }}
                                                            {{ translate('Reviews') }})</span>
                                                    </div>
                                                    <!-- Visit Button -->
                                                    <a href="{{ route('shop.visit', $seller->slug) }}"
                                                        class="auction-btn wow fadeInRight" data-wow-delay=".5s">
                                                        {{ ucfirst(translate('Visit Store')) }}
                                                        <i class="las la-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        @endif

        @if (get_setting('home_classified_product_section') == 1)
            <!-- Classified Product -->
            @if (get_setting('classified_product') == 1)
                @php
                    $classified_products = get_home_page_classified_products(6);
                    $classified_section_bg = '#F5F6F7'; //get_setting('classified_section_bg_color');
                @endphp
                @if (count($classified_products) > 0)
                    <section class="auction__product classifieds-product">
                        <div class="container">
                            <div class="flash_header">
                                <h2 class="wow fadeInRight" data-wow-delay=".3s">
                                    {{ translate('Classified') }} <span>{{ translate('Products') }}</span>
                                </h2>
                                <a href="{{ route('customer.products') }}" class="auction-btn wow fadeInRight"
                                    data-wow-delay=".5s">
                                    {{ translate('View All Products') }}
                                    <i class="las la-arrow-right"></i>
                                </a>
                            </div>
                            <div class="p-3 p-md-2rem rounded-2 overflow-hidden @if (get_setting('classified_section_outline') == 1) border @endif"
                                style="background: {{ $classified_section_bg != null ? $classified_section_bg : '#fff9ed' }}; border-color: {{ get_setting('classified_section_outline_color') }} !important;">
                                <!-- Top Section -->


                                <!-- Banner -->
                                @php
                                    $classifiedBannerImage = get_setting('classified_banner_image', null, $lang);
                                    $classifiedBannerImageSmall = get_setting(
                                        'classified_banner_image_small',
                                        null,
                                        $lang,
                                    );
                                @endphp
                                @if ($classifiedBannerImage != null || $classifiedBannerImageSmall != null)
                                    <div class="mb-3 rounded-2 overflow-hidden hov-scale-img d-none d-md-block">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ uploaded_asset($classifiedBannerImage) }}"
                                            alt="{{ env('APP_NAME') }} promo"
                                            class="lazyload img-fit h-100 has-transition"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </div>
                                    <div class="mb-3 rounded-2 overflow-hidden hov-scale-img d-md-none">
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                            data-src="{{ $classifiedBannerImageSmall != null ? uploaded_asset($classifiedBannerImageSmall) : uploaded_asset($classifiedBannerImage) }}"
                                            alt="{{ env('APP_NAME') }} promo"
                                            class="lazyload img-fit h-100 has-transition"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </div>
                                @endif
                                <!-- Products Section -->
                                <div class="">
                                    <div class="row gutters-16">
                                        @foreach ($classified_products as $key => $classified_product)
                                            <div class="col-xxl-4 col-md-6 has-transition hov-shadow-out z-1"
                                                style="border-radius:8px">
                                                <div class="aiz-card-box py-2 has-transition">
                                                    <div class="row hov-scale-img">
                                                        <div class="col-4 col-md-5 mb-3 mb-md-0">
                                                            <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                                class="d-block rounded-2 overflow-hidden h-auto h-md-150px text-center">
                                                                <img class="img-fluid lazyload mx-auto has-transition"
                                                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                                    data-src="{{ isset($classified_product->thumbnail->file_name) ? my_asset($classified_product->thumbnail->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                                    alt="{{ $classified_product->getTranslation('name') }}"
                                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                            </a>
                                                        </div>
                                                        <div class="col py-2">
                                                            <h3
                                                                class="fw-400 fs-14 text-dark text-truncate-2 lh-1-4 mb-3 h-35px d-none d-sm-block">
                                                                <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                                    class="d-block text-reset hov-text-primary">{{ $classified_product->getTranslation('name') }}</a>
                                                            </h3>
                                                            <div class="d-md-flex d-lg-block justify-content-between">
                                                                <div class="fs-14 mb-3">
                                                                    <span
                                                                        class="text-secondary">{{ $classified_product->user ? $classified_product->user->name : '' }}</span><br>
                                                                    <span
                                                                        class="fw-700 text-primary">{{ single_price($classified_product->unit_price) }}</span>
                                                                </div>
                                                                @if ($classified_product->conditon == 'new')
                                                                    <span
                                                                        class="badge badge-md badge-inline badge-soft-info fs-13 fw-700 px-3 text-info"
                                                                        style="border-radius: 20px;">{{ translate('New') }}</span>
                                                                @elseif($classified_product->conditon == 'used')
                                                                    <span
                                                                        class="badge badge-md badge-inline badge-soft-danger fs-13 fw-700 px-3 text-danger"
                                                                        style="border-radius: 20px;">{{ translate('Used') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        @endif



        <!-- Top Brands -->
        @if (get_setting('home_top_brands_section') == 1)
            @if (get_setting('top_brands') != null)
                @php
                    $brands_section_bg = get_setting('brands_section_bg_color');
                @endphp
                <section class="auction__product sponsor-section pb-0">
                    <div class="container">
                        <div class="sponsor-wrapper-area">
                            <div class="flash_header">
                                <h2 class="wow fadeInRight" data-wow-delay=".3s">
                                    {{ translate('Top') }} <span>{{ translate('Brands') }}</span>
                                </h2>
                                <a href="{{ route('brands.all') }}" class="auction-btn wow fadeInRight"
                                    data-wow-delay=".5s">
                                    {{ translate('View All Brands') }}
                                    <i class="las la-arrow-right"></i>
                                </a>
                            </div>
                            <div class="swiper sponsor-wrapper">
                                <div class="swiper-wrapper">
                                    @php
                                        $top_brands = json_decode(get_setting('top_brands'));
                                        $brands = get_brands($top_brands);
                                    @endphp
                                    @foreach ($brands as $brand)
                                        <div class="swiper-slide sponsor-item">
                                            <a href="{{ route('products.brand', $brand->slug) }}">
                                                <img src="{{ isset($brand->brandLogo->file_name) ? my_asset($brand->brandLogo->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                    class="lazyload has-transition"
                                                    alt="{{ $brand->getTranslation('name') }}"
                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Sponsor Section -->
        @endif
    </main>

@endsection
