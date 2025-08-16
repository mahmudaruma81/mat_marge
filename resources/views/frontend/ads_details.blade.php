@extends('frontend.layouts.app')

@section('content')
<section class="mb-5 mt-3">
    <div class="container">
        @if($ad->status == 1 && $ad->is_active
            &&  date('Y-m-d') >= $ad->starts_at &&  date('Y-m-d') <= $ad->ends_at)
            <!-- Top Section -->
            <div class="pt-2 pt-lg-4 mb-2 mb-lg-4">
                <!-- Title -->
                <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ $ad->name }}</h1>
            </div>
            <!-- Ad Baner -->
            <div class="mb-4 overflow-hidden hov-scale-img">
                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                    data-src="{{ uploaded_asset($ad->banner) }}"
                    alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition"
                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
            </div>
            <!-- Products Section -->
            <div class="px-3">
                <div class="row row-cols-xxl-6 row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2 gutters-16 border-top border-left">
                    @foreach ($ad->products as $key => $product)
                        <div class="col text-center border-right border-bottom has-transition hov-shadow-out z-1">
                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center text-dark">
                <h1 class="h3 my-4">{{ $ad->name }}</h1>
                <p class="h4">{{  translate('This Promotion has been expired.') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
