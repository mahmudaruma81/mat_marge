@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Help Center') }}</h1>
		</div>
	</div>
</div>

<div class="card">
    @can('add_website_help_center')
        <div class="card-header">
            <h6 class="mb-0 fw-600">{{ translate('All Questions') }}</h6>
            <a href="{{ route('website.help-center.create') }}" class="btn btn-circle btn-info">{{ translate('Add New') }}</a>
        </div>
    @endcan
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="sm">#</th>
                    <th>{{translate('Name')}}</th>
                    <th data-breakpoints="sm">{{translate('Category')}}</th>
                    <th data-breakpoints="sm">{{translate('Details')}}</th>
                    <th data-breakpoints="sm">{{translate('Top Question')}}</th>
                    <th class="text-right">{{translate('Actions')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($help_centers as $key => $help_center)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $help_center->category->name }}</td>
                    <td>{{ $help_center->title }}</td>
                    <td>
                        <span class="badge badge-inline badge-info" style="cursor: pointer;" onclick="show_details({{ $help_center->id }})">
                            {{ Translate('Show') }}
                        </span>
                    </td>
                    <td>
                        <label class="aiz-switch aiz-switch-success mb-0">
                            <input onchange="update_help_cenetr(this)" value="{{ $help_center->id }}" type="checkbox" <?php if ($help_center->is_top == 1) echo "checked"; ?> >
                            <span class="slider round"></span>
                        </label>
                    </td>
                    <td class="text-right">
                        <a href="{{ route('website.help-center.edit', $help_center->id) }}" class="btn btn-icon btn-circle btn-sm btn-soft-primary" title="Edit">
                            <i class="las la-pen"></i>
                        </a>
                        <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('website.help-center.destroy', $help_center->id)}} " title="{{ translate('Delete') }}">
                            <i class="las la-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@endsection

@section('modal')
    @include('modals.delete_modal')

    <!-- Feed back show Modal -->
    <div class="modal fade" id="show_details_modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Details regarding the Help') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="details_show"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function show_details(id) {
            $.post("{{ route('website.help-center.details') }}", {
                _token: '{{ csrf_token() }}',
                id: id
            }, function(data) {
                $('#show_details_modal #details_show').html(data);
                $('#show_details_modal').modal('show', {
                    backdrop: 'static'
                });
            });

        }
        

        function update_help_cenetr(el){
            if(el.checked){
                var status = 1;
            } else{
                var status = 0;
            }
            $.post('{{ route("website.help-center.update-status") }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate("Top question status updated successfully") }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate("Something went wrong") }}');
                }
            });
        }
    </script>
@endsection
