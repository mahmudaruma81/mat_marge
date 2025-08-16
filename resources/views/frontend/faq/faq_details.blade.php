@extends('frontend.layouts.app')

@section('content')

    <style>
        .search-bar{
            position: relative;
        }
        .search-bar input{
            height: 50px;
            border-radius: 30px;
        }

        .search-bar input:focus {
            box-shadow: none;
            border: 0;
        }
        .search-bar .search-icon {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .search-bar .search-icon svg {
            width: 20px;
            height: 20px;
        }
    </style>

    <!-- Search -->
    @include('frontend.faq.faq_search_form')

    <!-- Breadcrumb -->
    <section class="mb-4 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-lg-left text-center"></div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0">
                        <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item text-center">
                            <a class="text-reset" href="{{ route('faq.list') }}">{{ translate('Faqs') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- related faqs -->
    <section class="mb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-8 text-lg-left text-center">
                    <div class="h2">
                        {{ $faq?->question }}
                    </div>
                    <div class="description">
                        {!! $faq?->answer !!}
                    </div>
                </div>
                <div class="col-md-4 card">
                    <p class="text-dark fs-16 fw-700 mt-4"> {{ translate('Articles more read ') }}</p>
                    <div class="col m-0 p-0 border-bottom ">
                        @if ($faqs != null)
                            @foreach ($faqs as $faq)
                            <p class="mb-3">
                                <a href="{{ route('faq.details', $faq->id) }}" class="fs-12 fw-400 text-reset animate-underline-primary">
                                    {{ $faq->question }}
                                </a>
                            </p>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
