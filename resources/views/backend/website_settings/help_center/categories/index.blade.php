@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col">
			<h1 class="h3">{{ translate('Help Categories') }}</h1>
		</div>
	</div>
</div>

<div class="row">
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
    <!-- Help Categories -->
    <div class="col-lg-5 order-1">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Add New Help Category') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('website.help-categoreis.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">{{translate('Name')}}</label>
                        <input type="text" placeholder="{{translate('Name')}}" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3 text-right">
                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- All Helps -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th data-breakpoints="sm">#</th>
                        <th>{{translate('Name')}}</th>
                        <th class="text-right">{{translate('Actions')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($help_center_categories as $key => $help_center_category)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $help_center_category->name }}</td>
                        <td class="text-right">
                            <a href="javascript:void(0)" onclick="editHelpCategory({{ $help_center_category->id }})" class="btn btn-icon btn-circle btn-sm btn-soft-primary" title="Edit">
                                <i class="las la-pen"></i>
                            </a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('website.help-categoreis.destroy', $help_center_category->id)}} " title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>


@endsection

@section('modal')
    @include('modals.delete_modal')

    <!-- Edit Modal -->
    <div class="modal fade" id="editHelpCategoryModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Edit Help Category') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function editHelpCategory(id) {
            $.post("{{ route('website.help-categoreis.details') }}", {
                _token: '{{ csrf_token() }}',
                id: id
            }, function(data) {
                $('#editHelpCategoryModal .modal-body').html(data);
                $('#editHelpCategoryModal').modal('show', {
                    backdrop: 'static'
                });
            });

        }
    </script>
@endsection
