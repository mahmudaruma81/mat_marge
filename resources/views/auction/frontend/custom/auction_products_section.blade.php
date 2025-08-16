<div class="container">
    <!-- Top Section -->
    <div class="flash_header">
        <h2 class="wow fadeInRight" data-wow-delay=".3s">
            {{ translate('Auction') }} <span>{{ translate('Products') }}</span>
        </h2>
        <a href="{{ route('auction_products.all') }}" class="auction-btn wow fadeInRight" data-wow-delay=".5s">
           {{ translate('View All Products') }}
            <i class="las la-arrow-right"></i>
        </a>
    </div>
    <!-- Products Section -->

        @php
            $products = get_auction_products(6, null);
        @endphp
        <div class="auction-wrapper">
            <div class="swiper auction-allitems position-relative">
                <div class="swiper-wrapper">
                    @foreach ($products as $key => $product)

                            <div class="swiper-slide wow fadeInUp" data-wow-delay=".3s">
                                <div class="flash-deals-item">
                                    <a href="{{ route('auction-product', $product->slug) }}" class="thumb position-relative">
                                        <img class="lazyload" src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                    data-src="{{ uploaded_asset($product->thumbnail_img) }}"
                                                    alt="{{ $product->getTranslation('name') }}"
                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    </a>
                                    <div class="quick-adding">

                                        <a href="#" class="quick-cart">
                                            <i class="las la-gavel"></i>
                                        </a>
                                    </div>
                                    <div class="col py-3 content">
                                        <h6>
                                            <a href="{{ route('auction-product', $product->slug) }}">
                                                {{ $product->getTranslation('name') }}
                                            </a>
                                        </h6>

                                        <div class="fs-14">
                                            <span class="text-secondary">{{ translate('Starting Bid') }}</span><br>
                                            <span class="fw-700 text-primary">{{ single_price($product->starting_bid) }}</span>
                                        </div>
                                         @php
                                            $highest_bid = $product->bids->max('amount');
                                            $min_bid_amount =
                                                $highest_bid != null ? $highest_bid + 1 : $product->starting_bid;
                                        @endphp
                                        <button class="btn btn-primary btn-sm rounded-2 py-1 mt-2"
                                            onclick="bid_single_modal({{ $product->id }}, {{ $min_bid_amount }})"><i class="las la-gavel"></i> {{ translate('Place Bid') }}</button>
                                    </div>

                                </div>
                            </div>

                    @endforeach

                </div>
            </div>

        </div>

</div>
