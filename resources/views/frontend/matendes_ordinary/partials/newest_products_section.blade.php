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
                <div class="row row-cols-xxl-6 row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2 gutters-10">
                    @foreach ($newest_products as $key => $product)
                    <div class="col position-relative px-10px has-transition hov-shadow-out">
                        @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
