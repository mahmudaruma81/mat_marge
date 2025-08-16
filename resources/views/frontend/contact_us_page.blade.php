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
        $topics = isset($content->topics) ? json_decode($content->topics, true) : [];
    @endphp
    <div class="container">
        <!-- Page Header -->
        <div class="mb-5 mb-lg-0 p-3 p-md-4 p-xl-5 h-100 bg-primary rounded-3">
            <div class="mb-lg-5 pb-lg-5">
                <h1 class="fs-36 fw-700 mb-3 text-white">{{ $page->getTranslation('title') }}</h1>
                <p class="fs-18 fw-400 mb-0 text-white">{{ $content->description }}</p>
            </div>
        </div>

        <style>
            @media (min-width: 992px){
                .contact-form-section{
                    margin-top: -80px;
                }
            }
        </style>

        <!-- Contact Form Section -->
        <div class="row justify-content-center contact-form-section">
            <div class="col-lg-7">
                <div class="bg-white rounded-3 p-4 p-md-5 shadow-lg border border-light-subtle">
                    {{-- <h2 class="text-center text-danger fw-bold mb-4">{{ translate('Contact Us') }}</h2> --}}
                    <form class="form-default" role="form" action="{{ route('contact') }}" method="POST">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label text-dark fw-semibold">{{ translate('Name') }}</label>
                            <input type="text" name="name" class="form-control rounded" placeholder="{{ translate('Enter Name') }}" value="{{ old('name') }}" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label text-dark fw-semibold">{{ translate('Email') }}</label>
                            <input type="email" name="email" class="form-control rounded" placeholder="{{ translate('Enter Email') }}" value="{{ old('email') }}" required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label text-dark fw-semibold">{{ translate('Phone no. (optional)') }}</label>
                            <input type="tel" name="phone" class="form-control rounded" placeholder="{{ translate('Enter Phone') }}" value="{{ old('phone') }}">
                        </div>
                        <!-- Topic -->
                        <div class="mb-3">
                            <label for="topic" class="form-label text-dark fw-semibold">{{ translate('Topic') }}</label>
                            <select name="topic" id="topic" class="form-control rounded" required>
                                <option value="">{{ translate('Select Topic') }}</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic }}">{{ $topic }}</option>
                                @endforeach
                            </select>
                        </div>


                        <!-- Query -->
                        <div class="mb-3">
                            <label for="query" class="form-label text-dark fw-semibold">{{ translate('Tell us about your query') }}</label>
                            <textarea name="content" class="form-control rounded" placeholder="{{ translate('Type here...') }}" rows="4" required></textarea>
                        </div>

                        <!-- Recaptcha -->
                        @if (get_setting('google_recaptcha') == 1)
                            <div class="mb-3">
                                <div class="g-recaptcha" data-sitekey="{{ env('CAPTCHA_KEY') }}"></div>
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="invalid-feedback d-block">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="d-grid mt-4">
                            @if (env('MAIL_USERNAME') == null && env('MAIL_PASSWORD') == null)
                                <a href="javascript:void(0)" onclick="showWarning()" class="btn btn-danger btn-lg fw-bold rounded">
                                    {{ translate('Submit') }}
                                </a>
                            @else
                                <button type="submit" class="btn btn-danger btn-lg fw-bold rounded">
                                    {{ translate('Submit') }}
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
    @if (get_setting('google_recaptcha') == 1)
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif

    <script type="text/javascript">
        @if (get_setting('google_recaptcha') == 1)
        // making the CAPTCHA  a required field for form submission
        $(document).ready(function(){
            $("#reg-form").on("submit", function(evt)
            {
                var response = grecaptcha.getResponse();
                if(response.length == 0)
                {
                //reCaptcha not verified
                    alert("please verify you are human!");
                    evt.preventDefault();
                    return false;
                }
                //captcha verified
                //do the rest of your validations here
                $("#reg-form").submit();
            });
        }); @endif
                    </script>


                    <script type="text/javascript">
                        function showWarning() {
                            AIZ.plugins.notify('warning', "{{ translate('Something went wrong.') }}");
                            return false;
                        }
                    </script>
@endsection
