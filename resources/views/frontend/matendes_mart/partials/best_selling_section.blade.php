@php
    $best_selling_products = get_best_selling_products(20);
    $best_selling_section_bg = get_setting('best_selling_section_bg_color');
@endphp
@if (get_setting('best_selling') == 1 && count($best_selling_products) > 0)
    <section class="mt-3 mt-md-4 mb-3 mb-md-4">
        <div class="container">
            <div class="p-3 p-md-2rem rounded-2 @if(get_setting('best_selling_section_outline') == 1) border @endif" style="background: {{ $best_selling_section_bg != null ? $best_selling_section_bg : '#ffffff' }}; border-color: {{ get_setting('best_selling_section_outline_color') }} !important; padding-bottom: 0 !important;">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Best Selling') }}</span>
                    </h3>
                    <!-- Links -->
                    <div class="d-flex">
                        <a type="button" class="arrow-prev slide-arrow link-disable text-white bg-primary mr-2 p-1" onclick="clickToSlide('slick-prev','section_best_selling')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                        <a type="button" class="arrow-next slide-arrow text-white bg-primary ml-2 p-1" onclick="clickToSlide('slick-next','section_best_selling')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                    </div>
                </div>
                <!-- Product Section -->
                <div class="px-sm-3">
                    <div class="aiz-carousel sm-gutters-16 arrow-none" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3" data-sm-items="2" data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                        @foreach ($best_selling_products as $key => $product)
                        <div class="carousel-box position-relative px-3 has-transition hov-shadow-out">
                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
