@if (count(get_featured_products()) > 0)
        <div class="container">
            <div class="flash_header d-flex align-items-center justify-content-between flex-wrap gap-4">
                <h2 class="wow fadeInDown" data-wow-duration="1s">
                    {{ translate('Featured') }} <span>{{ translate('Products') }}</span>
                </h2>
            </div>
            <div class="swiper flash-deals-wrap02 position-relative">
                <div class="swiper-wrapper">
                    @foreach (get_featured_products() as $key => $product)
                        @include('frontend.custom.partials.product_box_1', [
                            'product' => $product,
                        ])
                    @endforeach

                </div>
                <div class="feature-btn-grp d-lg-none d-flex align-items-center justify-content-between">
                    <div class="cmn-stl sup-pre"><i class="las la-angle-left"></i></div>
                    <div class="cmn-stl sup-next"><i class="las la-angle-right"></i></div>
                </div>
            </div>
        </div>

@endif
