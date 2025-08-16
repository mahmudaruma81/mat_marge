@extends('backend.layouts.app')

@section('content')
    <div class="page-content">
        <div class="aiz-titlebar text-left mt-2 pb-2 px-3 px-md-2rem border-bottom border-gray">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="h3">{{ translate('Vendor Landing Page Settings') }}</h1>
                </div>
            </div>
        </div>

        <div class="d-sm-flex">
            <!-- page side nav -->
            <div class="page-side-nav c-scrollbar-light px-3 py-2">
                <ul class="nav nav-tabs flex-sm-column border-0" role="tablist" aria-orientation="vertical">
                    <!-- Home Slider -->
                    <li class="nav-item">
                        <a class="nav-link" id="introduction-tab" href="#introduction_section" data-toggle="tab"
                            data-target="#introduction_section" type="button" role="tab"
                            aria-controls="introduction_section" aria-selected="true">
                            {{ translate('Indrotuction Section') }}
                        </a>
                    </li>
                    <!-- Today's Deal -->
                    <li class="nav-item">
                        <a class="nav-link" id="features-tab" href="#features_section" data-toggle="tab"
                            data-target="#features_section" type="button" role="tab" aria-controls="features_section"
                            aria-selected="false">
                            {{ translate('Features Section') }}
                        </a>
                    </li>
                    <!-- Banner Level 1 -->
                    <li class="nav-item">
                        <a class="nav-link" id="how-it-works-tab" href="#how_section" data-toggle="tab"
                            data-target="#how_section" type="button" role="tab" aria-controls="how_section"
                            aria-selected="false">
                            {{ translate('How it Works') }}
                        </a>
                    </li>
                    <!-- Flash Deals -->
                    <li class="nav-item">
                        <a class="nav-link" id="video-tab" href="#video_section" data-toggle="tab"
                            data-target="#video_section" type="button" role="tab" aria-controls="video_section"
                            aria-selected="false">
                            {{ translate('Video Section') }}
                        </a>
                    </li>
                    <!-- Featured Products -->
                    <li class="nav-item">
                        <a class="nav-link" id="review-tab" href="#review_section" data-toggle="tab"
                            data-target="#review_section" type="button" role="tab" aria-controls="review_section"
                            aria-selected="false">
                            {{ translate('Review Section') }}
                        </a>
                    </li>
                    <!-- Banner Level 2 -->
                    <li class="nav-item">
                        <a class="nav-link" id="faq-tab" href="#faq_section" data-toggle="tab" data-target="#faq_section"
                            type="button" role="tab" aria-controls="faq_section" aria-selected="false">
                            {{ translate('FAQ Section') }}
                        </a>
                    </li>

                    <!-- Banner Level 2 -->
                    <li class="nav-item">
                        <a class="nav-link" id="contact-tab" href="#contact_section" data-toggle="tab"
                            data-target="#contact_section" type="button" role="tab" aria-controls="contact_section"
                            aria-selected="false">
                            {{ translate('Contact Section') }}
                        </a>
                    </li>

                </ul>
            </div>

            <!-- tab content -->
            <div class="flex-grow-1 p-sm-3 p-lg-2rem mb-2rem mb-md-0">
                <div class="tab-content">
                    <!-- Indrotuction Section -->
                    <div class="tab-pane fade" id="introduction_section" role="tabpanel" aria-labelledby="introduction-tab">
                        <h5>{{ translate('Indrotuction Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="introduction_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">
                                        <!-- Background Image -->

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="intro_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="intro_title"
                                                    value="{{ vendor_config('intro_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="intro_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="intro_subtitle"
                                                    value="{{ vendor_config('intro_subtitle', null, $lang) }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="row">
                                                @for ($i = 1; $i <= 4; $i++)
                                                    <div class="col-lg-12">
                                                        <h4 class="text-dark fs-14 fw-700 mt-3">
                                                            {{ translate('Icon Section') }} {{ $i }}</h4>
                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Icon Title') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="intro_title_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Title') }}"
                                                                name="intro_title_{{ $i }}"
                                                                value="{{ vendor_config('intro_title_' . $i, null, $lang) }}">
                                                        </div>


                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Icon Subtitle') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="intro_subtitle_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Subtitle') }}"
                                                                name="intro_subtitle_{{ $i }}"
                                                                value="{{ vendor_config('intro_subtitle_' . $i, null, $lang) }}">
                                                        </div>


                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Icon Image') }}</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group" data-toggle="aizuploader"
                                                                    data-type="image">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                                            {{ translate('Browse') }}</div>
                                                                    </div>
                                                                    <div class="form-control file-amount">
                                                                        {{ translate('Choose File') }}</div>
                                                                    <input type="hidden"
                                                                        name="types[][{{ $lang }}]"
                                                                        value="intro_icon_{{ $i }}">
                                                                    <input type="hidden"
                                                                        name="intro_icon_{{ $i }}"
                                                                        class="selected-files"
                                                                        value="{{ vendor_config('intro_icon_' . $i, null, $lang) }}">
                                                                </div>
                                                                <div class="file-preview box sm">
                                                                </div>
                                                                <small>{{ translate('Minimum dimensions required: 81px width X 82px height.') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Save Button -->
                            <div class="mt-4 text-right">
                                <button type="submit"
                                    class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                            </div>

                        </form>
                    </div>

                    <!-- features section -->
                    <div class="tab-pane fade" id="features_section" role="tabpanel" aria-labelledby="features-tab">
                        <h5>{{ translate('Features Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="features_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="feature_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="feature_title"
                                                    value="{{ vendor_config('feature_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="feature_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="feature_subtitle"
                                                    value="{{ vendor_config('feature_subtitle', null, $lang) }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Feature Section Image') }}</label>
                                                <div class="input-group mb-3">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div
                                                                class="input-group-text bg-soft-secondary font-weight-medium">
                                                                {{ translate('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control file-amount">
                                                            {{ translate('Choose File') }}</div>
                                                        <input type="hidden" name="types[][{{ $lang }}]"
                                                            value="feature_section_image">
                                                        <input type="hidden" name="feature_section_image"
                                                            class="selected-files"
                                                            value="{{ vendor_config('feature_section_image', null, $lang) }}">
                                                    </div>
                                                    <div class="file-preview box sm">
                                                    </div>
                                                    <small>{{ translate('Minimum dimensions required: 495px width X 352px height.') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="row">

                                                @for ($i = 1; $i <= 3; $i++)
                                                    <div class="col-lg-6 bg-light m-3">
                                                        <h4 class="text-dark fs-14 fw-700 mt-3">
                                                            {{ translate('Feature') }} {{ $i }}</h4>
                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Feature Title') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="feature_title_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Title') }}"
                                                                name="feature_title_{{ $i }}"
                                                                value="{{ vendor_config('feature_title_' . $i, null, $lang) }}">
                                                        </div>

                                                        <!-- Subtitle -->

                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Feature Subtitle') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="feature_subtitle_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Subtitle') }}"
                                                                name="feature_subtitle_{{ $i }}"
                                                                value="{{ vendor_config('feature_subtitle_' . $i, null, $lang) }}">
                                                        </div>

                                                    </div>
                                                @endfor

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Save Button -->
                            <div class="mt-4 text-right">
                                <button type="submit"
                                    class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                            </div>

                        </form>
                    </div>


                    <!-- How It Works section -->
                    <div class="tab-pane fade" id="how_section" role="tabpanel" aria-labelledby="how-it-works-tab">
                        <h5>{{ translate('Hows Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="how_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="how_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="how_title"
                                                    value="{{ vendor_config('how_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="how_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="how_subtitle"
                                                    value="{{ vendor_config('how_subtitle', null, $lang) }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="row">
                                                @for ($i = 1; $i <= 3; $i++)
                                                    <div class="col-lg-8 bg-light m-3">
                                                        <h4 class="text-dark fs-14 fw-700 mt-3">
                                                            {{ translate('Step') }} {{ $i }}</h4>
                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Step Title') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="how_step_title_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Title') }}"
                                                                name="how_step_title_{{ $i }}"
                                                                value="{{ vendor_config('how_step_title_' . $i, null, $lang) }}">
                                                        </div>


                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Step Subtitle') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="how_step_subtitle_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Subtitle') }}"
                                                                name="how_step_subtitle_{{ $i }}"
                                                                value="{{ vendor_config('how_step_subtitle_' . $i, null, $lang) }}">
                                                        </div>


                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Step Image') }}</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group" data-toggle="aizuploader"
                                                                    data-type="image">
                                                                    <div class="input-group-prepend">
                                                                        <div
                                                                            class="input-group-text bg-soft-secondary font-weight-medium">
                                                                            {{ translate('Browse') }}</div>
                                                                    </div>
                                                                    <div class="form-control file-amount">
                                                                        {{ translate('Choose File') }}</div>
                                                                    <input type="hidden"
                                                                        name="types[][{{ $lang }}]"
                                                                        value="how_step_image_{{ $i }}">
                                                                    <input type="hidden"
                                                                        name="how_step_image_{{ $i }}"
                                                                        class="selected-files"
                                                                        value="{{ vendor_config('how_step_image_' . $i, null, $lang) }}">
                                                                </div>
                                                                <div class="file-preview box sm">
                                                                </div>
                                                                <small>{{ translate('Minimum dimensions required: 285px width X 360px height.') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Save Button -->
                            <div class="mt-4 text-right">
                                <button type="submit"
                                    class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                            </div>

                        </form>
                    </div>



                    <!-- Video section -->
                    <div class="tab-pane fade" id="video_section" role="tabpanel" aria-labelledby="video-tab">
                        <h5>{{ translate('Video Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="video_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="video_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="video_title"
                                                    value="{{ vendor_config('video_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="video_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="video_subtitle"
                                                    value="{{ vendor_config('video_subtitle', null, $lang) }}">
                                            </div>
                                        </div>


                                        <div class="col-lg-8">

                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Youtube Video Link') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="video_section_link">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Youtube Video Link') }}"
                                                    name="video_section_link"
                                                    value="{{ vendor_config('video_section_link', null, $lang) }}">
                                            </div>

                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Video Section Image') }}</label>
                                                <div class="input-group mb-3">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div
                                                                class="input-group-text bg-soft-secondary font-weight-medium">
                                                                {{ translate('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control file-amount">
                                                            {{ translate('Choose File') }}</div>
                                                        <input type="hidden" name="types[][{{ $lang }}]"
                                                            value="video_section_image">
                                                        <input type="hidden" name="video_section_image"
                                                            class="selected-files"
                                                            value="{{ vendor_config('video_section_image', null, $lang) }}">
                                                    </div>
                                                    <div class="file-preview box sm">
                                                    </div>
                                                    <small>{{ translate('Minimum dimensions required: 1170px width X 400px height.') }}</small>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                                <!-- Save Button -->
                                <div class="mt-4 text-right">
                                    <button type="submit"
                                        class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                                </div>

                        </form>
                    </div>

                    <!-- Review Section -->
                    <div class="tab-pane fade" id="review_section" role="tabpanel" aria-labelledby="review-tab">
                        <h5>{{ translate('Review Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="review_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="review_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="review_title"
                                                    value="{{ vendor_config('review_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="review_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="review_subtitle"
                                                    value="{{ vendor_config('review_subtitle', null, $lang) }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="row">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <div class="col-lg-8 bg-light m-3">
                                                        <h4 class="text-dark fs-14 fw-700 mt-3">
                                                            {{ translate('Review') }} {{ $i }}</h4>
                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Client Review Details') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="client_review_details_{{ $i }}">
                                                            <textarea class="form-control" placeholder="{{ translate('Client Review Details') }}"
                                                                name="client_review_details_{{ $i }}" rows="5">{{ vendor_config('client_review_details_' . $i, null, $lang) }}</textarea>
                                                        </div>


                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Client Name') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="client_name_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Client Name') }}"
                                                                name="client_name_{{ $i }}"
                                                                value="{{ vendor_config('client_name_' . $i, null, $lang) }}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Client Designation') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="client_designation_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Client Designation') }}"
                                                                name="client_designation_{{ $i }}"
                                                                value="{{ vendor_config('client_designation_' . $i, null, $lang) }}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Client Image') }}</label>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group" data-toggle="aizuploader"
                                                                    data-type="image">
                                                                    <div class="input-group-prepend">
                                                                        <div
                                                                            class="input-group-text bg-soft-secondary font-weight-medium">
                                                                            {{ translate('Browse') }}</div>
                                                                    </div>
                                                                    <div class="form-control file-amount">
                                                                        {{ translate('Choose File') }}</div>
                                                                    <input type="hidden"
                                                                        name="types[][{{ $lang }}]"
                                                                        value="client_image_{{ $i }}">
                                                                    <input type="hidden"
                                                                        name="client_image_{{ $i }}"
                                                                        class="selected-files"
                                                                        value="{{ vendor_config('client_image_' . $i, null, $lang) }}">
                                                                </div>
                                                                <div class="file-preview box sm">
                                                                </div>
                                                                <small>{{ translate('Minimum dimensions required: 200px width X 200px height.') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <!-- Save Button -->
                                <div class="mt-4 text-right">
                                    <button type="submit"
                                        class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                                </div>

                        </form>
                    </div>




                    <!-- FAQ Section -->
                    <div class="tab-pane fade" id="faq_section" role="tabpanel" aria-labelledby="faq-tab">
                        <h5>{{ translate('FAQ Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="faq_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="faq_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="faq_title"
                                                    value="{{ vendor_config('faq_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="faq_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="faq_subtitle"
                                                    value="{{ vendor_config('faq_subtitle', null, $lang) }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="row">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <div class="col-lg-8 bg-light m-3">
                                                        <h4 class="text-dark fs-14 fw-700 mt-3">
                                                            {{ translate('FAQ') }} {{ $i }}</h4>
                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Question') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="faq_question_{{ $i }}">
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ translate('Question') }}" name="faq_question_{{ $i }}"
                                                                value="{{ vendor_config('faq_question_' . $i, null, $lang) }}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label
                                                                class="col-from-label fs-13 fw-500">{{ translate('Answer') }}</label>
                                                            <input type="hidden" name="types[][{{ $lang }}]"
                                                                value="faq_answer_{{ $i }}">
                                                            <textarea class="form-control" placeholder="{{ translate('Answer') }}"
                                                                name="faq_answer_{{ $i }}" rows="5">{{ vendor_config('faq_answer_' . $i, null, $lang) }}</textarea>
                                                        </div>

                                                    </div>
                                                @endfor

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <!-- Save Button -->
                                <div class="mt-4 text-right">
                                    <button type="submit"
                                        class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                                </div>

                        </form>
                    </div>



                    <!-- Contact Section -->
                    <div class="tab-pane fade" id="contact_section" role="tabpanel" aria-labelledby="contact-tab">
                        <h5>{{ translate('Contact Section') }}</h5>
                        <form action="{{ route('vendor.page.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="contact_section">
                            <div class="bg-white p-3 p-sm-2rem">
                                <div class="w-100">
                                    <div class="row gutters-16">

                                        <!-- Title -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Title') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="contact_title">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Title') }}" name="contact_title"
                                                    value="{{ vendor_config('contact_title', null, $lang) }}">
                                            </div>
                                        </div>
                                        <!-- Subtitle -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="contact_subtitle">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Subtitle') }}" name="contact_subtitle"
                                                    value="{{ vendor_config('contact_subtitle', null, $lang) }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Button Text') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="contact_button_text">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Button Text') }}" name="contact_button_text"
                                                    value="{{ vendor_config('contact_button_text', null, $lang) }}">
                                            </div>
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label
                                                    class="col-from-label fs-13 fw-500">{{ translate('Button Link') }}</label>
                                                <input type="hidden" name="types[][{{ $lang }}]"
                                                    value="contact_button_link">
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Button Link') }}" name="contact_button_link"
                                                    value="{{ vendor_config('contact_button_link', null, $lang) }}">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                                <!-- Save Button -->
                                <div class="mt-4 text-right">
                                    <button type="submit"
                                        class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
                                </div>

                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            AIZ.plugins.bootstrapSelect('refresh');
        });
    </script>
    <script>
        $(document).ready(function() {
            var hash = document.location.hash;
            if (hash) {
                $('.nav-tabs a[href="' + hash + '"]').tab('show');
            } else {
                $('.nav-tabs a[href="#home_slider"]').tab('show');
            }

            // Change hash for page-reload
            $('.nav-tabs a').on('shown.bs.tab', function(e) {
                window.location.hash = e.target.hash;
            });
        });
    </script>
@endsection
