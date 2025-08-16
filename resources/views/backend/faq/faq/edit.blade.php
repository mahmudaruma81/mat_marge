@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('FAQ  ')}}</h5>
            </div>
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('faq.update', $faq->id) }}" method="POST" enctype="multipart/form-data">
                	@csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label class="col-md-12 col-form-label">{{translate('Category')}}</label>
                        <div class="col-md-12">
                            <select class="form-control aiz-selectpicker" name="category_id" id="category_id" data-live-search="true">
                                <option value="">{{ translate('Select Category') }}</option>
                                @foreach ($faq_categories as $category)
                                <option value="{{ $category->id }}" @selected($faq->f_a_q_category_id == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12 col-form-label">{{translate('Question')}}</label>
                        <div class="col-md-12">
                            <input type="text" placeholder="{{translate('Question')}}" id="question" name="question" value="{{$faq->question}}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="fs-13">{{translate('Description')}}</label>
                        <div class="">
                            <textarea class="aiz-text-editor" name="answer">{{$faq->answer}}</textarea>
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

@section('script')



@endsection
