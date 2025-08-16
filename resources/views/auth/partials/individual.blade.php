<!-- Your BI Number -->
<div class="form-group">
    <label class="fs-12 fw-700 text-soft-dark">{{ translate('Your BI Number') }}</label>
    <input type="text" id="bi_number"
        class="form-control rounded-0"
        placeholder="{{ translate('BI Number') }}" name="bi_number"
        maxlength="14">
    <span class="invalid-feedback" role="alert" style="display: block;">
        <strong id="is-valid-bi-number" style="color: black"></strong>
    </span>
</div>
<!-- Your NIF -->
<div class="form-group">
    <label class="fs-12 fw-700 text-soft-dark">{{ translate('Your NIF(Tax Identification Number)') }}</label>
    <input type="text"
        class="form-control rounded-0{{ $errors->has('nif_individual') ? ' is-invalid' : '' }}"
        value="{{ old('nif_individual') }}"
        placeholder="{{ translate('NIF') }}" name="nif_individual"
        maxlength="9">
    @if ($errors->has('nif_individual'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('nif_individual') }}</strong>
        </span>
    @endif
</div>
