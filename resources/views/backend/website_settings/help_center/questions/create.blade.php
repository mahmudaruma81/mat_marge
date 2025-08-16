@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Help Center Information')}}</h5>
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
                <form action="{{ route('website.help-center.store') }}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <label class="col-sm-3 control-label" for="help_center_category_id">{{translate('Help Category')}}</label>
                        <div class="col-sm-9">
                            <select name="help_center_category_id" required class="form-control aiz-selectpicker">
                                @foreach($help_center_categories as $help_center_category)
                                    <option value="{{$help_center_category->id}}">{{$help_center_category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 control-label" for="title">{{translate('Title')}}</label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{ translate('Title') }}" id="title" name="title" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 control-label" for="details">{{translate('Details')}}</label>
                        <div class="col-sm-9">
                            <textarea class="aiz-text-editor form-control" name="details" id="details" rows="4"></textarea>
                        </div>
                    </div>

                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
