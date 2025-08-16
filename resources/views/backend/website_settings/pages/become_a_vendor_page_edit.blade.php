@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Become A Seller Page Information') }}</h1>
		</div>
	</div>
</div>
<div class="card">
	<ul class="nav nav-tabs nav-fill language-bar">
		@foreach (get_all_active_language() as $key => $language)
			<li class="nav-item">
				<a class="nav-link text-reset @if ($language->code == $lang) active @endif py-3" href="{{ route('custom-pages.edit', ['id'=>$page->slug, 'lang'=> $language->code] ) }}">
					<img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">
					<span>{{$language->name}}</span>
				</a>
			</li>
		@endforeach
	</ul>

	<form class="p-4" action="{{ route('custom-pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
		@csrf
		<input type="hidden" name="_method" value="PATCH">
		<input type="hidden" name="lang" value="{{ $lang }}">

        <!-- Page Content -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Page Content') }}</h6>
		</div>
		<div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="name">{{translate('Title')}} <span class="text-danger">*</span> <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Title')}}" name="title" value="{{ $page->getTranslation('title',$lang) }}" required>
				</div>
			</div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="slug">{{translate('Link')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <div class="input-group d-block d-md-flex">
                        @if($page->type == 'custom_page')
                            <div class="input-group-prepend"><span class="input-group-text flex-grow-1">{{ route('home') }}/</span></div>
                            <input type="text" class="form-control w-100 w-md-auto" placeholder="{{ translate('Slug') }}" name="slug" value="{{ $page->slug }}">
                        @else
                            <input class="form-control w-100 w-md-auto" value="{{ route('home') }}/{{ $page->slug }}" disabled>
                        @endif
                    </div>
                    <small class="form-text text-muted">{{ translate('Use character, number, hypen only') }}</small>
                </div>
            </div>
		</div>

        @php
            $content = json_decode($page->getTranslation('content',$lang));
        @endphp

        <!-- Introduction -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Introduction') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="intro_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Intro Title')}}" name="intro_title" value="{{ $content ? $content->intro_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="intro_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Intro Subtitle')}}" name="intro_subtitle" value="{{ $content ? $content->intro_subtitle : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="intro_short_note">{{translate('Short Note')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Intro Short Note')}}" name="intro_short_note" value="{{ $content ? $content->intro_short_note : '' }}" required>
				</div>
			</div>
		</div>

        <!-- Description -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Description') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="description_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Description Title')}}" name="description_title" value="{{ $content ? $content->description_title : '' }}" required>
				</div>
			</div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_1_title">{{translate('Box One Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box One Title')}}" name="description_box_1_title" value="{{ $content ? $content->description_box_1_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_1_subtitle">{{translate('Box One Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box One Subtitle')}}" name="description_box_1_subtitle" value="{{ $content ? $content->description_box_1_subtitle : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_2_title">{{translate('Box Two Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Two Title')}}" name="description_box_2_title" value="{{ $content ? $content->description_box_2_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_2_subtitle">{{translate('Box Two Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Two Subtitle')}}" name="description_box_2_subtitle" value="{{ $content ? $content->description_box_2_subtitle : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_3_title">{{translate('Box Three Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Three Title')}}" name="description_box_3_title" value="{{ $content ? $content->description_box_3_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="description_box_3_subtitle">{{translate('Box Three Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Three Subtitle')}}" name="description_box_3_subtitle" value="{{ $content ? $content->description_box_3_subtitle : '' }}" required>
                </div>
            </div>
		</div>

        <!-- Benifits -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Benifits') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="benifits_banner_image">{{translate('Bnner Image')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<div class="input-group " data-toggle="aizuploader" data-type="image">
							<div class="input-group-prepend">
								<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
						</div>
						<div class="form-control file-amount">{{ translate('Choose File') }}</div>
						<input type="hidden" name="benifits_banner_image" class="selected-files" value="{{ $content ? $content->benifits_banner_image : '' }}" required>
					</div>
					<div class="file-preview">
					</div>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="benifits_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Benifits Title')}}" name="benifits_title" value="{{ $content ? $content->benifits_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="benifits_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Benifits Subtitle')}}" name="benifits_subtitle" value="{{ $content ? $content->benifits_subtitle : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="benifits">{{translate('Benifits')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Benifits')}}" name="benifits[]" value="{{ $content ? json_decode($content->benifits)[0] : '' }}" required>
                    <div id="addMoreBenifits">
                        @if($content)
                            @foreach(json_decode($content->benifits) as $key => $benifits)
                                @if($key != 0)
                                <div class="row mt-2 align-items-center justify-content-between">
                                    <div class="col-11">
                                        <input type="text" class="form-control" placeholder="{{translate("Benifits")}}" name="benifits[]" value="{{ $benifits }}" required>
                                    </div>
                                    <div class="col">
                                        <a href="javascript:void(0);">
                                            <i class="las la-times-circle fs-28 text-danger" onclick="removeElements(this, '.row')"></i>
                                        </a>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <button type="button" class="btn btn-xs btn-success mt-3" onclick="addMoreElements('#BenifitsElemnt', '#addMoreBenifits')">Add more</button>
				</div>
			</div>
		</div>

        <!-- Categories -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Categories') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="category_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Category Title')}}" name="category_title" value="{{ $content ? $content->category_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="category_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Category Subtitle')}}" name="category_subtitle" value="{{ $content ? $content->category_subtitle : '' }}" required>
				</div>
			</div>
		</div>

        <!-- FAQ -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('FAQ') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="faq_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('FAQ Title')}}" name="faq_title" value="{{ $content ? $content->faq_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="faq_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('FAQ Subtitle')}}" name="faq_subtitle" value="{{ $content ? $content->faq_subtitle : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="faq_question">{{translate('FAQ')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<div class="border px-3 pt-3">
                        <input type="text" class="form-control mb-2" placeholder="{{translate('FAQ Question')}}" name="faq_question[]" value="{{ $content ? json_decode($content->faq_question)[0] : '' }}" required>
                        <textarea
                            class="aiz-text-editor form-control"
                            data-buttons='[["font", ["bold", "underline", "italic", "clear"]],["para", ["ul", "ol", "paragraph"]],["style", ["style"]],["color", ["color"]],["table", ["table"]],["insert", ["link", "picture", "video"]],["view", ["fullscreen", "codeview", "undo", "redo"]]]'
                            placeholder="{{translate('FAQ Answer')}}"
                            data-min-height="200"
                            name="faq_answer[]"
                        >{!! $content ? json_decode($content->faq_answer)[0] : '' !!}</textarea>
                    </div>
                    <div id="addMorefaqElemnt">
                        @if($content)
                            @foreach(json_decode($content->faq_question) as $key => $faq_question)
                                @if($key != 0)
                                <div class="row mt-3 justify-content-between">
                                    <div class="col-11">
                                        <div class="border px-3 pt-3">
                                            <input type="text" class="form-control mb-2" placeholder="{{translate('FAQ Question')}}" name="faq_question[]" value="{{ $faq_question }}" required>
                                            <textarea
                                                class="aiz-text-editor form-control"
                                                data-buttons='[["font", ["bold", "underline", "italic", "clear"]],["para", ["ul", "ol", "paragraph"]],["style", ["style"]],["color", ["color"]],["table", ["table"]],["insert", ["link", "picture", "video"]],["view", ["fullscreen", "codeview", "undo", "redo"]]]'
                                                placeholder="{{translate('FAQ Answer')}}"
                                                data-min-height="200"
                                                name="faq_answer[]"
                                            >{!! json_decode($content->faq_answer)[$key] !!}</textarea>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="javascript:void(0);">
                                            <i class="las la-times-circle fs-28 text-danger" onclick="removeElements(this, '.row')"></i>
                                        </a>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <button type="button" class="btn btn-xs btn-success mt-3" onclick="addMoreElements('#faqElemnt', '#addMorefaqElemnt')">Add more</button>
				</div>
			</div>
		</div>

        <!-- Support -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Support') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="support_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Support Title')}}" name="support_title" value="{{ $content ? $content->support_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="support_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Support Subtitle')}}" name="support_subtitle" value="{{ $content ? $content->support_subtitle : '' }}" required>
				</div>
			</div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_1_title">{{translate('Box One Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box One Title')}}" name="support_box_1_title" value="{{ $content ? $content->support_box_1_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_1_subtitle">{{translate('Box One Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box One Subtitle')}}" name="support_box_1_subtitle" value="{{ $content ? $content->support_box_1_subtitle : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_2_title">{{translate('Box Two Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Two Title')}}" name="support_box_2_title" value="{{ $content ? $content->support_box_2_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_2_subtitle">{{translate('Box Two Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Two Subtitle')}}" name="support_box_2_subtitle" value="{{ $content ? $content->support_box_2_subtitle : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_3_title">{{translate('Box Three Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Three Title')}}" name="support_box_3_title" value="{{ $content ? $content->support_box_3_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_3_subtitle">{{translate('Box Three Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Three Subtitle')}}" name="support_box_3_subtitle" value="{{ $content ? $content->support_box_3_subtitle : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_4_title">{{translate('Box Four Title')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Four Title')}}" name="support_box_4_title" value="{{ $content ? $content->support_box_4_title : '' }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-from-label" for="support_box_4_subtitle">{{translate('Box Four Subtitle')}} <span class="text-danger">*</span></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="{{translate('Box Four Subtitle')}}" name="support_box_4_subtitle" value="{{ $content ? $content->support_box_4_subtitle : '' }}" required>
                </div>
            </div>
		</div>

        <!-- Conclusion -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Conclusion') }}</h6>
		</div>
        <div class="card-body px-0">
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="conclusion_title">{{translate('Title')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Conclusion Title')}}" name="conclusion_title" value="{{ $content ? $content->conclusion_title : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="conclusion_subtitle">{{translate('Subtitle')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Conclusion Subtitle')}}" name="conclusion_subtitle" value="{{ $content ? $content->conclusion_subtitle : '' }}" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="conclusion_short_note">{{translate('Short Note')}} <span class="text-danger">*</span></label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Conclusion Short Note')}}" name="conclusion_short_note" value="{{ $content ? $content->conclusion_short_note : '' }}" required>
				</div>
			</div>
		</div>

        <!-- Seo Fields -->
		<div class="card-header px-0">
			<h6 class="fw-600 mb-0">{{ translate('Seo Fields') }}</h6>
		</div>
		<div class="card-body px-0">

			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="meta_title">{{translate('Meta Title')}}</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" placeholder="{{translate('Title')}}" name="meta_title" value="{{ $page->meta_title }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="meta_description">{{translate('Meta Description')}}</label>
				<div class="col-sm-10">
					<textarea class="resize-off form-control" placeholder="{{translate('Description')}}" name="meta_description">{!! $page->meta_description !!}</textarea>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="keywords">{{translate('Keywords')}}</label>
				<div class="col-sm-10">
					<textarea class="resize-off form-control" placeholder="{{translate('Keyword, Keyword')}}" name="keywords">{!! $page->keywords !!}</textarea>
					<small class="text-muted">{{ translate('Separate with coma') }}</small>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-2 col-from-label" for="meta_image">{{translate('Meta Image')}}</label>
				<div class="col-sm-10">
					<div class="input-group " data-toggle="aizuploader" data-type="image">
							<div class="input-group-prepend">
								<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
						</div>
						<div class="form-control file-amount">{{ translate('Choose File') }}</div>
						<input type="hidden" name="meta_image" class="selected-files" value="{{ $page->meta_image }}">
					</div>
					<div class="file-preview">
					</div>
				</div>
			</div>

			<div class="text-right">
				<button type="submit" class="btn btn-primary">{{ translate('Update Page') }}</button>
			</div>
		</div>
	</form>
</div>

{{-- Benifits input element --}}
<div class="d-none" id="BenifitsElemnt">
    <div class="row mt-2 align-items-center justify-content-between">
        <div class="col-11">
            <input type="text" class="form-control" placeholder="{{translate("Benifits")}}" name="benifits[]" value="" required>
        </div>
        <div class="col">
            <a href="javascript:void(0);">
                <i class="las la-times-circle fs-28 text-danger" onclick="removeElements(this, '.row')"></i>
            </a>
        </div>
    </div>
</div>

{{-- FAQ element --}}
<div class="d-none" id="faqElemnt">
    <div class="row mt-3 justify-content-between">
        <div class="col-11">
            <div class="border px-3 pt-3">
                <input type="text" class="form-control mb-2" placeholder="{{translate('FAQ Question')}}" name="faq_question[]" value="" required>
                <textarea
                    class="aiz-text-editor form-control"
                    data-buttons='[["font", ["bold", "underline", "italic", "clear"]],["para", ["ul", "ol", "paragraph"]],["style", ["style"]],["color", ["color"]],["table", ["table"]],["insert", ["link", "picture", "video"]],["view", ["fullscreen", "codeview", "undo", "redo"]]]'
                    placeholder="{{translate('FAQ Answer')}}"
                    data-min-height="200"
                    name="faq_answer[]"
                ></textarea>
            </div>
        </div>
        <div class="col">
            <a href="javascript:void(0);">
                <i class="las la-times-circle fs-28 text-danger" onclick="removeElements(this, '.row')"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script>
        function addMoreElements(e, el) {
            $(el).append($(e).html());
        }

        function removeElements(e, el) {
            e.closest(el).remove();
        }
    </script>
@endsection
