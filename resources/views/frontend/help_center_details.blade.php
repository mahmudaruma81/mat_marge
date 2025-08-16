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


    <!-- Help Center How it Works -->
    <section class="container pt-5 pb-3">
        <div class="row gutters-16">
            <div class="col-md-8 text-left">
                <div class="card-section">
                    <h2 class="mb-1">{{ $help_center->title }}</h2>
                    <div class="mb-4">
                        <small><strong><i class="las la-calendar fs-18"></i> </strong>{{ date('d M, Y', strtotime($help_center->created_at)) }}</small>
                    </div>
                    <div class="fs-16 text-gray">
                        {!! $help_center->details !!}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-section">
                    <h5>{{ translate('Related Articles') }}</h5>
                    <ul class="list-unstyled">
                        @foreach ($related_articles as $related_article)
                        <li class="py-2">
                            <a href="{{ route('help-center.details', encrypt($related_article->id)) }}" class="fs-14 text-gray hov-text-dark animate-underline-primary">{{ $related_article->title }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')

@endsection
