@if (count($newest_products) > 0)
    @php
        $new_products_section_bg = get_setting('new_products_section_bg_color');
    @endphp
    <section class="mt-3 mt-md-4 mb-3 mb-md-4">
        <div class="container">
            <div class="p-3 p-md-2rem rounded-2 @if(get_setting('new_products_section_outline') == 1) border @endif" style="background: {{ $new_products_section_bg != null ? $new_products_section_bg : '#ffffff' }}; border-color: {{ get_setting('new_products_section_outline_color') }} !important; padding-bottom: 0 !important;">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="">{{ translate('Recent Uploaded') }}</span>
                    </h3>
                    <!-- Links -->
                    <a class="fs-10 fs-md-12 fw-700 text-primary animate-underline-primary" href="{{ route('search',['sort_by'=>'newest']) }}">{{ translate('See All Products') }}</a>
                </div>
                <!-- Products Section -->
                <div class="px-sm-3">
                    <div class="aiz-carousel sm-gutters-16 arrow-inactive-none arrow-x-0" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3" data-sm-items="2" data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                        @foreach ($newest_products as $key => $product)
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
