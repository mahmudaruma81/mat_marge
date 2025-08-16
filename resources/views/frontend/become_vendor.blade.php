@extends('frontend.layouts.app')

@section('content')
    <style>
        /* intro_section */
        .intro_section{
            margin-top: 100px !important;
            background: var(--primary);
            border-bottom: 10px solid var(--primary);
        }
        .intro_section_content{
            border-bottom-right-radius: 30%;
        }

        .visit-btn-bottom{
            position: absolute;
            bottom: 1rem;
        }
        .accordion>.card>.card-header{
            border-bottom: 0 !important;
        }

        @media only screen and (min-width: 768px) {
            .intro_section_content{
                border-bottom-right-radius: 50%;
            }
            .visit-btn-bottom{
                bottom: 1.5rem;
            }
        }
        @media only screen and (min-width: 992px) {
            .visit-btn-bottom{
                bottom: 2rem;
            }
        }
    </style>

    <!-- Introduction -->
    <section class="intro_section">
        <div class="h-100 w-100 py-5 text-center bg-white intro_section_content">
            <div class="container">
                <!-- title -->
                <h1 class="fs-48 fw-900">{{ $content ? $content->intro_title : '' }}</h1>
                <!-- subtitle -->
                <p class="fs-20 fw-400 mb-4">{{ $content ? $content->intro_subtitle : '' }}</p>
                <!-- register button -->
                <a href="{{ route('shops.create') }}"
                    class="btn btn-lg btn-outline-primary rounded-pill mt-3 mb-3 fw-600 border-primary border-width-3">
                    {{translate('Get Started Now')}}
                </a>
                <!-- intro -->
                <p class="fs-16">{{ $content ? $content->intro_short_note : '' }}</p>
            </div>
        </div>
    </section>

    <!-- Description -->
    <section class="description_section pt-5 bg-light">
        <div class="container">
            <!-- title -->
            <h1 class="fs-30 fw-700 text-dark mb-3 text-center px-md-7 px-lg-12">
                {{ $content ? $content->description_title : '' }}
            </h1>
            <div class="row">
                <div class="col-md-4">
                    <div class="h-100 p-3 p-md-4 p-lg-5 text-center">
                        <i class="las la-users mb-3 text-primary" style="font-size: 5rem;"></i>
                        <h3 class="fs-18 fw-900 h-50px text-dark mb-3">
                            {{ $content ? $content->description_box_1_title : '' }}
                        </h3>
                        <p class="fs-18 fw-400 text-gray">{{ $content ? $content->description_box_1_subtitle : '' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="h-100 p-3 p-md-4 p-lg-5 text-center">
                        <i class="las la-user-check mb-3 text-primary" style="font-size: 5rem;"></i>
                        <h3 class="fs-18 fw-900 h-50px text-dark mb-3">
                            {{ $content ? $content->description_box_2_title : '' }}
                        </h3>
                        <p class="fs-18 fw-400 text-gray">{{ $content ? $content->description_box_2_subtitle : '' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="h-100 p-3 p-md-4 p-lg-5 text-center">
                        <i class="las la-warehouse mb-3 text-primary" style="font-size: 5rem;"></i>
                        <h3 class="fs-18 fw-900 h-50px text-dark mb-3">
                            {{ $content ? $content->description_box_3_title : '' }}
                        </h3>
                        <p class="fs-18 fw-400 text-gray">{{ $content ? $content->description_box_3_subtitle : '' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benifits -->
    <section class="benifit_section py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="h-100 d-flex align-items-center">
                        <img class="h-100 w-100" src="{{ $content ? uploaded_asset($content->benifits_banner_image) : '' }}" alt="New Seller Incentives">
                    </div>
                </div>
                <div class="col">
                    <h1 class="fs-20 fs-lg-24 fs-xl-36 fw-900 text-dark">{{ $content ? $content->benifits_title : '' }}</h1>
                    <p class="fs-10 fs-lg-14 fs-xl-16 fw-400">{{ $content ? $content->benifits_subtitle : '' }}</p>
                    <div class="bg-soft-light p-3 rounded-3 mb-3">
                        @if($content)
                            @foreach(json_decode($content->benifits) as $benifits)
                            <div class="d-flex mb-2">
                                <span><i class="las la-check-circle fs-18 fs-lg-20 fs-xl-24 text-primary"></i></span>
                                <span class="ml-2 fs-10 fs-lg-14 fs-xl-16">{{ $benifits }}</span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-5">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="text-center text-md-right fs-15 mb-0">
                        {{ translate("Don't have a large number of products to sell?") }}
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-left">
                    <a href="{{ route('shops.create') }}" class="btn btn-outline fs-15 fw-700 border border-width-2 border-dark hov-bg-dark hov-text-white" style="border-radius: 24px;">{{ translate("Register to Beacome an individual Seller") }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    @if (count($featured_categories) > 0)
    <section class="category_section py-5 bg-light">
        <div class="container">
            <!-- title -->
            <h1 class="fs-36 fw-900 mb-3 text-center">{{ $content ? $content->category_title : '' }}</h1>
            <!-- subtitle -->
            <p class="fs-20 fw-400 mb-4 text-center">{{ $content ? $content->category_subtitle : '' }}</p>
            <!-- categories -->
            <div class="aiz-carousel gutters-10 slick-left arrow-inactive-none arrow-x-0" data-items="5" data-xxl-items="5" data-xl-items="4"
                data-lg-items="3" data-md-items="2" data-sm-items="1" data-xs-items="1" data-arrows="true">
                @foreach ($featured_categories as $key => $category)
                    @php
                        $category_name = $category->getTranslation('name');
                    @endphp
                    <div class="carousel-box">
                        <div class="card rounded-3 overflow-hidden">
                            <img class="card-img-top" src="{{ isset($category->bannerImage->file_name) ? my_asset($category->bannerImage->file_name) : static_asset('assets/img/placeholder.jpg') }}" alt="{{ $category->getTranslation('name') }}">
                            <div class="card-body">
                                <h5 class="card-title text-center fs-16 fw-700">{{ $category_name }}</h5>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQ -->
    <section class="faq_section py-5">
        <div class="container">
            <!-- title -->
            <h1 class="fs-36 fw-900 text-dark mb-3 text-center">{{ $content ? $content->faq_title : '' }}</h1>
            <!-- subtitle -->
            <p class="fs-20 fw-400 text-center">{{ $content ? $content->faq_subtitle : '' }}</p>
            <div>
                <div class="accordion" id="accordionFaq">
                    @if($content)
                        @foreach(json_decode($content->faq_question) as $key => $faq_question)
                        <div class="card mb-0">
                            <div class="card-header" id="heading_{{ $key }}">
                                <button class="btn btn-block text-left fs-16 fw-700 collapsed" type="button" data-toggle="collapse" data-target="#collapse_{{ $key }}" aria-expanded="true" aria-controls="collapse_{{ $key }}">
                                    {{ $faq_question }}
                                </button>
                                <i class="las la-plus fs-24 d-none"></i>
                                <i class="las la-minus fs-24 d-none"></i>
                            </div>

                            <div id="collapse_{{ $key }}" class="collapse" aria-labelledby="heading_{{ $key }}" data-parent="#accordionFaq">
                                <div class="card-body">
                                    {!! json_decode($content->faq_answer)[$key] !!}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Support -->
    <section class="support_section pt-5 pb-4 bg-light">
        <div class="container">
            <!-- title -->
            <h1 class="fs-36 fw-900 text-dark mb-3 text-center">{{ $content ? $content->support_title : '' }}</h1>
            <!-- subtitle -->
            <p class="fs-20 fw-400 text-center mb-3">{{ $content ? $content->support_subtitle : '' }}</p>
            <div class="row gutters-10">
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-center bg-white p-4 rounded-3">
                        <div class="p-4">
                            <i class="las la-sms text-primary" style="font-size: 5rem;"></i>
                        </div>
                        <div>
                            <h3 class="fs-20 fw-900 text-dark mb-2">{{ $content ? $content->support_box_1_title : '' }}</h3>
                            <p class="fs-16 fw-400 text-gray">{{ $content ? $content->support_box_1_subtitle : '' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-center bg-white p-4 rounded-3">
                        <div class="p-4">
                            <i class="las la-envelope text-primary" style="font-size: 5rem;"></i>
                        </div>
                        <div>
                            <h3 class="fs-20 fw-900 text-dark mb-2">{{ $content ? $content->support_box_2_title : '' }}</h3>
                            <p class="fs-16 fw-400 text-gray">{{ $content ? $content->support_box_2_subtitle : '' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-center bg-white p-4 rounded-3">
                        <div class="p-4">
                            <i class="las la-chart-bar text-primary" style="font-size: 5rem;"></i>
                        </div>
                        <div>
                            <h3 class="fs-20 fw-900 text-dark mb-2">{{ $content ? $content->support_box_3_title : '' }}</h3>
                            <p class="fs-16 fw-400 text-gray">{{ $content ? $content->support_box_3_subtitle : '' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-center bg-white p-4 rounded-3">
                        <div class="p-4">
                            <i class="las la-bullhorn text-primary" style="font-size: 5rem;"></i>
                        </div>
                        <div>
                            <h3 class="fs-20 fw-900 text-dark mb-2">{{ $content ? $content->support_box_4_title : '' }}</h3>
                            <p class="fs-16 fw-400 text-gray">{{ $content ? $content->support_box_4_subtitle : '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Conclusion -->
    <section class="conclusion_section my-5">
        <div class="container">
            <div class="p-3 p-md-4 p-lg-5 rounded-3 bg-primary">
                <!-- title -->
                <h1 class="fs-36 fw-900 text-white">{{ $content ? $content->conclusion_title : '' }}</h1>
                <!-- subtitle -->
                <p class="fs-18 fw-500 text-white">{{ $content ? $content->conclusion_subtitle : '' }}</p>
                <!-- register button -->
                <a href="{{ route('shops.create') }}"
                    class="btn btn-lg rounded-pill mt-3 mb-3 fw-600 border border-width-2 border-white hov-bg-white text-white hov-text-dark">
                    {{translate('Get Started Now')}}
                </a>
                <!-- intro -->
                <p class="text-white fs-16">{{ $content ? $content->conclusion_short_note : '' }}</p>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        $(document).ready(function(){
            if ($(".aiz-sticky-menubar-small") !== null) {
                var prevScrollpos = window.pageYOffset;
                window.onscroll = function() {
                    var currentScrollPos = window.pageYOffset;
                    if (prevScrollpos > currentScrollPos) {
                        $(".aiz-sticky-menubar-small").css('top', '0');
                    } else {
                        $(".aiz-sticky-menubar-small").css('top', '-60px');
                    }
                    prevScrollpos = currentScrollPos;
                }
            }

            $('.accordion .card .card-header button').each(function(){
                var $this = $(this);
                if ($this.hasClass('collapsed')) {
                    $this.siblings('.las.la-plus').removeClass('d-none');
                    $this.siblings('.las.la-minus').addClass('d-none');
                } else {
                    $this.siblings('.las.la-plus').addClass('d-none');
                    $this.siblings('.las.la-minus').removeClass('d-none');
                }
            });
        });

        $('.accordion .card .card-header button').on('click', function(){
            $('.accordion .card .card-header .las.la-plus').removeClass('d-none');
            $('.accordion .card .card-header .las.la-minus').addClass('d-none');
            var $this = $(this);
            if ($this.hasClass('collapsed')) {
                $this.siblings('.las.la-plus').addClass('d-none');
                $this.siblings('.las.la-minus').removeClass('d-none');
            }
        });
    </script>
@endsection
