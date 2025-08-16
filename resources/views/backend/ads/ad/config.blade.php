@extends('backend.layouts.app')

@section('content')

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Advertisement Configuration') }}</h5>
                </div>
                <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
                    <div class="card-body">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="control-label">{{ translate('Enable Advertisement system') }}</label>
                            </div>
                            <div class="col-md-8">
                                <label class="aiz-switch aiz-switch-success mb-0">
                                    <input type="hidden" name="types[]" value="advertisement_system_status">
                                    <input value="1" name="advertisement_system_status" type="checkbox"
                                        @if (get_setting('advertisement_system_status') == 1) checked @endif>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-12" for="">Per Day Advertisement Cost</label>
                            <div class="col-lg-12">
                                <input type="hidden" name="types[]" value="advertisement_cost_per_day">
                                <input class="form-control" type="text" name="advertisement_cost_per_day"
                                    value="{{ get_setting('advertisement_cost_per_day') }}">
                            </div>
                        </div>
                        <div class="form-group mb-0 text-right">
                            <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Note') }}</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item">
                            {{ translate('1. If advertisement system is enabled. It will show seller advertisement on your site.') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


@endsection
