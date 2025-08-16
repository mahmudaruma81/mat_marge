@if (get_setting('home_categories') != null)
    @php
        $home_categories = json_decode(get_setting('home_categories'));
        $categories = get_category($home_categories);
    @endphp
    @if (count($categories) > 0)


        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-5 col-sm-5">
                    <div class="today-offer-thumb wow fadeInRight">
                        <img src="{{ static_asset('assets/custom/') }}/img/deals/today-offer.png" alt="img">
                    </div>
                </div>
                <div class="col-lg-9 col-md-7 col-sm-7">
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
                                                    @include('frontend.custom.partials.product_box_1', [
                                                        'product' => $product,
                                                    ])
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

    @endif
@endif
