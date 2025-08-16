@extends('backend.layouts.app')

@section('content')

<div class="card">
  <div class="card-header">
      <h5 class="mb-0 h6">{{ translate('Seller Verification') }}</h5>
      @if ($shop->verification_status != 1 && $shop->verification_info != null)
        <div class="pull-right clearfix">
            <a href="{{ route('sellers.reject', $shop->id) }}" class="btn btn-circle btn-danger d-innline-block">{{translate('Reject')}}</a></li>
            <a href="{{ route('sellers.approve', $shop->id) }}" class="btn btn-circle btn-success d-innline-block">{{translate('Accept')}}</a>
        </div>
      @endif
  </div>
  <div class="card-body row">
      <div class="col-md-5">
          <h6 class="mb-4">{{ translate('User Info') }}</h6>
          <p class="text-muted">
              <strong>{{ translate('Name') }} :</strong>
              <span class="ml-2">{{ $shop->user->name }}</span>
          </p>
          <p class="text-muted">
              <strong>{{translate('Email')}}</strong>
              <span class="ml-2">{{ $shop->user->email }}</span>
          </p>
          <p class="text-muted">
              <strong>{{translate('Address')}}</strong>
              <span class="ml-2">{{ $shop->user->address }}</span>
          </p>
          <p class="text-muted">
              <strong>{{translate('Phone')}}</strong>
              <span class="ml-2">{{ $shop->user->phone }}</span>
          </p>
          <br>

          <h6 class="mb-4">{{ translate('Shop Info') }}</h6>
          <p class="text-muted">
              <strong>{{translate('Shop Name')}}</strong>
              <span class="ml-2">{{ $shop->user->shop->name }}</span>
          </p>
          <p class="text-muted">
              <strong>{{translate('Address')}}</strong>
              <span class="ml-2">{{ $shop->address }}</span>
          </p>
      </div>
      <div class="col-md-5">
        <h6 class="mb-4">{{ translate('Verification Info') }}</h6>
        <table class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>{{translate('NIF')}}</th>
                    @if($shop->vendor_type == 'individual')
                        <th>{{translate('BI Number')}}</th>
                    @elseif($shop->vendor_type == 'company')
                        <th>{{translate('Company Legal Name')}}</th>
                    @elseif($shop->vendor_type == 'foreigner')
                        <th>{{translate('Country of Origin')}}</th>
                        <th>{{translate('Passport Number or Foreign ID')}}</th>
                        <th>{{translate('Passport or Foreign ID document')}}</th>
                        <th>{{translate('Address document')}}</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $shop->nif }}</td>
                    @if($shop->vendor_type == 'individual')
                        <td>{{ $shop->bi_number }}</td>
                    @elseif($shop->vendor_type == 'company')
                        <td>{{ $shop->company_name }}</td>
                    @elseif($shop->vendor_type == 'foreigner')
                        @php
                            $country = \App\Models\Country::find($shop->country_id);
                        @endphp
                        <td>{{ $country ? $country->name : '' }}</td>
                        <td>{{ $shop->passport }}</td>
                        <td>
                            @if($shop->passport_document)
                                @php
                                    $extension = pathinfo($shop->passport_document, PATHINFO_EXTENSION);
                                @endphp

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <!-- Display image -->
                                    <img src="{{ static_asset($shop->passport_document) }}" alt="Business Document" width="100">
                                @elseif($extension === 'pdf')
                                    <!-- Display PDF with a link -->
                                    <a href="{{ static_asset('uploads/vendor_documents/' . $shop->passport_document) }}" target="_blank">{{translate('View PDF')}}</a>
                                @elseif(in_array($extension, ['doc', 'docx']))
                                    <!-- Display DOC/DOCX file as a download link -->
                                    <a href="{{ static_asset($shop->passport_document) }}" download>{{translate('Download Document')}}</a>
                                @else
                                    <!-- Unknown file type -->
                                    <a href="{{ static_asset($shop->passport_document) }}" target="_blank">{{translate('View File')}}</a>
                                @endif
                            @else
                                {{ translate('No Business Document') }}
                            @endif
                        </td>
                        <td>
                            @if($shop->address_document)
                                @php
                                    $extension = pathinfo($shop->address_document, PATHINFO_EXTENSION);
                                @endphp

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <!-- Display image -->
                                    <img src="{{ static_asset($shop->address_document) }}" alt="Business Document" width="100">
                                @elseif($extension === 'pdf')
                                    <!-- Display PDF with a link -->
                                    <a href="{{ static_asset('uploads/vendor_documents/' . $shop->address_document) }}" target="_blank">{{translate('View PDF')}}</a>
                                @elseif(in_array($extension, ['doc', 'docx']))
                                    <!-- Display DOC/DOCX file as a download link -->
                                    <a href="{{ static_asset($shop->address_document) }}" download>{{translate('Download Document')}}</a>
                                @else
                                    <!-- Unknown file type -->
                                    <a href="{{ static_asset($shop->address_document) }}" target="_blank">{{translate('View File')}}</a>
                                @endif
                            @else
                                {{ translate('No Business Document') }}
                            @endif
                        </td>
                    @endif
                </tr>
            </tbody>
        </table>

        @if ($shop->verification_status != 1 )
          <div class="text-center">
              <a href="{{ route('sellers.reject', $shop->id) }}" class="btn btn-sm btn-danger d-innline-block">{{translate('Reject')}}</a></li>
              <a href="{{ route('sellers.approve', $shop->id) }}" class="btn btn-sm btn-success d-innline-block">{{translate('Accept')}}</a>
          </div>
        @endif
      </div>
  </div>
</div>

@endsection
