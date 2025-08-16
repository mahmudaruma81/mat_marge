@extends('backend.layouts.app')

@section('content')
    <style>
        table tr td {
            vertical-align: middle !important;
        }
    </style>
    <div class="card border-0">
        <form class="" id="sort_ads" action="" method="GET">
            <div class="card-header row gutters-5 border-0 px-3">
                <div class="col">
                    <h5 class="mb-md-0 h6">{{ translate('Advertisements') }}</h5>
                </div>
                <div class="col-md-2 ml-auto">
                    <select class="form-control form-control-sm mb-2 mb-md-0" name="type" id="type"
                        onchange="sort_ads()">
                        <option value="">{{ translate('Sort By') }}</option>
                        <option value="status,desc"
                            @isset($col_name, $query) @if ($col_name == 'status' && $query == 'desc') selected @endif @endisset>
                            {{ translate('Approved') }}</option>
                        <option value="status,asc"
                            @isset($col_name, $query) @if ($col_name == 'status' && $query == 'asc') selected @endif @endisset>
                            {{ translate('Pending') }}</option>
                        <option value="is_active,desc"
                            @isset($col_name, $query) @if ($col_name == 'is_active' && $query == 'desc') selected @endif @endisset>
                            {{ translate('Active') }}</option>
                        <option value="is_active,asc"
                            @isset($col_name, $query) @if ($col_name == 'is_active' && $query == 'asc') selected @endif @endisset>
                            {{ translate('Inactive') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <input type="text" class="form-control form-control-sm" name="search"
                            value="{{ $sort_search }}" placeholder="{{ translate('Type & Enter for Search') }}">
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th data-breakpoints="sm">{{ translate('Seller') }}</th>
                            <th data-breakpoints="sm">{{ translate('Advertisement') }}</th>
                            {{-- <th data-breakpoints="md">{{ translate('Ad Type') }}</th> --}}
                            <th data-breakpoints="md">{{ translate('Status') }}</th>
                            <th data-breakpoints="sm">{{ translate('Approve') }}</th>
                            <th data-breakpoints="sm">{{ translate('Featured') }}</th>
                            <th data-breakpoints="md">{{ translate('Bid Amount') }}</th>
                            {{-- <th data-breakpoints="md">{{ translate('Transactions') }}</th> --}}
                            <th data-breakpoints="md">{{ translate('Impressions') }}</th>
                            <th data-breakpoints="md">{{ translate('Clicks') }}</th>
                            <th data-breakpoints="md">{{ translate('Feedback') }}</th>
                            <th data-breakpoints="sm" class="text-right">{{ translate('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ads as $ad)
                            <tr>
                                <td>{{ $ad->seller->name }}</td>
                                <td>{{ $ad->name }}</td>
                                {{-- <td>{{ $ad->type }}</td> --}}
                                <td>
                                    <span class="badge badge-inline {{ $ad->is_active == 1 ? 'badge-success' : 'badge-danger' }}">
                                        {{ $ad->is_active == 1 ? translate('Active') : translate('Inactive') }}
                                    </span>
                                </td>
                                <td>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input onchange="update_approval(this)" value="{{ $ad->id }}" type="checkbox"
                                            @if ($ad->status == 1) checked @endif>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input onchange="update_featured(this)" value="{{ $ad->id }}" type="checkbox"
                                            @if ($ad->featured == 1) checked @endif>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>{{ single_price($ad->bid_amount) }}</td>
                                {{-- <td>{{ single_price($ad->transactions->sum('amount')) }}</td> --}}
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
                                        <button type="button"
                                            class="btn btn-sm btn-circle btn-soft-primary btn-icon dropdown-toggle justify-content-center no-arrow"
                                            data-toggle="dropdown" href="javascript:void(0);" role="button"
                                            aria-haspopup="false" aria-expanded="false">
                                            <i class="las la-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-sm">
                                            <a href="{{ route('ads.show', ['ad' => $ad->id]) }}" class="dropdown-item">
                                                {{ translate('Show') }}
                                            </a>

                                            {{-- feedback --}}
                                            @if ($ad->note == null)
                                                <a href="javascript:void(0);"
                                                    onclick="ad_feedback('{{ route('ads.feedback', $ad->id) }}');"
                                                    class="dropdown-item">
                                                    {{ translate('Give Feedback') }}
                                                    <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                                </a>
                                            @endif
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


    {{-- modal --}}
    <!-- Feed back Modal -->
    <div class="modal fade" id="ad_feedback_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Feedback regarding the ad campaign') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" id="feedback_form">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="feedback">{{ translate('Feedback') }}</label>
                            <textarea class="aiz-text-editor form-control" name="feedback" id="feedback" rows="4"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light"
                                data-dismiss="modal">{{ translate('Cancel') }}</button>
                            <button type="submit" class="btn btn-primary"
                                onclick="submitFeedback(event)">{{ translate('Submit!') }}</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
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

@section('script')
    <script type="text/javascript">
        function sort_ads() {
            $('#sort_ads').submit();
        }

        function update_approval(el) {
            if (el.checked) {
                var status = 1;
            } else {
                var status = 0;
            }
            $.post("{{ route('ads.approval') }}", {
                _token: '{{ csrf_token() }}',
                id: el.value,
                status: status
            }, function(data) {
                if (data == 1) {
                    AIZ.plugins.notify('success', '{{ translate('Adertisement approval updated successfully') }}');
                } else {
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                    location.reload();
                }
            });
        }

        function update_featured(el) {
            if (el.checked) {
                var status = 1;
            } else {
                var status = 0;
            }
            $.post("{{ route('ads.featured') }}", {
                _token: '{{ csrf_token() }}',
                id: el.value,
                status: status
            }, function(data) {
                if (data == 1) {
                    AIZ.plugins.notify('success', '{{ translate('Adertisement featured updated successfully') }}');
                } else {
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                    location.reload();
                }
            });
        }

        function ad_feedback(url) {
            $('#feedback_form').prop('action', url);
            $('#ad-feedback_modal').modal('show', {
                backdrop: 'static'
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
