@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Create New Advertisement') }}</h1>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row gutters-4">
            <div class="col-lg-8">
                @csrf

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 h6">{{ translate('Advertisement Information') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group row" id="product">
                            <label class="col-md-3 col-from-label">{{ translate('Product') }}</label>
                            <div class="col-md-9">
                                <select class="form-control aiz-selectpicker" name="product_id" id="product_id"
                                    data-live-search="true">
                                    <option value="">{{ translate('Select Product') }}</option>
                                    @foreach (\App\Models\Product::all() as $product)
                                        <option value="{{ $product->id }}">{{ $product->getTranslation('name') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="form-group row" id="currency">
                            <label class="col-md-3 col-from-label">{{ translate('Currency') }}</label>
                            <div class="col-md-9">
                                <select class="form-control aiz-selectpicker" name="currency_id" id="currency_id"
                                    data-live-search="true">
                                    <option value="">{{ translate('Select Currency') }}</option>
                                    @foreach (\App\Models\Currency::all() as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <label class="col-sm-3 control-label" for="start_date">{{ translate('Advertisement Duration') }}
                                <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control aiz-date-range" name="advertisement_duration"
                                    placeholder="{{ translate('Select Date') }}"
                                    data-per-day="{{ get_setting('ads_cost_per_day', 5) }}" data-get-diff="true"
                                    data-time-picker="false" data-format="DD-MM-Y HH:mm:ss" data-separator=" to "
                                    autocomplete="off" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-from-label">{{ translate('Banner Size') }}</label>
                            <div class="col-md-9">
                                <select class="form-control aiz-selectpicker" name="banner_size" required>
                                    <option value="">{{ translate('Banner Size') }}</option>
                                    <option value="970x250">{{ translate('970x250') }}</option>
                                    <option value="320x580">{{ translate('320x580') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label" for="signinSrEmail">{{ translate('Ad Banner') }}</label>
                            <div class="col-md-9">
                                <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                            {{ translate('Browse') }}</div>
                                    </div>
                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                    <input type="hidden" name="banner" class="selected-files">
                                </div>
                                <div class="file-preview box sm">
                                </div>
                                <small
                                    class="text-muted">{{ translate('These images are visible in product details page gallery. Minimum dimensions required: 900px width X 900px height.') }}</small>
                            </div>
                        </div>
                        <div class="form-group row" id="status">
                            <label class="col-md-3 col-from-label">{{ translate('Ads Status') }}</label>
                            <div class="col-md-9">
                                <select class="form-control aiz-selectpicker" name="status" id="status">
                                    <option value=1>{{ 'Active' }}</option>
                                    <option value=0>{{ 'Inactive' }}</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group row">
                            <label class="col-md-3 col-from-label">{{ translate('Total Cost') }}
                            </label>
                            <div class="col-md-9">
                                <h4 class="fw-600"><span id="adCost">0.00</span> kz</h4>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>{{ translate('Payment Method') }}</label>
                            </div>
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <select class="form-control aiz-selectpicker" data-live-search="true"
                                        name="payment_option">
                                        @include('partials.online_payment_options')
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mar-all text-center mb-2">
                                <button type="submit" class="btn btn-primary">{{ translate('Start Boosting') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
