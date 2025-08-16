<form class="form-horizontal" action="{{ route('payment_method.update') }}" method="POST">
    @csrf
    <input type="hidden" name="payment_method" value="proxypay">
    <div class="form-group row">
        <input type="hidden" name="types[]" value="PROXYPAY_TOKEN">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('PROXYPAY TOKEN') }}</label>
        </div>
        <div class="col-md-8">
            <input type="text" class="form-control" name="PROXYPAY_TOKEN"
                value="{{ env('PROXYPAY_TOKEN') }}" placeholder="{{ translate('PROXYPAY TOKEN') }}"
                required>
        </div>
    </div>

    <div class="form-group row">
        <input type="hidden" name="types[]" value="PROXYPAY_ENTITY">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('PROXYPAY ENTITY') }}</label>
        </div>
        <div class="col-md-8">
            <input type="text" class="form-control" name="PROXYPAY_ENTITY"
                value="{{ env('PROXYPAY_ENTITY') }}" placeholder="{{ translate('PROXYPAY ENTITY') }}"
                required>
        </div>
    </div>
    <div class="form-group mb-0 text-right">
        <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
    </div>
</form>
