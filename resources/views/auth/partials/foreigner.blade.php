<!-- Country of Origin -->
<div class="form-group">
    <label for="country_id"
        class="fs-12 fw-700 text-soft-dark">{{ translate('Country of Origin') }}</label>
    <select class="form-control aiz-selectpicker" name="country_id" id="country_id">
        <option value="">{{ translate('Select country') }}</option>
        @foreach (get_all_countries() as $key => $country)
            <option value="{{ $country->id }}">{{ $country->name }}</option>
        @endforeach
    </select>
    @if ($errors->has('country_id'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('country_id') }}</strong>
        </span>
    @endif
</div>
<!-- Passport Number or Foreign ID -->
<div class="form-group">
    <label>{{ translate('Passport Number or Foreign ID') }}</label>
    <input type="text" id="passport" class="form-control rounded-0"
        placeholder="{{ translate('Passport Number or Foreign ID') }}" name="passport">
    @if ($errors->has('passport'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('passport') }}</strong>
        </span>
    @endif
</div>
<!-- Your NIF -->
<div class="form-group">
    <label>{{ translate('Your NIF(Tax Identification Number)') }}</label>
    <input type="text"
        class="form-control rounded-0{{ $errors->has('nif_foreigner') ? ' is-invalid' : '' }}"
        value="{{ old('nif_foreigner') }}"
        placeholder="{{ translate('NIF') }}" name="nif_foreigner" maxlength="9">
    @if ($errors->has('nif_foreigner'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('nif_foreigner') }}</strong>
        </span>
    @endif
</div>

<div class="fs-15 fw-600 py-2">{{ translate('Documents') }}</div>
<!-- Passport or Foreign National ID document -->
<div class="form-group">
    <label>{{ translate('Upload Passport or Foreign National ID Document (PDF or image)') }}</label>
    <input type="file"
        class="form-control rounded-0{{ $errors->has('passport_document') ? ' is-invalid' : '' }}"
        name="passport_document"
        accept="application/pdf">
    @if ($errors->has('passport_document'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('passport_document') }}</strong>
        </span>
    @endif
</div>
<!-- Address document -->
<div class="form-group">
    <label>{{ translate('Upload Address Document (optional but recommended)') }}</label>
    <input type="file"
        class="form-control rounded-0{{ $errors->has('address_document') ? ' is-invalid' : '' }}"
        name="address_document"
        accept="application/pdf">
    @if ($errors->has('address_document'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('address_document') }}</strong>
        </span>
    @endif
</div>
