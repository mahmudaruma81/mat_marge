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

    <!-- Categories -->
    @if($query == null)
        <section class="container text-center pt-0 pb-3">
            <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-1 gutters-10 text-center mt-5">
                @foreach($help_center_links as $key => $help_center_link)
                <div class="col">
                    <a href="{{ $help_center_link->url }}" class="card-section d-block h-100">
                        <i class="{{ $help_center_link->icon }}"></i>
                        <h5 class="mt-2 mb-3 text-dark fw-600">{{ $help_center_link->title }}</h5>
                        <small>{{ $help_center_link->subtitle }}</small>
                    </a>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Top Questions -->
        <section class="container text-center pt-0 pb-3">
            <h2 class="section-title">{{ translate('Top Questions') }}</h2>
            <div class="row gutters-10 align-items-center">
                <div class="col-md-4 text-left">
                    <div class="card-section d-flex align-items-center my-3">
                        <i class="las la-search la-flip-horizontal"></i>
                        <p class="mb-0 fs-20 ml-3">{{ translate('Search for articles in our knowledge base') }}</p>
                    </div>
                    <div class="card-section d-flex align-items-center my-3">
                        <i class="las la-check-square"></i>
                        <p class="mb-0 fs-20 ml-3">{{ translate('Follow step-by-step guides and tutorials') }}</p>
                    </div>
                </div>
                <div class="col-md-8">
                    @foreach ($top_help_centers as $top_help_center)
                    <a href="{{ route('help-center.details', encrypt($top_help_center->id)) }}" class="d-block text-reset hov-text-primary">
                        <div class="card-section d-flex align-items-center my-3">
                            <div class="rounded-icon"><i class="las la-question-circle"></i></div>
                            <p class="mb-0 fs-15 ml-3">{{ $top_help_center->title }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Recommended Topics -->
        <section class="container text-center pt-0 pb-3">
            <h2 class="section-title">{{ translate('Recommended Topics') }}</h2>
            <div class="row gutters-10 recommended-topics text-left">
                @foreach ($help_center_categories as $help_center_category)
                <div class="col-md-4 col-lg-3">
                    <div class="card-section">
                        <a href="{{ route('help-center.list', encrypt($help_center_category->id)) }}" class="d-block text-reset hov-text-primary">
                            <h5>{{ $help_center_category->name }}</h5>
                            <ul class="pl-3 fs-14 fw-300">
                                <li>{{ count($help_center_category->questions) }} Articles</li>
                            </ul>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    @else
        <!-- Help Category Articles -->
        <section class="container pt-5 pb-3">
            <div class="row gutters-16">
                <div class="col-lg-8 text-left">
                    <h3 class="mb-4">{{ translate('Searching rusult articles for your search') }}</h3>
                    @forelse ($help_centers as $help_center)
                    <a href="{{ route('help-center.details', encrypt($help_center->id)) }}" class="d-block text-reset hov-text-primary">
                        <div class="card-section d-flex align-items-center my-3">
                            <div class="rounded-icon"><i class="las la-question-circle"></i></div>
                            <p class="mb-0 fs-15 ml-3">{{ $help_center->title }}</p>
                        </div>
                    </a>
                    @empty
                    <div class="card-section px-3 py-5">
                        <p class="text-center">{{ translate('There is no data found') }}</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>
    @endif
  @endsection

  @section('script')
      <script>
          $(document).ready(function(){
              if ($(".aiz-sticky-menubar-vendor") !== null) {
                  var prevScrollpos = window.pageYOffset;
                  window.onscroll = function() {
                      var currentScrollPos = window.pageYOffset;
                      if (prevScrollpos > currentScrollPos) {
                          $(".aiz-sticky-menubar-vendor").css('top', '0');
                      } else {
                          $(".aiz-sticky-menubar-vendor").css('top', '-60px');
                      }
                      prevScrollpos = currentScrollPos;
                  }
              }
          });
      </script>
  @endsection
