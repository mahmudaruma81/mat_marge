@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Inactivity Logout Master')}}</h5>
            </div>
            <form class="form-horizontal" action="{{ route('inactivity_logout_master_save') }}" method="POST" enctype="multipart/form-data">
            	@csrf
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-lg-8 col-from-label">{{translate('How many seconds is the duration for automatic logout triggered by inactivity?')}}</label>
                        <div class="col-lg-4">
                            <input type="number" min="0" step="1" value="{{ get_setting('autologout_timeout_limite_'.Auth::user()->id,60) }}" placeholder="" name="autologout_timeout_limite_{{Auth::user()->id}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-8 col-from-label">{{translate('How many seconds elapse before the reminder popup is displayed?')}}</label>
                        <div class="col-lg-4">
                            <input type="number" min="0" step="1" value="{{ get_setting('autologout_reminder_popup_in_second_'.Auth::user()->id,10) }}" placeholder="" name="autologout_reminder_popup_in_second_{{Auth::user()->id}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-sm btn-primary">{{translate('Save')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection
