@if (get_setting('home_categories') != null)
    @php
        $home_categories = json_decode(get_setting('home_categories'));
        $categories = get_category($home_categories);
    @endphp
    @if (count($categories) > 0)
        <div class="py-3" style="background: {{ get_setting('home_categories_section_bg_color') }};">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mt-2 mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        {{-- <span class="">{{ translate('Category Wise Products') }}</span> --}}
                    </h3>
                </div>
            </div>
            @foreach ($categories as $category_key => $category)
                @php
                    $category_name = $category->getTranslation('name');
                @endphp

                <section class="py-3" style="">

                    <div class="container">
                        <h3 class="fs-16 fs-md-20 fw-700 mb-2 pb-4 mb-sm-0">
                            <span class="">{{ $category_name }}</span>
                        </h3>

                        <div class="px-3">
                            <div class="row gutters-16 p-3 p-sm-2rem rounded-2 overflow-hidden @if(get_setting('home_categories_content_outline') == 1) border @endif"
                                style="background: {{ get_setting('home_categories_content_bg_color') }}; border-color: {{ get_setting('home_categories_content_outline_color') }} !important;">
                                <!-- Home category banner & name -->

                                <div class="col-sm-6 col-md-auto pl-0 pr-0 pr-sm-3">
                                    <div class="h-100 w-100 w-md-250px w-lg-280px p-3 mx-auto border border-primary rounded-3">
                                        
                                        <a href="{{ route('products.category', $category->slug) }}" class="d-block h-220px h-sm-200px h-md-250px w-100 w-lg-auto  hov-scale-img rounded-3 mx-auto overflow-hidden">
                                            <img src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                alt="{{ $category_name }}"
                                                class="img-fit h-100 has-transition"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        </a>
                                        {{-- <p class="home-category-name fs-14 fw-600 text-rest text-center mt-2 mb-1">{{ $category_name }}</p> --}}
                                        <a href="{{ route('products.category', $category->slug) }}"
                                            class="d-block fs-14 fw-500 text-primary text-center">
                                            <u>{{ translate('View Products') }} <i class="las la-arrow-right"></i></u>
                                        </a>
                                    </div>
                                </div>
                                <!-- Category Products -->
                                <div class="col-xs-12 col-sm-6 col-md pl-0 pl-sm-3 w-100 overflow-hidden pr-0">
                                    <div class="aiz-carousel arrow-x-0 arrow-inactive-none" data-items="5"
                                        data-xxl-items="4" data-xl-items="3.5" data-lg-items="2.5" data-md-items="1.5" data-sm-items="1"
                                        data-xs-items="1.5" data-arrows='true' data-infinite='false'>
                                        @foreach (get_cached_products($category->id) as $product_key => $product)
                                            <div class="carousel-box px-3 position-relative has-transition hov-shadow-out">
                                                @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1', ['product' => $product])
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
@endif
