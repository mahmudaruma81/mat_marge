<form class="form-horizontal" action="{{ route('payment_method.update') }}" method="POST">
    @csrf
    <input type="hidden" name="payment_method" value="multicaixa">
    <div class="form-group row">
        <input type="hidden" name="types[]" value="MULTICAIXA_TOKEN">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('MULTICAIXA TOKEN') }}</label>
        </div>
        <div class="col-md-8">
            <input type="text" class="form-control" name="MULTICAIXA_TOKEN"
                value="{{ env('MULTICAIXA_TOKEN') }}" placeholder="{{ translate('MULTICAIXA TOKEN') }}"
                required>
        </div>
    </div>
    <div class="form-group mb-0 text-right">
        <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
    </div>
</form>
