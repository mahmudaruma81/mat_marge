@extends('frontend.layouts.app')

@section('content')

<style>
    
</style>

<!-- Search -->
<section class="mb-2 py-2" style="background-color: #CC1611">
    <div class="container">
        <div class="row">
            <div class="col text-lg-left text-center">
                <div class="border-md-nonea">
                    <div class="container">
                        <div class="d-flex flex-column flex-lg-row align-items-center">
                            <!-- Categories List -->
                            <div class="col-md-8 w-100 d-flex align-items-center justify-content-center justify-content-lg-start h-100 mb-3 mb-lg-0">
                                <ul class="list-inline mb-0 pl-0 hor-swipe c-scrollbar-light text-center">
                                    @foreach($allcategories as $allcategory)
                                    <li class="list-inline-item mr-2 animate-underline-white">
                                        <a href="{{ route('faq.category', $allcategory->id) }}"
                                           class="fs-13 px-3 py-2 d-inline-block fw-700 header_menu_links text-white">
                                            {{$allcategory->name}}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Search Container -->
                            <div class="col-md-4 search-container text-center w-100">
                                <form action="{{ route('faq.search') }}" method="GET" class="stop-propagation">
                                    <div class="search-box position-relative d-inline-block w-100">
                                        <input type="text" name="query" id="faqsearch" 
                                               class="form-control" placeholder="What are you looking for?" 
                                               autocomplete="off">
                                        <span class="search-icon position-absolute">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.442 1.098a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
                                            </svg>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
/* Styling for the suggestions box on mobile */
.suggestions-box {
    background: white;
    border: 1px solid #ddd;
    border-radius: 5px;
    max-height: 200px;
    overflow-y: auto;
    width: 100%; /* Full width on smaller screens */
}

/* Adjust padding and margin for mobile */
@media (max-width: 576px) {
    .search-box input {
        padding: 10px;
        font-size: 14px;
    }
    .search-container {
        width: 100%;
    }
    .search-container form {
        margin: 0 auto;
    }
}
</style>


<!-- Breadcrumb -->
<section class="mb-4 pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 text-lg-left text-center">
                <h1 class="fw-700 fs-20 fs-md-24 text-dark"></h1>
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
        <div class="row mt-4">
            <!-- Sidebar for categories -->
            <div class="col-2">
                <p class="fs-16 fw-700">{{ translate('Search results') }}</p>
                <p class="fs-16">{{ translate('Articles') }}</p>
            </div>

            <!-- Main content area for FAQs -->
            <div class="col-md-10">
                <p class="fs-16 fw-400 selected">{{ translate('Articles') }}</p>
                @foreach ($faqs as $faq)
                <div class="px-4 m-0 card border-0 shadow-sm mb-3">
                    <a href="{{ route('faq.details', $faq->id) }}" class="text-reset p-sm-1 text-hover-underline">
                        <p class="fs-14 fw-500 text-primary mt-2">{{ $faq->question }}</p>
                    </a>
                    <p class="fs-14 text-muted">{{ Str::words(strip_tags($faq->answer), 20) }}</p>
                </div>
                @endforeach
                <div class="aiz-pagination">
                    {{ $faqs->appends(request()->input())->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
