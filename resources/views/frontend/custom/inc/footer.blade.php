<!-- Last Viewed Products  -->
@if (get_setting('last_viewed_product_activation') == 1 && Auth::check() && auth()->user()->user_type == 'customer')
    <div class="border-top" id="section_last_viewed_products" style="background-color: #fcfcfc;">
        @php
            $lastViewedProducts = getLastViewedProducts();
        @endphp
        @if (count($lastViewedProducts) > 0)
            <section class="my-2 my-md-3">
                <div class="container">
                    <!-- Top Section -->
                    <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                        <!-- Title -->
                        <h3 class="fs-16 fw-700 mb-2 mb-sm-0">
                            <span class="">{{ translate('Last Viewed Products') }}</span>
                        </h3>
                        <!-- Links -->
                        <div class="d-flex">
                            <a type="button" class="arrow-prev slide-arrow link-disable text-secondary mr-2"
                                onclick="clickToSlide('slick-prev','section_last_viewed_products')"><i
                                    class="las la-angle-left fs-20 fw-600"></i></a>
                            <a type="button" class="arrow-next slide-arrow text-secondary ml-2"
                                onclick="clickToSlide('slick-next','section_last_viewed_products')"><i
                                    class="las la-angle-right fs-20 fw-600"></i></a>
                        </div>
                    </div>
                    <!-- Product Section -->
                    <div class="px-sm-3">
                        <div class="aiz-carousel slick-left sm-gutters-16 arrow-none" data-items="6" data-xl-items="5"
                            data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true'
                            data-infinite='false'>
                            @foreach ($lastViewedProducts as $key => $lastViewedProduct)
                                <div
                                    class="carousel-box px-3 position-relative has-transition hov-animate-outline border-right border-top border-bottom @if ($key == 0) border-left @endif">
                                    @if (get_setting('homepage_select') == 'custom')
                                        @include(
                                            'frontend.' .
                                                get_setting('homepage_select') .
                                                '.partials.product_box_3',
                                            ['product' => $lastViewedProduct->product]
                                        )
                                    @else
                                        @include(
                                            'frontend.' .
                                                get_setting('homepage_select') .
                                                '.partials.product_box_1',
                                            ['product' => $lastViewedProduct->product]
                                        )
                                    @endif


                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endif

<style>
    .footer__widget span {
        color: var(--n500) !important;
    }
</style>


