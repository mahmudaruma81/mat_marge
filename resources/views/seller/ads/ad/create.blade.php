@extends('seller.layouts.app')

@section('panel_content')
    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Create New Advertisement') }}</h1>
            </div>
        </div>
    </div>

    <form action="{{ route('seller.ads.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Error Meassages -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- hidden items -->
        <input type="hidden" name="type" value="CPC">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Advertisement Information') }}</h5>
            </div>
            <div class="card-body">
                <!-- Advertisement Name -->
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">{{ translate('Advertisement Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="Text" class="form-control" name="name"
                            placeholder="{{ translate('Enter Name') }}" required>
                    </div>
                </div>
                <!-- Short Description -->
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">{{ translate('Short Description') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="Text" class="form-control" name="description"
                            placeholder="{{ translate('Enter Short Description') }}">
                    </div>
                </div>
                <!-- Products -->
                <div class="form-group row" id="product">
                    <label class="col-md-3 col-from-label">{{ translate('Product') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select class="form-control aiz-selectpicker" name="product_id[]" id="product_id"
                            data-live-search="true" multiple>
                            <option value="">{{ translate('Select Products') }}</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->getTranslation('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- Products -->
                <div class="form-group row" id="category">
                    <label class="col-md-3 col-from-label">{{ translate('Category') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select class="form-control aiz-selectpicker" name="category_id[]" id="category_id"
                            data-live-search="true" multiple>
                            <option value="">{{ translate('Select Categories') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->getTranslation('name') }}</option>
                                @foreach ($category->childrenCategories as $childCategory)
                                @include('seller.ads.ad.child_category', ['child_category' => $childCategory])
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- Type -->
                {{-- <div class="form-group row">
                    <label class="col-md-3 col-from-label">{{ translate('Type') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select class="form-control aiz-selectpicker" name="type" required>
                            <option value="">{{ translate('Choose Type') }}</option>
                            <option value="CPM">{{ translate('CPM') }}</option>
                            <option value="CPC">{{ translate('CPC') }}</option>
                        </select>
                    </div>
                </div> --}}
                <!-- Bid Amount -->
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">{{ translate('Bid Amount') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="number" step="0.01" class="form-control" name="bid_amount"
                            placeholder="{{ translate('Enter Amount') }}" required>
                    </div>
                </div>
                <!-- Banner Size -->
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">{{ translate('Banner Size') }}</label>
                    <div class="col-md-9">
                        <select class="form-control aiz-selectpicker" name="banner_size">
                            <option value="">{{ translate('Banner Size') }}</option>
                            <option value="970x250">{{ translate('970x250') }}</option>
                            <option value="320x580">{{ translate('320x580') }}</option>
                        </select>
                    </div>
                </div>
                <!-- Ad Banner -->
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
                            class="text-muted">{{ translate('These images are visible in product details page gallery.') }}</small>
                    </div>
                </div>
                <!-- Advertisement Duration -->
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
                <!-- Ads Status -->
                <div class="form-group row" id="status">
                    <label class="col-md-3 col-from-label">{{ translate('Ads Status') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select class="form-control aiz-selectpicker" name="is_active" id="is_active" required>
                            <option value=1>{{ 'Active' }}</option>
                            <option value=0>{{ 'Inactive' }}</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mar-all text-right mb-2">
                        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function () {

        });
    </script>
@endsection
