@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Help Center Links')}} ({{translate('Max-5')}})</h5>
            </div>
            <div class="card-body">
                <!-- Error Meassages -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('website.help-center.help-links-store') }}" method="POST">
                    @csrf

                    <div class="" id="link_elements">
                        @foreach($help_center_links as $key => $help_center_link)
                        <div class="row mb-3">
                            <div class="col">
                                <div class="p-2 p-lg-3 rounded-2 border">
                                    <div class="form-group">
                                        <input type="text" placeholder="{{ translate('Title') }}" name="title[]" value="{{ $help_center_link->title }}" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="{{ translate('Subtitle') }}" name="subtitle[]" value="{{ $help_center_link->subtitle }}" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" placeholder="{{ translate('Icon Name') }}" name="icon[]" value="{{ $help_center_link->icon }}" class="form-control" required>
                                        <small>{{ translate('Line Awesome Icon. Example: "las la-user-alt"') }}</small>
                                    </div>
                                    <div class="form-group mb-0">
                                        <input type="text" placeholder="{{ translate('URL') }}" name="url[]" value="{{ $help_center_link->url }}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-1 text-right">
                                <a href="javascript:void(0)" onclick="removeElement(this)"><i class="las la-times-circle la-2x text-danger"></i></a>
                            </div>
                        </div>
                        @endforeach
                    </div>


                    <div class="form-group mb-0 text-right">
                        <button type="button" class="btn btn-success" onclick="addElement()">{{translate('Add +')}}</button>
                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Add element --}}
<div class="d-none" id="addElement">
    <div class="row mb-3">
        <div class="col">
            <div class="p-2 p-lg-3 rounded-2 border">
                <div class="form-group">
                    <input type="text" placeholder="{{ translate('Title') }}" name="title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="text" placeholder="{{ translate('Subtitle') }}" name="subtitle[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="text" placeholder="{{ translate('Icon Name') }}" name="icon[]" class="form-control" required>
                    <small>{{ translate('Line Awesome Icon. Example: "las la-user-alt"') }}</small>
                </div>
                <div class="form-group mb-0">
                    <input type="text" placeholder="{{ translate('URL') }}" name="url[]" class="form-control" required>
                </div>
            </div>
        </div>
        <div class="col-1 text-right">
            <a href="javascript:void(0)" onclick="removeElement(this)"><i class="las la-times-circle la-2x text-danger"></i></a>
        </div>
    </div>
</div>

@endsection

  @section('script')
      <script>
            function addElement(){
                let html = $('#addElement').html()
                $('#link_elements').append(html);
            }
            function removeElement(e){
                e.closest('.row').remove();
            }
      </script>
  @endsection
