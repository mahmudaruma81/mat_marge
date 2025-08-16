@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Automatic Banned Dashboard') }}</h1>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-sm-4">
            <div class="dashboard-box bg-white mb-2rem overflow-hidden">
                <div class="d-flex flex-column justify-content-between h-100">
                    <a href="{{ route('sellers.auto_banned') }}" class="d-flex justify-content-between">
                        <div>
                            <h1 class="fs-30 fw-600 text-dark mb-1">
                                {{ $ttlShops }}
                            </h1>
                            <h3 class="fs-13 fw-600 text-secondary mb-0">{{ translate('Banned Sellers') }}</h3>
                        </div>
                        <div class="mt-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                                <path id="Path_41567" data-name="Path 41567"
                                    d="M21,13.75a1.25,1.25,0,0,0,2.5,0,7.508,7.508,0,0,0-4.068-6.667,4.375,4.375,0,1,0-6.865,0A7.508,7.508,0,0,0,8.5,13.75a1.25,1.25,0,0,0,2.5,0,5,5,0,0,1,10,0ZM14.125,4.375A1.875,1.875,0,1,1,16,6.25,1.877,1.877,0,0,1,14.125,4.375ZM10.932,24.083a4.375,4.375,0,1,0-6.865,0A7.508,7.508,0,0,0,0,30.75a1.25,1.25,0,0,0,2.5,0,5,5,0,0,1,10,0,1.25,1.25,0,0,0,2.5,0A7.508,7.508,0,0,0,10.932,24.083ZM5.625,21.375A1.875,1.875,0,1,1,7.5,23.25,1.877,1.877,0,0,1,5.625,21.375Zm22.307,2.708a4.375,4.375,0,1,0-6.865,0A7.508,7.508,0,0,0,17,30.75a1.25,1.25,0,0,0,2.5,0,5,5,0,0,1,10,0,1.25,1.25,0,0,0,2.5,0A7.508,7.508,0,0,0,27.932,24.083Zm-5.307-2.708A1.875,1.875,0,1,1,24.5,23.25,1.877,1.877,0,0,1,22.625,21.375Zm0,0"
                                    fill="#d5d6db" />
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-4">
            <div class="dashboard-box bg-white mb-2rem overflow-hidden">
                <div class="d-flex flex-column justify-content-between h-100">
                    <a href="{{ route('sellers.pending_orders') }}" class="d-flex justify-content-between">
                        <div>
                            <h1 class="fs-30 fw-600 text-dark mb-1">
                                {{ $orders }}
                            </h1>
                            <h3 class="fs-13 fw-600 text-secondary mb-0">{{ translate('Delivery Pending') }}</h3>
                        </div>
                        <div class="mt-2">
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="32" height="32"
                                viewBox="0 0 24 24">
                                <path
                                    d="M 2 3 L 2 18 C 2 19.64497 3.3550302 21 5 21 L 19 21 C 20.64497 21 22 19.64497 22 18 L 22 7 L 20 7 L 20 18 C 20 18.56503 19.56503 19 19 19 C 18.43497 19 18 18.56503 18 18 L 18 3 L 2 3 z M 4 5 L 16 5 L 16 18 C 16 18.388348 16.278986 18.657986 16.416016 19 L 5 19 C 4.4349698 19 4 18.56503 4 18 L 4 5 z M 6 7 L 6 10 L 14 10 L 14 7 L 6 7 z M 6 12 L 6 14 L 14 14 L 14 12 L 6 12 z M 6 16 L 6 18 L 14 18 L 14 16 L 6 16 z"
                                    fill="#d5d6db"></path>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <form class="" id="sort_sellers" action="" method="GET">
            <div class="card-header row gutters-5">
                <div class="col">
                    <h5 class="mb-md-0 h6">{{ translate('Automatic Banned Sellers') }}</h5>
                </div>

                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <input type="text" class="form-control" id="search"
                            name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset
                            placeholder="{{ translate('Type name or email & Enter') }}">
                    </div>
                </div>
            </div>

            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>


                            <th>{{ translate('Name') }}</th>
                            <th  data-breakpoints="md">{{ translate('Phone') }}</th>
                            <th  data-breakpoints="md">{{ translate('Email Address') }}</th>
                            <th  data-breakpoints="md">{{ translate('View Order') }}</th>
                            <th  data-breakpoints="md">{{ translate('Approval') }}</th>
                            <th  data-breakpoints="md">{{ translate('Num. of Products') }}</th>
                            <th  data-breakpoints="md">{{ translate('Due to seller') }}</th>
                            @if (get_setting('seller_commission_type') == 'seller_based')
                                <th  data-breakpoints="md">{{ translate('Commission') }}</th>
                            @endif
                            <th  data-breakpoints="md">{{ translate('Banned Date') }}</th>
                            <th  data-breakpoints="md">{{ translate('Status') }}</th>
                            <th width="10%">{{ translate('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shops as $key => $shop)
                            <tr>

                                <td>
                                    @if ($shop->user->banned == 1)
                                        <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                    @endif {{ $shop->name }}
                                </td>
                                <td>{{ $shop->user->phone }}</td>
                                <td>{{ $shop->user->email }}</td>
                                <td>
                                    @if ($shop->autoban != null)
                                        @php
                                            $autoban = json_decode($shop->autoban);
                                        @endphp
                                        <a href="{{ route('all_orders.show', encrypt($autoban->order)) }}">
                                            <span class="badge badge-inline badge-info">#{{ $autoban->order }}</span>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @can('ban_seller')
                                        @if ($shop->user->banned != 1)
                                            <a href="javascript:void();"
                                                onclick="confirm_ban('{{ route('sellers.ban', $shop->id) }}');"
                                                class="btn btn-success btn-xs">
                                                {{ translate('Ban seller') }}
                                                <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <a href="javascript:void();"
                                                onclick="confirm_unban('{{ route('sellers.ban', $shop->id) }}');"
                                                class="btn btn-danger btn-xs">
                                                {{ translate('Unban seller') }}
                                                <i class="fa fa-check" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    @endcan
                                </td>
                                <td>{{ $shop->user->products->count() }}</td>
                                <td>
                                    @if ($shop->admin_to_pay >= 0)
                                        {{ single_price($shop->admin_to_pay) }}
                                    @else
                                        {{ single_price(abs($shop->admin_to_pay)) }} ({{ translate('Due to Admin') }})
                                    @endif
                                </td>
                                @if (get_setting('seller_commission_type') == 'seller_based')
                                    <td>{{ $shop->commission_percentage }}%</td>
                                @endif
                                <td>
                                    @if ($shop->autoban != null)
                                        @php
                                            $autoban = json_decode($shop->autoban);
                                        @endphp
                                        {{ $autoban->time }}
                                    @endif
                                </td>
                                <td>
                                    @if ($shop->user->banned)
                                        <span class="badge badge-inline badge-danger">{{ translate('Ban') }}</span>
                                    @else
                                        <span class="badge badge-inline badge-success">{{ translate('Regular') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-sm btn-circle btn-soft-primary btn-icon dropdown-toggle no-arrow"
                                            data-toggle="dropdown" href="javascript:void(0);" role="button"
                                            aria-haspopup="false" aria-expanded="false">
                                            <i class="las la-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-xs">
                                            @can('view_seller_profile')
                                                <a href="javascript:void();"
                                                    onclick="show_seller_profile('{{ $shop->id }}');"
                                                    class="dropdown-item">
                                                    {{ translate('Profile') }}
                                                </a>
                                            @endcan
                                            @can('login_as_seller')
                                                <a href="{{ route('sellers.login', encrypt($shop->id)) }}"
                                                    class="dropdown-item">
                                                    {{ translate('Log in as this Seller') }}
                                                </a>
                                            @endcan
                                            @can('pay_to_seller')
                                                <a href="javascript:void();"
                                                    onclick="show_seller_payment_modal('{{ $shop->id }}');"
                                                    class="dropdown-item">
                                                    {{ translate('Go to Payment') }}
                                                </a>
                                            @endcan
                                            @can('seller_payment_history')
                                                <a href="{{ route('sellers.payment_history', encrypt($shop->user_id)) }}"
                                                    class="dropdown-item">
                                                    {{ translate('Payment History') }}
                                                </a>
                                            @endcan
                                            @can('seller_commission_configuration')
                                                <a href="javascript:void();" onclick="set_commission('{{ $shop->id }}');"
                                                    class="dropdown-item">
                                                    {{ translate('Set Commission') }}
                                                </a>
                                            @endcan
                                            @can('edit_seller')
                                                <a href="{{ route('sellers.edit', encrypt($shop->id)) }}"
                                                    class="dropdown-item">
                                                    {{ translate('Edit') }}
                                                </a>
                                            @endcan
                                            @can('ban_seller')
                                                @if ($shop->user->banned != 1)
                                                    <a href="javascript:void();"
                                                        onclick="confirm_ban('{{ route('sellers.ban', $shop->id) }}');"
                                                        class="dropdown-item">
                                                        {{ translate('Ban this seller') }}
                                                        <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                                    </a>
                                                @else
                                                    <a href="javascript:void();"
                                                        onclick="confirm_unban('{{ route('sellers.ban', $shop->id) }}');"
                                                        class="dropdown-item">
                                                        {{ translate('Unban this seller') }}
                                                        <i class="fa fa-check text-success" aria-hidden="true"></i>
                                                    </a>
                                                @endif
                                            @endcan
                                            @can('delete_seller')
                                                <a href="javascript:void();" class="dropdown-item confirm-delete"
                                                    data-href="{{ route('sellers.destroy', $shop->id) }}" class="">
                                                    {{ translate('Delete') }}
                                                </a>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination">
                    {{ $shops->appends(request()->input())->links() }}
                </div>
            </div>
        </form>
    </div>
@endsection

@section('modal')
    <!-- Delete Modal -->
    @include('modals.delete_modal')
    <!-- Bulk Delete modal -->
    @include('modals.bulk_delete_modal')

    <!-- Seller Profile Modal -->
    <div class="modal fade" id="profile_modal">
        <div class="modal-dialog">
            <div class="modal-content" id="profile-modal-content">

            </div>
        </div>
    </div>

    <!-- Seller Payment Modal -->
    <div class="modal fade" id="payment_modal">
        <div class="modal-dialog">
            <div class="modal-content" id="payment-modal-content">

            </div>
        </div>
    </div>

    <!-- Ban Seller Modal -->
    <div class="modal fade" id="confirm-ban">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Confirmation') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <p>{{ translate('Do you really want to ban this seller?') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <a class="btn btn-primary" id="confirmation">{{ translate('Proceed!') }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Unban Seller Modal -->
    <div class="modal fade" id="confirm-unban">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Confirmation') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <p>{{ translate('Do you really want to unban this seller?') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <a class="btn btn-primary" id="confirmationunban">{{ translate('Proceed!') }}</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Set Selelr Commission --}}
    <div class="modal fade" id="set_seller_commission">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Set Seller Commission') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                    </button>
                </div>
                <form class="form-horizontal" action="{{ route('set_seller_based_commission') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="seller_ids" value="" id="seller_ids">
                        <div class="form-group row">
                            <label class="col-md-3 col-from-label">{{ translate('Selle Commission') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="number" lang="en" min="0" max="100" step="0.01"
                                        placeholder="{{ translate('Commission Percentage') }}"
                                        name="commission_percentage" class="form-control" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit"
                            class="btn btn-primary btn-sm text-white">{{ translate('save!') }}</button>
                        <button type="button" class="btn btn-sm btn-light"
                            data-dismiss="modal">{{ translate('Cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).on("change", ".check-all", function() {
            if (this.checked) {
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

        function show_seller_payment_modal(id) {
            $.post('{{ route('sellers.payment_modal') }}', {
                _token: '{{ @csrf_token() }}',
                id: id
            }, function(data) {
                $('#payment_modal #payment-modal-content').html(data);
                $('#payment_modal').modal('show', {
                    backdrop: 'static'
                });
                $('.demo-select2-placeholder').select2();
            });
        }

        function show_seller_profile(id) {
            $.post('{{ route('sellers.profile_modal') }}', {
                _token: '{{ @csrf_token() }}',
                id: id
            }, function(data) {
                $('#profile_modal #profile-modal-content').html(data);
                $('#profile_modal').modal('show', {
                    backdrop: 'static'
                });
            });
        }



        function sort_sellers(el) {
            $('#sort_sellers').submit();
        }

        function confirm_ban(url) {
            if ('{{ env('DEMO_MODE') }}' == 'On') {
                AIZ.plugins.notify('info', '{{ translate('Data can not change in demo mode.') }}');
                return;
            }

            $('#confirm-ban').modal('show', {
                backdrop: 'static'
            });
            document.getElementById('confirmation').setAttribute('href', url);
        }

        function confirm_unban(url) {
            if ('{{ env('DEMO_MODE') }}' == 'On') {
                AIZ.plugins.notify('info', '{{ translate('Data can not change in demo mode.') }}');
                return;
            }

            $('#confirm-unban').modal('show', {
                backdrop: 'static'
            });
            document.getElementById('confirmationunban').setAttribute('href', url);
        }

        function bulk_delete() {
            var data = new FormData($('#sort_sellers')[0]);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('bulk-seller-delete') }}",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response == 1) {
                        location.reload();
                    }
                }
            });
        }

        // Set Commission
        function set_commission(shop_id) {
            var sellerIds = [];
            sellerIds.push(shop_id);
            $('#seller_ids').val(sellerIds);
            $('#set_seller_commission').modal('show', {
                backdrop: 'static'
            });
        }

        // Set seller bulk commission
        function set_bulk_commission() {
            var sellerIds = [];
            $(".check-one[name='id[]']:checked").each(function() {
                sellerIds.push($(this).val());
            });
            if (sellerIds.length > 0) {
                $('#seller_ids').val(sellerIds);
                $('#set_seller_commission').modal('show', {
                    backdrop: 'static'
                });
            } else {
                AIZ.plugins.notify('danger', '{{ translate('Please Select Seller first.') }}');
            }
        }
    </script>
@endsection
