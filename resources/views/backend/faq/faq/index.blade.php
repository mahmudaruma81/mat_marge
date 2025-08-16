@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{translate('All FAQs')}}</h1>
        </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('faq.create') }}" class="btn btn-circle btn-info">
                    <span>{{translate('Add New FAQ')}}</span>
                </a>
            </div>
    </div>
</div>
<div class="card">
    <div class="card-header d-block d-md-flex">
        <h5 class="mb-0 h6">{{ translate('Faq List') }}</h5>
        <form class="" id="sort_categories" action="" method="GET">
            <div class="box-inline pad-rgt pull-left">
                <div class="" style="min-width: 200px;">
                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>{{translate('SI')}}</th>
                    <th>{{translate('Category')}}</th>
                    <th>{{translate('Question')}}</th>
                    <th data-breakpoints="sm">{{translate('Answer')}}</th>
                    <th data-breakpoints="sm">{{translate('Top Question')}}</th>
                    <th width="10%" class="text-right">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($faqs as $key => $faq)
                    <tr>
                        <td>{{ ($key+1) + ($faqs->currentPage() - 1)*$faqs->perPage() }}</td>
                        <td>{{ $faq->faq_category?->name }}</td>
                        <td class="">{{ $faq->question }}</td>
                        <td class="">
                            {{ Str::limit(strip_tags($faq->answer), 50) }}
                         </td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_faq_top_question(this)" value="{{ $faq->id }}" type="checkbox" @if($faq->status == 1) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('faq.edit', $faq->id )}}" title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('faq.destroy', $faq->id)}}" title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $faqs->appends(request()->input())->links() }}
        </div>
    </div>
</div>
@endsection


@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
    <script type="text/javascript">
        function update_faq_top_question(el){
            if(el.checked){
                var status = 1;
            } else{
                var status = 0;
            }
            $.post('{{ route("faq.update-status") }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate("Featured status updated successfully") }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
                }
            });
        }
    </script>
@endsection