@php
    $cart_added = [];
@endphp
<div class="aiz-card-box h-180px h-md-200px h-lg-280px hov-scale-img">
    <div class="position-relative h-100px h-md-120px h-lg-170px overflow-hidden">
        @php
            $product_url = route('product', $product->slug);
            if ($product->auction_product == 1) {
                $product_url = route('auction-product', $product->slug);
            }
        @endphp
        <!-- Image -->
        <a href="{{ $product_url }}" class="d-block h-100">
            <img class="lazyload mx-auto img-fit has-transition"
                src="{{ get_image($product->thumbnail) }}"
                alt="{{ $product->getTranslation('name') }}" title="{{ $product->getTranslation('name') }}"
                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
        </a>
        <!-- Discount percentage tag -->
        @if (discount_in_percentage($product) > 0)
            <span class="absolute-top-left bg-primary ml-1 mt-1 fs-11 fw-700 text-white w-35px text-center rounded-1"
                style="padding-top:2px;padding-bottom:2px;">-{{ discount_in_percentage($product) }}%</span>
        @endif
        <!-- Wholesale tag -->
        @if ($product->wholesale_product)
            <span class="absolute-top-left fs-11 text-white fw-600 px-2 lh-1-8 ml-1 mt-1 rounded-1"
                style="background-color: #514564; @if (discount_in_percentage($product) > 0) top:25px; @endif">
                {{ translate('Wholesale') }}
            </span>
        @endif
        @if ($product->auction_product == 0)
            <div class="absolute-top-right aiz-p-hov-icon">
                <!-- wishlisht icons -->
                <a href="javascript:void(0)" class="hov-svg-white" onclick="addToWishList({{ $product->id }})"
                    data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" data-placement="bottom">
                    <i class="lar la-heart"></i>
                </a>
                <!-- compare icons -->
                <a href="javascript:void(0)" class="hov-svg-white" onclick="addToCompare({{ $product->id }})"
                    data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" data-placement="bottom">
                    <i class="las la-exchange-alt"></i>
                </a>
                <!-- cart icons -->
                <a href="javascript:void(0)" class="hov-svg-white" onclick="showAddToCartModal({{ $product->id }})"
                    data-toggle="tooltip" data-title="{{ translate('Add to Cart') }}" data-placement="bottom">
                    <i class="las la-shopping-cart"></i>
                </a>
            </div>
        @endif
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
            <a class="cart-btn absolute-bottom-left w-100 h-35px aiz-p-hov-icon text-white fs-13 fw-700 d-flex flex-column justify-content-center align-items-center @if (in_array($product->id, $cart_added)) active @endif"
                href="javascript:void(0)" onclick="bid_single_modal({{ $product->id }}, {{ $min_bid_amount }})">
                <span class="cart-btn-text">{{ translate('Place Bid') }}</span>
                <span><i class="las la-2x la-gavel"></i></span>
            </a>
        @endif
    </div>

    <div class="py-2 text-left">
        <!-- Product name -->
        <h3 class="fs-14 fw-400 text-truncate-2 lh-1-2 mb-0 h-35px">
            <a href="{{ $product_url }}" class="d-block text-reset hov-text-primary"
                title="{{ $product->getTranslation('name') }}">{{ $product->getTranslation('name') }}</a>
        </h3>
        <!-- reviews -->
        <div class="w-100 w-sm-auto d-flex flex-wrap align-items-center mt-1">
            @php
                $total_reviews = 0;
                $total_reviews += $product->reviews->where('status', 1)->count();
            @endphp
            <span class="rating rating-sm">
                {{ renderStarRating($product->rating) }}
            </span>
            <span class="ml-1 fs-12">({{ $total_reviews }})</span>
        </div>
        <div class="fs-14 d-flex mt-2">
            @if ($product->auction_product == 0)
                <!-- price -->
                <span class="fw-700 text-primary">{{ home_discounted_base_price($product) }}</span>
                <!-- Previous price -->
                @if (home_base_price($product) != home_discounted_base_price($product))
                    <del class="fw-400 text-secondary ml-2">{{ home_base_price($product) }}</del>
                @endif
            @endif
            @if ($product->auction_product == 1)
                <!-- Bid Amount -->
                <div class="">
                    <span class="fw-700 text-primary">{{ single_price($product->starting_bid) }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
