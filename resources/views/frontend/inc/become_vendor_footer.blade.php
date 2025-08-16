<section class="pb-5">
    <div class="container">
        <!-- subscription -->
        <h1 class="fs-36 fw-900 text-center text-soft-dark mb-2">{{ translate("Let’s keep in touch") }}</h1>
        <h5 class="fs-18 fw-500 text-gray text-center mb-4">{{ translate("Get recommendations, tips, updates, promotions and more.") }}</h5>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('subscribers.store') }}">
                    @csrf
                    <div class="row gutters-5">
                        <div class="col-8">
                            <input type="email" class="form-control border-secondary rounded-2 text-white w-100 bg-transparent" placeholder="{{ translate('Your Email Address') }}" name="email" required>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary rounded-2 w-100">{{ translate('Subscribe') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<style>
    .copyright_text p{
        margin-bottom: 0 !important;
        color: var(--primary) !important;
        font-size: 13px !important;
        text-align: center  !important;
    }
    @media (min-width: 992px){
        .copyright_text p{
            text-align: left !important;
        }
    }
</style>
<footer class="py-3 bg-white border-top">
    <div class="container">
        <div class="row align-items-center">
            <!-- Policies -->
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start pb-1">
                    <a href="{{ route('terms') }}" class="d-block text-reset hov-text-primary opacity-70 hov-opacity-100 lh-1 fs-13 fs-500 pr-2 mt-2 mt-md-0">
                        {{ translate('Terms & conditions') }}
                    </a>
                    <a href="{{ url('/sellerpolicy') }}" class="d-block text-reset hov-text-primary opacity-70 hov-opacity-100 lh-1 fs-13 fs-500 px-2 border-left border-soft-light mt-2 mt-md-0">
                        {{ translate('Seller Policy') }}
                    </a>
                    <a href="{{ route('privacypolicy') }}" class="d-block text-reset hov-text-primary opacity-70 hov-opacity-100 lh-1 fs-13 fs-500 px-2 border-left border-soft-light mt-2 mt-md-0">
                        {{ translate('Privacy Policy') }}
                    </a>
                </div>
            </div>
            <!-- Copyright -->
            <div class="@if(get_setting('show_social_links')) col-lg-4 @else col @endif mb-4 mb-lg-0">
                <div class="@if(get_setting('show_social_links')) text-center @else text-right @endif fs-13 copyright_text" current-verison="{{get_setting("current_version")}}">
                    {!! get_setting('frontend_copyright_text', null, App::getLocale()) !!}
                </div>
            </div>
            @if(get_setting('show_social_links'))
            <!-- Social Links -->
            <div class="col mb-4 mb-lg-0">
                <div class="text-center text-lg-right">
                    <ul class="list-inline social colored mb-0">
                        @if (!empty(get_setting('facebook_link')))
                            <li class="list-inline-item mx-1">
                                <a href="{{ get_setting('facebook_link') }}" target="_blank"
                                    class="facebook"><i class="lab la-facebook-f"></i></a>
                            </li>
                        @endif
                        @if (!empty(get_setting('twitter_link')))
                            <li class="list-inline-item mx-1">
                                <a href="{{ get_setting('twitter_link') }}" target="_blank"
                                    class="twitter"><i class="lab la-twitter"></i></a>
                            </li>
                        @endif
                        @if (!empty(get_setting('instagram_link')))
                            <li class="list-inline-item mx-1">
                                <a href="{{ get_setting('instagram_link') }}" target="_blank"
                                    class="instagram"><i class="lab la-instagram"></i></a>
                            </li>
                        @endif
                        @if (!empty(get_setting('youtube_link')))
                            <li class="list-inline-item mx-1">
                                <a href="{{ get_setting('youtube_link') }}" target="_blank"
                                    class="youtube"><i class="lab la-youtube"></i></a>
                            </li>
                        @endif
                        @if (!empty(get_setting('linkedin_link')))
                            <li class="list-inline-item ml-2 mr-2">
                                <a href="{{ get_setting('linkedin_link') }}" target="_blank"
                                    class="linkedin"><i class="lab la-linkedin-in"></i></a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>
</footer>