<!-- Footer Section -->
<footer class="footer-section">
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="footer__widget">
                        <a href="{{ route('home') }}" class="widget-head">

                            @php
                                $header_logo = get_setting('header_logo');
                            @endphp
                            @if ($header_logo != null)
                                <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}"
                                    class="mw-100 h-auto" style="width: 170px;">
                            @else
                                <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                    class="mw-100 h-auto" style="width: 170px;">
                            @endif
                        </a>

                        <p class="text-one">
                            {!! get_setting('about_us_description', null, App::getLocale()) !!}
                        </p>

                        <!-- Social -->
                        @if (get_setting('show_social_links'))
                            <ul class="social-area">
                                @if (!empty(get_setting('facebook_link')))
                                    <li>
                                        <a href="{{ get_setting('facebook_link') }}" target="_blank" class="facebook"><i
                                                class="lab la-facebook-f"></i></a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('twitter_link')))
                                    <li>
                                        <a href="{{ get_setting('twitter_link') }}" target="_blank" class="twitter"><i
                                                class="lab la-twitter"></i></a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('instagram_link')))
                                    <li>
                                        <a href="{{ get_setting('instagram_link') }}" target="_blank"
                                            class="instagram"><i class="lab la-instagram"></i></a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('youtube_link')))
                                    <li>
                                        <a href="{{ get_setting('youtube_link') }}" target="_blank" class="youtube"><i
                                                class="lab la-youtube"></i></a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('linkedin_link')))
                                    <li>
                                        <a href="{{ get_setting('linkedin_link') }}" target="_blank"
                                            class="linkedin"><i class="lab la-linkedin-in"></i></a>
                                    </li>
                                @endif
                            </ul>
                        @endif


                    </div>
                </div>
     
                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="footer__widget ft-w-first">
                        <div class="widget-head">
                            <h5>
                                {{ get_setting('widget_one', null, App::getLocale()) }}
                            </h5>
                        </div>

                        <!-- Quick links -->

                        <ul class="widget-link">
                            @if (get_setting('widget_one_labels', null, App::getLocale()) != null)
                                @foreach (json_decode(get_setting('widget_one_labels', null, App::getLocale()), true) as $key => $value)
                                    @php
                                        $widget_one_links = '';
                                        if (isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
                                            $widget_one_links = json_decode(get_setting('widget_one_links'), true)[
                                                $key
                                            ];
                                        }
                                    @endphp
                                    <li>
                                        <a href="{{ $widget_one_links }}">
                                            {{ $value }}
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>

                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay=".7s">
                    <div class="footer__widget">
                        <div class="widget-head">
                            <h5>
                                {{ translate('Contact Info') }}
                            </h5>
                        </div>
                        <ul class="widget-link">
                            <li>
                                <a href="{{ url('contact-us') }}">
                                    {{ translate('Contact Us') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay=".9s">
                    <div class="footer__widget">
                        <div class="widget-head">
                            <h5>
                                {{ translate('My Account') }}
                            </h5>
                        </div>
                        <ul class="widget-link">
                            @if (Auth::check())
                                <li>
                                    <a href="{{ route('logout') }}">
                                        {{ translate('Logout') }}
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('user.login') }}">
                                        {{ translate('Login') }}
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('purchase_history.index') }}">
                                    {{ translate('Order History') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('wishlists.index') }}">
                                    {{ translate('My Wishlist') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('orders.track') }}">
                                    {{ translate('Track Order') }}
                                </a>
                            </li>
                            @if (addon_is_activated('affiliate_system'))
                                <li>
                                    <a href="{{ route('affiliate.apply') }}">
                                        {{ translate('Be an affiliate partner') }}
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>


                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1s">
                    <div class="footer__widget">
                        <div class="widget-head">
                            <h5>
                                {{ translate('Seller & APP') }}
                            </h5>
                        </div>
                        <ul class="widget-link">
                            <li>

                                <a href="{{ route('home.become.vendor') }}">{{ translate('Become A Seller') }}</a>

                            </li>
                            @guest
                                <li>
                                    <a href="{{ route('seller.login') }}">
                                        {{ translate('Login to Seller Panel') }}
                                    </a>
                                </li>
                            @endguest
                            @if (get_setting('seller_app_link'))
                                <li>
                                    <a href="{{ get_setting('seller_app_link') }}">
                                        {{ translate('Download Seller App') }}
                                    </a>
                                </li>
                            @endif

                            <li>
                                <a href="{{ route('deliveryboy.login') }}">
                                    {{ translate('Login as Delivery Boy') }}
                                </a>
                            </li>


                            @if (get_setting('delivery_boy_app_link'))
                                <li>
                                    <a target="_blank" href="{{ get_setting('delivery_boy_app_link') }}">
                                        {{ translate('Download Delivery Boy App') }}
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="1.2s">
                    <div class="footer__widget">
                        <div class="widget-head">
                            <h5>
                                {{ translate('Subscribe Here') }}
                            </h5>
                        </div>
                        <p class="text-two">
                            {{ translate('Subscribe to our newsletter for regular updates about Offers, Coupons & more') }}
                        </p>


                        <form method="POST" action="{{ route('subscribers.store') }}">
                            @csrf

                            <input type="email" placeholder="{{ translate('Your Email Address') }}" name="email"
                                required>

                            <button type="submit"><i class="las la-paper-plane"></i></button>


                        </form>

                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright style-01">
            <ul class="privacy">
                <li>
                    <a href="#">
                        Privacy Policy
                    </a>
                </li>
                <li>
                    <a href="#">
                        Terms of use
                    </a>
                </li>
                <li>
                    <a href="#">
                        Legal
                    </a>
                </li>
                <li>
                    <a href="#">
                        Site Map
                    </a>
                </li>
            </ul>
            <ul class="paycard">
              
              @if ( get_setting('payment_method_images') !=  null )
                            @foreach (explode(',', get_setting('payment_method_images')) as $key => $value)
                                <li>
                                    <button type="button">
                                          <img src="{{ uploaded_asset($value) }}" alt="img" class="mw-100 h-auto" style="max-height: 30px">
                                    </button>
                                </li>
                            @endforeach
                        @endif
                
                   
            </ul>
        </div>
        <div class="footer-copyright justify-content-center">
            <p current-verison="{{ get_setting('current_version') }}">
                {!! get_setting('frontend_copyright_text', null, App::getLocale()) !!}
            </p>
        </div>
    </div>
