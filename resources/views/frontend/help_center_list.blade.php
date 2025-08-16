@extends('frontend.layouts.help_center_layout')

@section('content')
    <!-- Search -->
    <section class="container text-center pt-5 pb-3">
        <h2 class="fs-36">{{ translate('How can we help you today?') }}</h2>
        <form action="{{ route('help-center.index') }}" method="GET">
            <div class="search-bar input-group mt-4">
                <input type="text" class="form-control fs-18" placeholder="{{ translate('Search for articles...') }}" name="search" value="{{ $query }}" aria-label="Search">
                <button class="btn" type="button"><i class="las la-search la-flip-horizontal la-2x text-white"></i></button>
            </div>
        </form>
    </section>


    <!-- Help Category Articles -->
    <section class="container pt-5 pb-3">
        <div class="row gutters-16">
            <div class="col-md-8 text-left">
                    <h3 class="mb-4">{{ $help_center_category->name }}</h3>
                    @foreach ($help_center_category->questions as $help_center_question)
                    <a href="{{ route('help-center.details', encrypt($help_center_question->id)) }}" class="d-block text-reset hov-text-primary">
                        <div class="card-section d-flex align-items-center my-3">
                            <div class="rounded-icon"><i class="las la-question-circle"></i></div>
                            <p class="mb-0 fs-15 ml-3">{{ $help_center_question->title }}</p>
                        </div>
                    </a>
                    @endforeach
            </div>
            <div class="col-md-4 pt-md-5">
                <div class="card-section">
                    <h5>{{ translate('More Topics') }}</h5>
                    <ul class="list-unstyled">
                        @foreach ($help_center_categories as $category)
                        <li class="py-2">
                            <a href="{{ route('help-center.list', encrypt($category->id)) }}" class="fs-14 text-gray hov-text-dark animate-underline-primary">{{ $category->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
