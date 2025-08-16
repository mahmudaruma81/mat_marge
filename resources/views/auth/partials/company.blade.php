<!-- Company Legal Name -->
<div class="form-group">
    <label>{{ translate('Company Legal Name') }}</label>
    <input type="text" id="company_name" class="form-control rounded-0"
        placeholder="{{ translate('Company Legal Name') }}" name="company_name">
    @if ($errors->has('company_name'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('company_name') }}</strong>
        </span>
    @endif
</div>
<!-- Your NIF -->
<div class="form-group">
    <label>{{ translate('Your NIF(Tax Identification Number)') }}</label>
    <input type="text"
        class="form-control rounded-0{{ $errors->has('nif_company') ? ' is-invalid' : '' }}"
        value="{{ old('nif') }}"
        placeholder="{{ translate('NIF') }}" name="nif_company" maxlength="9">
    @if ($errors->has('nif_company'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('nif_company') }}</strong>
        </span>
    @endif
</div>