</footer>
<!-- Footer Section -->


<!-- Mobile bottom nav -->
<div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom border-top border-sm-bottom border-sm-left border-sm-right mx-auto mb-sm-2"
    style="background-color: rgb(255 255 255 / 90%)!important;">
    <div class="row align-items-center gutters-5">
        <!-- Home -->
        <div class="col">
            <a href="{{ route('home') }}"
                class="us-name d-block text-center pb-2 pt-3 {{ areActiveRoutes(['home'], 'svg-active') }}">
                <i class="las la-home fs-20"></i>
                <span
                    class="d-block mt-1 fs-12 fw-600 text-reset {{ areActiveRoutes(['home'], 'text-primary') }}">{{ translate('Home') }}</span>
            </a>
        </div>

        <!-- Categories -->
        {{-- <div class="col">
            <a href="{{ route('categories.all') }}" class="us-name d-block text-center pb-2 pt-3 {{ areActiveRoutes(['categories.all'],'svg-active')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                    <g id="Group_25497" data-name="Group 25497" transform="translate(3373.432 -602)">
                      <path id="Path_2917" data-name="Path 2917" d="M126.713,0h-5V5a2,2,0,0,0,2,2h3a2,2,0,0,0,2-2V2a2,2,0,0,0-2-2m1,5a1,1,0,0,1-1,1h-3a1,1,0,0,1-1-1V1h4a1,1,0,0,1,1,1Z" transform="translate(-3495.144 602)" fill="#91919c"/>
                      <path id="Path_2918" data-name="Path 2918" d="M144.713,18h-3a2,2,0,0,0-2,2v3a2,2,0,0,0,2,2h5V20a2,2,0,0,0-2-2m1,6h-4a1,1,0,0,1-1-1V20a1,1,0,0,1,1-1h3a1,1,0,0,1,1,1Z" transform="translate(-3504.144 593)" fill="#91919c"/>
                      <path id="Path_2919" data-name="Path 2919" d="M143.213,0a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3504.144 602)" fill="#91919c"/>
                      <path id="Path_2920" data-name="Path 2920" d="M125.213,18a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3495.144 593)" fill="#91919c"/>
                    </g>
                </svg>
                <span class="d-block mt-1 fs-12 fw-600 text-reset {{ areActiveRoutes(['categories.all'],'text-primary')}}">{{ translate('Categories') }}</span>
            </a>
        </div> --}}

        @if (Auth::check() && auth()->user()->user_type == 'customer')
            <!-- Cart -->
            @php
                $count = count(get_user_cart());
            @endphp
            <div class="col-auto">
                <a href="{{ route('cart') }}"
                    class="us-name d-block text-center pb-2 pt-3 px-3 {{ areActiveRoutes(['cart'], 'svg-active') }}">
                    <span class="d-inline-block position-relative px-2">
                        <i class="las la-shopping-cart fs-20"></i>
                        @if ($count > 0)
                            <span
                                class="badge badge-sm badge-dot badge-circle badge-primary position-absolute absolute-top-right"
                                style="right: 5px;top: -2px;"></span>
                        @endif
                    </span>
                    <span
                        class="d-block mt-1 fs-12 fw-600 text-reset {{ areActiveRoutes(['cart'], 'text-primary') }}">
                        {{ translate('Cart') }}
                        (<span class="cart-count fs-12">{{ $count }}</span>)
                    </span>
                </a>
            </div>

            <!-- Notifications -->
            <div class="col">
                <a href="{{ route('customer.all-notifications') }}"
                    class="us-name d-block text-center pb-2 pt-3 {{ areActiveRoutes(['customer.all-notifications'], 'svg-active') }}">
                    <span class="d-inline-block position-relative px-2">
                        <i class="las la-bell fs-20"></i>
                        @if (Auth::check() && count(Auth::user()->unreadNotifications) > 0)
                            <span
                                class="badge badge-sm badge-dot badge-circle badge-primary position-absolute absolute-top-right"
                                style="right: 5px;top: -2px;"></span>
                        @endif
                    </span>
                    <span
                        class="d-block mt-1 fs-12 fw-600 text-reset {{ areActiveRoutes(['customer.all-notifications'], 'text-primary') }}">{{ translate('Notifications') }}</span>
                </a>
            </div>
        @endif

        <!-- Account -->
        <div class="col">
            @if (Auth::check())
                @if (isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="us-name d-block text-center pb-2 pt-3">
                        <span class="d-block mx-auto">
                            @if ($user->avatar_original != null)
                                <img src="{{ $user_avatar }}" alt="{{ translate('avatar') }}"
                                    class="rounded-circle size-20px">
                            @else
                                <img src="{{ static_asset('assets/img/avatar-place.png') }}"
                                    alt="{{ translate('avatar') }}" class="rounded-circle size-20px">
                            @endif
                        </span>
                        <span class="d-block mt-1 fs-12 fw-600 text-reset">{{ translate('My Account') }}</span>
                    </a>
                @elseif(isSeller())
                    <a href="{{ route('dashboard') }}" class="us-name d-block text-center pb-2 pt-3">
                        <span class="d-block mx-auto">
                            @if ($user->avatar_original != null)
                                <img src="{{ $user_avatar }}" alt="{{ translate('avatar') }}"
                                    class="rounded-circle size-20px">
                            @else
                                <img src="{{ static_asset('assets/img/avatar-place.png') }}"
                                    alt="{{ translate('avatar') }}" class="rounded-circle size-20px">
                            @endif
                        </span>
                        <span class="d-block mt-1 fs-12 fw-600 text-reset">{{ translate('My Account') }}</span>
                    </a>
                @else
                    <a href="javascript:void(0)" class="us-name d-block text-center pb-2 pt-3 mobile-side-nav-thumb"
                        data-toggle="class-toggle" data-backdrop="static" data-target=".aiz-mobile-side-nav">
                        <span class="d-block mx-auto">
                            @if ($user->avatar_original != null)
                                <img src="{{ $user_avatar }}" alt="{{ translate('avatar') }}"
                                    class="rounded-circle size-20px">
                            @else
                                <img src="{{ static_asset('assets/img/avatar-place.png') }}"
                                    alt="{{ translate('avatar') }}" class="rounded-circle size-20px">
                            @endif
                        </span>
                        <span class="d-block mt-1 fs-12 fw-600 text-reset">{{ translate('My Account') }}</span>
                    </a>
                @endif
            @else
                <a href="{{ route('user.login') }}" class="us-name d-block text-center pb-2 pt-3">
                    <i class="las la-user fs-20"></i>
                    <span class="d-block mt-1 fs-12 fw-600 text-reset">{{ translate('My Account') }}</span>
                </a>
            @endif
        </div>

    </div>
</div>

@if (Auth::check() && auth()->user()->user_type == 'customer')
    <!-- User Side nav -->
    <div class="aiz-mobile-side-nav collapse-sidebar-wrap sidebar-xl d-xl-none z-1035">
        <div class="overlay dark c-pointer overlay-fixed" data-toggle="class-toggle" data-backdrop="static"
            data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb"></div>
        <div class="collapse-sidebar bg-white">
            @include('frontend.inc.user_side_nav')
        </div>
    </div>
@endif
{{-- <!-- Fixed Mobile-menu Section -->
            <div class="fixed-mobile-menu">
                <ul class="header__top-account">
                    <li>
                        <a href="{{ route('home') }}">
                            <i class="las la-home"></i>
                            <span class="us-name">{{ translate('Home') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('compare') }}">
                            <i class="las la-exchange-alt"></i>
                            <span class="us-name">{{ translate('Compare') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('wishlist') }}">
                            <i class="lar la-heart"></i>
                            <span class="us-name">{{ translate('Wishlist') }}</span>
                        </a>
                    </li>
                    <li class="cart-areas">
                        <div class="dropdown position-relative">
                            <button class="dropdown-toggle" type="button">
                                <i class="las la-shopping-cart"></i>
                                <span class="us-name">Cart</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button type="button" class="dropdown-item titls">
                                    Shopping Cart
                                </button>
                                <button type="button" class="dropdown-item">
                                    Your cart is currently empty.
                                </button>
                                <button type="button" class="dropdown-item">

                                </button>
                                <button type="button" class="dropdown-item">

                                </button>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#">
                            <i class="las la-user"></i>
                            <span class="us-name">Account</span>
                        </a>
                    </li>
                </ul>
             </div>
            <!-- Fixed Mobile-menu Section -->
 --}}
