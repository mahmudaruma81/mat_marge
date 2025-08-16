@extends('frontend.layouts.app')

@section('meta_title'){{ $page->meta_title }}@stop

@section('meta_description'){{ $page->meta_description }}@stop

@section('meta_keywords'){{ $page->tags }}@stop

@section('meta')
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="{{ $page->meta_title }}">
    <meta itemprop="description" content="{{ $page->meta_description }}">
    <meta itemprop="image" content="{{ uploaded_asset($page->meta_image) }}">

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="website">
    <meta name="twitter:site" content="@publisher_handle">
    <meta name="twitter:title" content="{{ $page->meta_title }}">
    <meta name="twitter:description" content="{{ $page->meta_description }}">
    <meta name="twitter:creator" content="@author_handle">
    <meta name="twitter:image" content="{{ uploaded_asset($page->meta_image) }}">

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $page->meta_title }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ URL($page->slug) }}" />
    <meta property="og:image" content="{{ uploaded_asset($page->meta_image) }}" />
    <meta property="og:description" content="{{ $page->meta_description }}" />
    <meta property="og:site_name" content="{{ env('APP_NAME') }}" />
@endsection

@section('content')
<section class="pt-4 my-4">
    @php
        $lang = str_replace('_', '-', app()->getLocale());
        $content = json_decode($page->getTranslation('content', $lang));
    @endphp
    <div class="container">
        <!-- Page Header -->
        <div class="mb-5 mb-lg-0 p-3 p-md-4 p-xl-5 h-100 bg-primary rounded-3">
            <div class="mb-lg-5 pb-lg-5">
                <h1 class="fs-36 fw-700 mb-3 text-white">{{ translate('Get In Touch') }}</h1>
                <p class="fs-18 fw-400 mb-0 text-white">{{ translate("We'd love to hear from you. Here's how you can reach us.") }}</p>
            </div>
        </div>

        <style>
            @media (min-width: 992px){
                .support-section{
                    margin-top: -80px;
                }
            }
        </style>
        <!-- Help Options -->
        <div class="px-lg-5 support-section">
            <div class="row mb-5">
                <!-- Laravel Support -->
                <div class="col-lg-6 pb-4 pb-lg-0">
                    <div class="p-4 h-100 bg-white border rounded-3 text-center shadow-lg">
                        <div class="p-3 mb-4 border border-3 border-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="las la-headset text-danger" style="font-size: 64px;"></i>
                        </div>
                        <p class="fs-18">
                            {{ translate('If you need help with') . ' ' . config('app.name') . ', ' . translate('consult the') }}
                            <a class="text-decoration-underline text-danger" href="{{ route('help-center.index') }}">
                                {{ translate('Help Center page') }}
                            </a>
                            {{ translate(" and its FAQ section, or use the contact form in the bottom right corner.") }}
                        </p>
                    </div>
                </div>

                <!-- Account Support -->
                <div class="col-lg-6">
                    <div class="p-4 h-100 bg-white border rounded-3 text-center shadow-lg">
                        <div class="p-3 mb-4 border border-3 border-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="las la-user-circle text-danger" style="font-size: 64px;"></i>
                        </div>
                        <p class="fs-18">
                            {{ translate('If you need help with your account, promotions, rules or policies, please visit the') }}
                            <a class="text-decoration-underline text-danger" href="{{ route('faq.list') }}">
                                {{ translate('FAQ page') }}
                            </a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Direct Email -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <p class="fs-18 text-dark mb-3">
                    {{ translate('Or, send us a direct email with your query') }}
                </p>
                <a href="{{ url('contact-us') }}" class="btn btn-lg text-white" style="background-color: #f3443b; border-radius: 24px;">
                    {{ translate('Contact Us') }}
                </a>
                <p class="fs-16 text-muted mt-2">Mon–Sat, 6am–8pm</p>
            </div>
        </div>
    </div>
</section>
@endsection
