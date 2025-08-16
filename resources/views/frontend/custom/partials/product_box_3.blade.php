@php
    $cart_added = [];
@endphp

    <style>
        .view-item{
            border:none!important;
            border-radius:0px!important;
            background: none!important;
        }
        .view-item:hover{
            transform:none!important;
        }
    </style>
<div class="swiper-slide wow fadeInUp" data-wow-delay=".3s">
    <div class="flash-deals-item view-item">
        @if ($product != null && $product->published != 0)
            @php
                $product_url = route('product', $product->slug);
                if ($product->auction_product == 1) {
                    $product_url = route('auction-product', $product->slug);
                }
            @endphp
            <div class="thumb position-relative" title="{{ $product->getTranslation('name') }}">
                <a href="{{ $product_url }}">
                    <img class="lazyload" src="{{ get_image($product->thumbnail) }}" alt="img">

                    <!-- Discount percentage tag -->
                    @if (discount_in_percentage($product) > 0)
                        <span class="off-badge">-{{ discount_in_percentage($product) }}%</span>
                    @endif
                    <!-- Wholesale tag -->
                    @if ($product->wholesale_product)
                        <span class="off-badge">
                            {{ translate('Wholesale') }}
                        </span>
                    @endif

                </a>
            </div>
            <div class="quick-adding">
                <a href="javascript:void(0)" class="quick-cart" onclick="addToWishList({{ $product->id }})">
                    <i class="lar la-heart"></i>
                </a>
                <a href="javascript:void(0)" class="quick-cart" onclick="showAddToCartModal({{ $product->id }})">
                    <i class="lar la-eye"></i>
                </a>
                <a href="javascript:void(0)" class="quick-cart" onclick="addToCompare({{ $product->id }})">
                    <i class="las la-exchange-alt"></i>
                </a>
                @if (
                    $product->auction_product == 1 &&
                        $product->auction_start_date <= strtotime('now') &&
                        $product->auction_end_date >= strtotime('now'))
                    <!-- Place Bid -->
                    @php
                        $carts = get_user_cart();
                        if (count($carts) > 0) {
                            $cart_added = $carts->pluck('product_id')->toArray();
                        }
                        $highest_bid = $product->bids->max('amount');
                        $min_bid_amount = $highest_bid != null ? $highest_bid + 1 : $product->starting_bid;
                    @endphp
                    <a href="javascript:void(0)" onclick="bid_single_modal({{ $product->id }}, {{ $min_bid_amount }})"
                        class="quick-cart">
                        <i class="las la-gavel"></i>
                    </a>
                @else
                    <a href="javascript:void(0)" onclick="showAddToCartModal({{ $product->id }})" class="quick-cart">
                        <i class="las la-shopping-cart"></i>
                    </a>
                @endif

            </div>
            <div class="content">
                <span class="deals-name">
                    {{ $product->main_category->getTranslation('name') }}
                </span>
                <h6>
                    <a href="{{ $product_url }}">
                        {{ mb_substr($product->getTranslation('name'), 0, 30) }}
                    </a>
                </h6>
                <!-- Review -->
                @if ($product->auction_product != 1)
                    <div>
                        @php
                            $total = 0;
                            $total += $product->reviews->count();
                        @endphp
                        <span class="rating rating-mr-2">
                            {{ renderStarRating($product->rating) }}
                        </span>
                        <span class="ml-1 opacity-50 fs-14">({{ $total }})</span>
                    </div>
                @endif
                <h4>

                    @if ($product->auction_product == 0)
                        <!-- Previous price -->
                        @if (home_base_price($product) != home_discounted_base_price($product))
                            <del>{{ home_base_price($product) }}</del>
                        @endif
                        <!-- price -->
                        {{ home_discounted_base_price($product) }}
                    @endif
                    @if ($product->auction_product == 1)
                        <!-- Bid Amount -->
                        {{ single_price($product->starting_bid) }}
                    @endif

                </h4>
            </div>
        @endif
    </div>
</div>
