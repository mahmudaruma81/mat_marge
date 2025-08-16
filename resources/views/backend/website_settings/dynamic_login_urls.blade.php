@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3 pb-2 border-bottom border-gray">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Dynamic Login URLs') }}</h1>
		</div>
	</div>
</div>
<div class="card rounded-0">
	<div class="card-body p-2rem">
		<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
			@csrf
			<div class="row">
				<!-- Customer Login URL -->
				<div class="form-group col-lg-6">
					<label class="from-label fs-13">{{translate('Customer Login URL')}}</label>
                    <input type="hidden" name="types[]" value="customer_login_url">
					<input type="text" class="form-control" placeholder="{{ translate('URL') }}" name="customer_login_url" value="{{ get_setting('customer_login_url') }}">
				</div>

				<!-- Seller Login URL -->
				<div class="form-group col-lg-6">
					<label class="from-label fs-13">{{translate('Seller Login URL')}}</label>
                    <input type="hidden" name="types[]" value="seller_login_url">
					<input type="text" class="form-control" placeholder="{{ translate('URL') }}" name="seller_login_url" value="{{ get_setting('seller_login_url') }}">
				</div>

				<!-- Admin Login URL -->
				<div class="form-group col-lg-6">
					<label class="from-label fs-13">{{translate('Admin Login URL')}}</label>
                    <input type="hidden" name="types[]" value="admin_login_url">
					<input type="text" class="form-control" placeholder="{{ translate('URL') }}" name="admin_login_url" value="{{ get_setting('admin_login_url') }}">
				</div>
			</div>
			<div class="row bg-light p-3 mt-5">
				<div class="col-md-8 d-none d-md-block">
					<div class="d-flex align-items-center">
						<div class="text-secondary mr-3"><i class="las la-4x la-sliders-h"></i></div>
						<div>
							<h4 class="fs-16 text-secondary">{{ translate('Configure your dynamic login URLs') }}</h4>
							<small class="fs-12 text-secondary">{{ translate('These URLs will be used for the customer, seller, and admin login pages.') }}</small>
						</div>
					</div>
				</div>
				<div class="col-md-4 d-flex align-items-center justify-content-end">
					<!-- Save Button -->
					<button type="submit" class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
				</div>
			</div>
		</form>
	</div>
</div>

@endsection
