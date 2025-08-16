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
                <div class="col-lg-6 text-lg-left text-center">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Search results') }}</h1>
                </div>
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

    <!-- All Faqs -->
    <section class="mb-4">
        <div class="container">
            <p class="fs-16 fw-400 selected">{{ translate('Articles') }}</p>
            @forelse ($faqs as $faq)
            <div class="px-4 m-0 card border-0 shadow-sm mb-3">
                <a href="{{ route('faq.details', $faq->id) }}" class="text-reset p-sm-1 text-hover-underline">
                    <p class="fs-14 fw-500 text-primary mt-2">{{ $faq->question }}</p>
                </a>
                <p class="fs-14 text-muted">{{ Str::words(strip_tags($faq->answer), 20) }}</p>
            </div>
            @empty
            <p class="py-5 px-3 text-center fs-16">{{ translate('There is no article found') }}</p>
            @endforelse
            <div class="aiz-pagination">
                {{ $faqs->appends(request()->input())->links() }}
            </div>
        </div>
    </section>
@endsection
