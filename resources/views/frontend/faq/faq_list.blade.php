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
                    <h1 class="fw-700 fs-20 fs-md-24 fs-lg-36 text-dark mb-4">{{ translate('Frequently Asked Questions') }}</h1>
                    @foreach ($random_faqs as $faq)
                        <div class="mb-4">
                            <a class="text-reset hov-text-primary fs-16" style="text-decoration: underline;"
                                href="{{ route('faq.details', $faq->id) }}">{{ $faq->question }}</a>
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a class="text-reset has-transition opacity-60 hov-opacity-100" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            {{ translate('All Faqs') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- All Faqs -->
    <section class="mb-4">
        <div class="container">
            <div class="row  gutters-16">
                @foreach ($faqcategories as $faq_category)
                    <div class="col-md-4 mb-2rem">
                        <div class="card text-center px-3 py-4 border bg-light rounded-3 h-100">
                            <img src="{{ uploaded_asset($faq_category->image) }}" class="card-img-top d-block mx-auto"
                                alt="{{ $faq_category->name }}" style="width: 48px; height: 48px;">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <a href="{{ route('faq.category', $faq_category->id) }}" class=" fs-16 fw-600 text-reset hov-text-primary">
                                        {{ $faq_category->name }}
                                    </a>
                                </h5>
                                <div class="mb-4">
                                    @foreach ($faq_category->faqs->take(3) as $faq)
                                    <p class="card-text mb-2">
                                        <a class="fs-13 text-reset animate-underline-primary"
                                            href="{{ route('faq.details', $faq->id) }}">{{ $faq->question }}</a>
                                    </p>
                                    @endforeach
                                </div>
                                @if(count($faq_category->faqs) > 3)
                                <a href="{{ route('faq.category', $faq_category->id) }}" class="visit-btn text-reset fw-700">
                                    <span class="button-text"><u>{{ translate('See More') }}</u></span>
                                    <span class="icon-arrow"></span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

@section('script')
<script>
$(document).ready(function () {
    $('#search').on('keyup', function () {
        let query = $(this).val();

        // Logging the user input
        console.log("User typed:", query);

        // Split query into words and count them
        let words = query.trim().split(/\s+/).filter(word => word.length > 0);

        // Proceed only if the user has entered 3 or more words
        if (words.length >= 3) {
            $.ajax({
                url: "{{ route('faq.search') }}",
                type: "GET",
                data: { query: query },
                success: function (data) {
                    console.log("Suggestions received:", data);
                    let suggestionsBox = $('#suggestions');
                    suggestionsBox.html('');
                    if (data.length > 0) {
                        data.forEach(item => {
                            suggestionsBox.append(`<div class="suggestions-item">${item}</div>`);
                        });
                        suggestionsBox.removeClass('d-none');
                    } else {
                        suggestionsBox.addClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", error);
                }
            });
        } else {
            $('#suggestions').addClass('d-none');
        }
    });

    // Handle click on suggestion item
    $(document).on('click', '.suggestions-item', function () {
        $('#search').val($(this).text());
        $('#suggestions').addClass('d-none');
    });

    // Hide suggestions when clicking outside
    $(document).click(function (e) {
        if (!$(e.target).closest('.search-box').length) {
            $('#suggestions').addClass('d-none');
        }
    });
});
</script>
@endsection
