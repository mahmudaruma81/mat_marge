<div class="form-group row">
    <input type="hidden" name="types[]" value="NET_SMS_API_KEY">
    <div class="col-lg-3">
        <label class="col-from-label">{{ translate('NET_SMS_API_KEY') }}</label>
    </div>
    <div class="col-lg-6">
        <input type="text" class="form-control" name="NET_SMS_API_KEY"
            value="{{ env('NET_SMS_API_KEY') }}" placeholder="NET_SMS_API_KEY" required>
    </div>
</div>
<div class="form-group mb-0 text-right">
    <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
</div>
