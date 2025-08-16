@extends('seller.layouts.app')

@section('panel_content')
    <style>
        table tr td{
            vertical-align: middle !important;
        }
    </style>
    <div class="card border-0">
        <form class="" id="sort_ads" action="" method="GET">
            <div class="card-header row gutters-5 border-0 px-0">
                <div class="col">
                    <h5 class="mb-md-0 h6">{{ translate('Advertisements') }}</h5>
                </div>
                <div class="dropdown mb-2 mb-md-0">
                    <button class="btn border dropdown-toggle text-secondary fs-13" type="button" data-toggle="dropdown">
                        {{translate('Bulk Action')}}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item confirm-alert" href="javascript:void(0)"  data-target="#bulk-delete-modal"> {{translate('Delete selection')}}</a>
                    </div>
                </div>
                <div class="col-md-2 ml-auto">
                    <select class="form-control form-control-sm aiz-selectpicker mb-2 mb-md-0" name="type" id="type" onchange="sort_ads()">
                        <option value="">{{ translate('Sort By') }}</option>
                        <option value="status,desc" @isset($col_name , $query) @if($col_name == 'status' && $query == 'desc') selected @endif @endisset>{{translate('Approved')}}</option>
                        <option value="status,asc" @isset($col_name , $query) @if($col_name == 'status' && $query == 'asc') selected @endif @endisset>{{translate('Pending')}}</option>
                        <option value="is_active,desc" @isset($col_name , $query) @if($col_name == 'is_active' && $query == 'desc') selected @endif @endisset>{{translate('Active')}}</option>
                        <option value="is_active,asc" @isset($col_name , $query) @if($col_name == 'is_active' && $query == 'asc') selected @endif @endisset>{{translate('Inactive')}}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <input type="text" class="form-control form-control-sm" name="search" value="{{ $sort_search }}" placeholder="{{ translate('Type & Enter for Search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-0 text-right">
                        <a href="{{ route('seller.ads.create')}}" class="btn btn-sm btn-outline-info" style="border-radius: 24px;">Create New Ad</a>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>
                                <div class="form-group">
                                    <div class="aiz-checkbox-inline">
                                        <label class="aiz-checkbox">
                                            <input type="checkbox" class="check-all">
                                            <span class="aiz-square-check"></span>
                                        </label>
                                    </div>
                                </div>
                            </th>
                            <th data-breakpoints="sm">{{translate('Advertisement')}}</th>
                            {{-- <th data-breakpoints="md">{{translate('Ad Type')}}</th> --}}
                            <th data-breakpoints="sm">{{translate('Status')}}</th>
                            <th data-breakpoints="md">{{translate('Bid Amount')}}</th>
                            <th data-breakpoints="md">{{translate('Transactions')}}</th>
                            <th data-breakpoints="md">{{translate('Impressions')}}</th>
                            <th data-breakpoints="md">{{translate('Clicks')}}</th>
                            <th data-breakpoints="md">{{ translate('Feedback') }}</th>
                            <th data-breakpoints="sm" class="text-right">{{translate('Actions')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ads as $ad)
                        <tr>
                            <td>
                                <div class="form-group d-inline-block">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" class="check-one" name="id[]" value="{{ $ad->id }}">
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </div>
                            </td>
                            <td>{{ $ad->name }}</td>
                            {{-- <td>{{ $ad->type }}</td> --}}
                            <td>
                                <span class="badge badge-inline {{ $ad->status == 1 ? 'badge-success' : 'badge-warning' }}">
                                    {{ $ad->status == 1 ? 'Approved' : 'Pending' }}
                                </span>
                                <span class="badge badge-inline {{ $ad->is_active == 1 ? 'badge-info' : 'badge-danger' }}">
                                    {{ $ad->is_active == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ single_price($ad->bid_amount) }}</td>
                            <td>{{ single_price($ad->transactions->sum('amount')) }}</td>
                            <td>
                                <span class="d-flex flex-column">
                                    <span class="fs-14">{{ count($ad->impressions) }}</span>
                                    {{-- <span class="fs-13 text-secondary">32%</span> --}}
                                </span>
                            </td>
                            <td>
                                <span class="d-flex flex-column">
                                    <span class="fs-14">{{ count($ad->clicks) }}</span>
                                    {{-- <span class="fs-13 text-secondary">42%</span> --}}
                                </span>
                            </td>
                            <td>
                                @if ($ad->note != null)
                                <span class="badge badge-inline badge-info" style="cursor: pointer;" onclick="show_feedback('{{ $ad->note }}')">
                                    {{ Translate('Show') }}
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown float-right">
                                    <button type="button" class="btn btn-sm btn-circle btn-soft-primary btn-icon dropdown-toggle justify-content-center no-arrow" data-toggle="dropdown" href="javascript:void(0);" role="button" aria-haspopup="false" aria-expanded="false">
                                        <i class="las la-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-sm">
                                        <a href="{{ route('seller.ads.edit', ['ad' => $ad->id])}}" class="dropdown-item">
                                            {{translate('Edit')}}
                                        </a>
                                        <a href="{{ route('seller.ads.show', ['ad' => $ad->id])}}" class="dropdown-item">
                                            {{translate('Show')}}
                                        </a>
                                        <a href="javascript:void(0);" class="dropdown-item confirm-delete" data-href="{{ route('seller.ads.delete', ['ad' => $ad->id])}}" class="">
                                            {{translate('Delete')}}
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination">
                    {{ $ads->appends(request()->input())->links() }}
                </div>
            </div>
        </form>
    </div>

    <!-- Feed back show Modal -->
    <div class="modal fade" id="show_feedback_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Feedback regarding the ad campaign') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="feedback_show"></div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('modal')
    <!-- Delete modal -->
    @include('modals.delete_modal')
    <!-- Bulk Delete modal -->
    @include('modals.bulk_delete_modal')
@endsection

@section('script')
    <script type="text/javascript">

        $(document).on("change", ".check-all", function() {
            if(this.checked) {
                // Iterate each checkbox
                $('.check-one:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.check-one:checkbox').each(function() {
                    this.checked = false;
                });
            }

        });

        function sort_ads(){
            $('#sort_ads').submit();
        }

        function bulk_delete() {
            var data = new FormData($('#sort_ads')[0]);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('seller.ads.bulk-delete')}}",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response == 1) {
                        location.reload();
                    }
                }
            });
        }

        function show_feedback(data) {
            $('#show_feedback_modal #feedback_show').html(data);
            $('#show_feedback_modal').modal('show', {
                backdrop: 'static'
            });
        }

    </script>
@endsection
