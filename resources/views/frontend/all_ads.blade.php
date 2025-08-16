@extends('frontend.layouts.app')

@section('content')
<section class="mb-5 mt-3">
    <style>
        .advertisement{

        }
        .advertisement::before{
            content: "View"
        }
    </style>
    <div class="container">
        <!-- Top Section -->
        <div class="pt-2 pt-lg-4 mb-2 mb-lg-4">
            <!-- Title -->
            <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Advertisement Campaign') }}</h1>
        </div>
        <!-- ads Section -->
        {{-- <div class="row gutters-16">
            @foreach ($ads as $key => $ad)
                <div class="col-lg-6 py-3">
                    <a href="{{ route('ads-details', encrypt($ad->id)) }}"
                        class="d-block h-lg-300px h-xxl-350px overflow-hidden hov-scale-img home-category-banner">
                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                        data-src="{{ uploaded_asset($ad->banner) }}"
                        alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition"
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                    </a>
                </div>
            @endforeach
        </div> --}}
        <div class="row gutters-10">
            @foreach ($ads as $ad)
            <div class="col-sm-6 col-lg-3 py-3">
                <div class="rounded-3 overflow-hidden bg-light shadow-md has-transition hov-shadow-lg hov-scale-img">
                    <div class="h-200px w-100 overflow-hidden mb-3">
                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                            data-src="{{ uploaded_asset($ad->banner) }}" alt="{{ env('APP_NAME') }} promo"
                            class="img-fit lazyload h-100 has-transition"
                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                    </div>
                    <h4 class="fs-20 fw-600 mt-4 mb-2 text-truncate-1 px-3">{{ $ad->name }}</h4>
                    <p class="fs-16 fw-400 mb-3 px-3 text-muted">
                        <i class="las la-stopwatch fs-20 text-dark"></i>
                        {{ date('d M Y, H:i:s', strtotime($ad->ends_at)) }}
                    </p>
                    <div class="text-left mb-4 px-3">
                        <a href="{{ route('ads-details', encrypt($ad->id)) }}"
                            class="btn btn-sm btn-dark text-uppercase" style="border-radius: 24px">
                            {{ translate('See Products') }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
