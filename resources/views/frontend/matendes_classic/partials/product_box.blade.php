<div class="product-card position-relative overflow-hidden shadow-none p-3 mb-0">
    <a href="{{ route('product', $product->slug) }}" class="d-block hov-scale-img overflow-hidden">
        @if (discount_in_percentage($product) > 0)
            <span class="tag">-{{ discount_in_percentage($product) }}%</span>
        @endif
        <div class="product-image h-230px h-lg-250px w-100 overflow-hidden">
            <img src="{{ get_image($product->thumbnail) }}"
                alt="{{ $product->getTranslation('name') }}" class="img-fit h-100 has-transition">
        </div>
        <div class="quick-adding">
            <a href="javascript:void(0)" class="quick-cart" onclick="addToWishList({{ $product->id }})"
                data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" data-placement="left">
                <i class="lar la-heart"></i>
            </a>
            <a href="{{ route('product', $product->slug) }}" class="quick-cart" data-toggle="tooltip"
                data-title="{{ translate('View') }}" data-placement="left">
                <i class="lar la-eye"></i>
            </a>
            <a href="javascript:void(0)" class="quick-cart" onclick="addToCompare({{ $product->id }})"
                data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" data-placement="left">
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
                    class="quick-cart" data-toggle="tooltip" data-title="{{ translate('Bid') }}" data-placement="left">
                    <i class="las la-gavel"></i>
                </a>
            @else
                <a href="javascript:void(0)" onclick="showAddToCartModal({{ $product->id }})" class="quick-cart"
                    data-toggle="tooltip" data-title="{{ translate('Add to Cart') }}" data-placement="left">
                    <i class="las la-shopping-cart"></i>
                </a>
            @endif

        </div>
        <div class="product-info">
            <p class="category">{{ $product->main_category->getTranslation('name') }}</p>
            <a href="{{ route('product', $product->slug) }}" class="title">{{ $product->getTranslation('name') }}</a>
            <div class="ratings">
                <span><i class="las la-star"></i></span>
                <span><i class="las la-star"></i></span>
                <span><i class="las la-star"></i></span>
                <span><i class="las la-star"></i></span>
                <span><i class="las la-star"></i></span>
                <span>{{ '[' . $product->reviews->count() . ']' }}</span>
            </div>
            <p class="price mb-0">
                {{ home_discounted_base_price($product) }}
                @if (home_base_price($product) != home_discounted_base_price($product))
                    <del>{{ home_base_price($product) }}</del>
                @endif
            </p>
        </div>
    </a>
</div>
