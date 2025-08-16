@extends('seller.layouts.app')
@section('panel_content')

    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Affiliate') }}</h1>
            </div>
        </div>
    </div>

    <div class="row gutters-16 mb-2">
        <!-- Total Earnings -->
        <div class="col-sm-6 col-lg-3 mx-auto mb-4">
            <div class="bg-dark text-white overflow-hidden text-center p-4 h-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.402" height="32"
                    viewBox="0 0 17.402 32">
                    <path id="Path_32606" data-name="Path 32606"
                        d="M14.888-4.338a4.994,4.994,0,0,0-2.021-1.9,6.687,6.687,0,0,0-3.175-.7,5.029,5.029,0,0,0-3.258.969,3.108,3.108,0,0,0-1.2,2.536q0,2.515,3.34,3.175l3.052.577a13.933,13.933,0,0,1,2.8.825,7.913,7.913,0,0,1,2.227,1.381,5.876,5.876,0,0,1,1.485,2.082A7.211,7.211,0,0,1,18.682,7.5a6.445,6.445,0,0,1-.536,2.7,6.111,6.111,0,0,1-1.505,2.041A7.129,7.129,0,0,1,14.332,13.6a11.987,11.987,0,0,1-2.907.66v2.474a1.62,1.62,0,0,1-.371,1.093,1.334,1.334,0,0,1-1.072.433,1.334,1.334,0,0,1-1.072-.433,1.62,1.62,0,0,1-.371-1.093V14.219A9.33,9.33,0,0,1,5.61,13.5a9.09,9.09,0,0,1-2.082-1.258,6.581,6.581,0,0,1-1.34-1.464,6.227,6.227,0,0,1-.7-1.381,2.691,2.691,0,0,1-.206-.948A1.548,1.548,0,0,1,1.734,7.27a1.6,1.6,0,0,1,1.155-.433,1.3,1.3,0,0,1,.928.33,3.373,3.373,0,0,1,.639.866,13.046,13.046,0,0,0,.763,1.175A4.954,4.954,0,0,0,6.332,10.3a5.722,5.722,0,0,0,1.67.8,7.922,7.922,0,0,0,2.351.309,4.989,4.989,0,0,0,3.629-1.175,3.727,3.727,0,0,0,1.2-2.742,3.53,3.53,0,0,0-1.052-2.763,6.445,6.445,0,0,0-3.072-1.361L7.837,2.755A8.572,8.572,0,0,1,3.115.507a5.631,5.631,0,0,1-1.381-3.9A5.738,5.738,0,0,1,3.589-7.843,8.258,8.258,0,0,1,8.538-9.822v-2.433a1.45,1.45,0,0,1,.412-1.072,1.45,1.45,0,0,1,1.072-.412,1.316,1.316,0,0,1,1.031.412,1.542,1.542,0,0,1,.371,1.072v2.474a9.785,9.785,0,0,1,2.412.66,9.885,9.885,0,0,1,1.856,1.031,6.7,6.7,0,0,1,1.32,1.216,6.849,6.849,0,0,1,.8,1.216A2.018,2.018,0,0,1,18.1-4.627,1.4,1.4,0,0,1,17.692-3.6a1.5,1.5,0,0,1-1.113.412,1.5,1.5,0,0,1-.99-.309A3.423,3.423,0,0,1,14.888-4.338Z"
                        transform="translate(-1.28 13.74)" fill="#fff" />
                </svg>
                <div class="py-2 mt-2">
                    <div class="fs-13 fw-400 text-center">{{ translate('Total Earnings') }}</div>
                    <div class="fs-24 fw-700 text-center">
                        {{ single_price($total_earnings) }}</div>
                </div>
            </div>
        </div>
        <!-- Configure Payout -->
        <div class="col-sm-6 col-lg-3 mx-auto mb-4">
            <a href="{{ route('affiliate.seller.payment_settings') }}">
                <div
                    class="p-4 mb-3 c-pointer text-center bg-light has-transition border h-100 hov-bg-soft-light">
                    <span
                        class="size-60px rounded-circle mx-auto bg-dark d-flex align-items-center justify-content-center mb-3">
                        <i class="las la-cog la-3x text-white"></i>
                    </span>
                    <div class="fs-13 fw-600 text-dark">{{ translate('Configure Payout') }}</div>
                </div>
            </a>
        </div>
        <!-- Affiliate Balance -->
        <div class="col-sm-6 col-lg-3 mx-auto mb-4">
            <div class="bg-dark text-white overflow-hidden text-center p-4 h-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.402" height="32"
                    viewBox="0 0 17.402 32">
                    <path id="Path_32606" data-name="Path 32606"
                        d="M14.888-4.338a4.994,4.994,0,0,0-2.021-1.9,6.687,6.687,0,0,0-3.175-.7,5.029,5.029,0,0,0-3.258.969,3.108,3.108,0,0,0-1.2,2.536q0,2.515,3.34,3.175l3.052.577a13.933,13.933,0,0,1,2.8.825,7.913,7.913,0,0,1,2.227,1.381,5.876,5.876,0,0,1,1.485,2.082A7.211,7.211,0,0,1,18.682,7.5a6.445,6.445,0,0,1-.536,2.7,6.111,6.111,0,0,1-1.505,2.041A7.129,7.129,0,0,1,14.332,13.6a11.987,11.987,0,0,1-2.907.66v2.474a1.62,1.62,0,0,1-.371,1.093,1.334,1.334,0,0,1-1.072.433,1.334,1.334,0,0,1-1.072-.433,1.62,1.62,0,0,1-.371-1.093V14.219A9.33,9.33,0,0,1,5.61,13.5a9.09,9.09,0,0,1-2.082-1.258,6.581,6.581,0,0,1-1.34-1.464,6.227,6.227,0,0,1-.7-1.381,2.691,2.691,0,0,1-.206-.948A1.548,1.548,0,0,1,1.734,7.27a1.6,1.6,0,0,1,1.155-.433,1.3,1.3,0,0,1,.928.33,3.373,3.373,0,0,1,.639.866,13.046,13.046,0,0,0,.763,1.175A4.954,4.954,0,0,0,6.332,10.3a5.722,5.722,0,0,0,1.67.8,7.922,7.922,0,0,0,2.351.309,4.989,4.989,0,0,0,3.629-1.175,3.727,3.727,0,0,0,1.2-2.742,3.53,3.53,0,0,0-1.052-2.763,6.445,6.445,0,0,0-3.072-1.361L7.837,2.755A8.572,8.572,0,0,1,3.115.507a5.631,5.631,0,0,1-1.381-3.9A5.738,5.738,0,0,1,3.589-7.843,8.258,8.258,0,0,1,8.538-9.822v-2.433a1.45,1.45,0,0,1,.412-1.072,1.45,1.45,0,0,1,1.072-.412,1.316,1.316,0,0,1,1.031.412,1.542,1.542,0,0,1,.371,1.072v2.474a9.785,9.785,0,0,1,2.412.66,9.885,9.885,0,0,1,1.856,1.031,6.7,6.7,0,0,1,1.32,1.216,6.849,6.849,0,0,1,.8,1.216A2.018,2.018,0,0,1,18.1-4.627,1.4,1.4,0,0,1,17.692-3.6a1.5,1.5,0,0,1-1.113.412,1.5,1.5,0,0,1-.99-.309A3.423,3.423,0,0,1,14.888-4.338Z"
                        transform="translate(-1.28 13.74)" fill="#fff" />
                </svg>
                <div class="py-2 mt-2">
                    <div class="fs-13 fw-400 text-center">{{ translate('Available Balance') }}</div>
                    <div class="fs-24 fw-700 text-center">
                        {{ single_price(Auth::user()->shop->affiliate_balance) }}</div>
                </div>
            </div>
        </div>
        <!-- Affiliate Withdraw Request -->
        <div class="col-sm-6 col-lg-3 mx-auto mb-4">
            <div class="p-4 mb-3 c-pointer text-center bg-light has-transition border h-100 hov-bg-soft-light"
                data-toggle="modal" data-target="#affiliate_withdraw_modal">
                <span
                    class="size-60px rounded-circle mx-auto bg-dark d-flex align-items-center justify-content-center mb-3">
                    <i class="las la-plus la-3x text-white"></i>
                </span>
                <div class="fs-13 fw-600 text-dark">{{ translate('Affiliate Withdraw Request') }}</div>
            </div>
        </div>
    </div>

    <!-- Copy Url -->
    @if (addon_is_activated('affiliate_system'))
        <div class="row">
            @php
                if (Auth::user()->referral_code == null) {
                    Auth::user()->referral_code = substr(Auth::user()->id . Str::random(), 0, 10);
                    Auth::user()->save();
                }
                $referral_code = Auth::user()->referral_code;
                $referral_code_url = route('shops.create') . "?referral_code=$referral_code";
            @endphp
            <div class="col mb-2">
                <div class="card rounded-0 shadow-none border mb-4">
                    <div class="form-box-content p-4">
                        <div class="row gutters-16 mb-4">
                            <div class="col-lg-10 col-sm-9 form-group mb-3 mb-sm-0">
                                <textarea id="referral_code_url" class="form-control rounded-0" readonly type="text">{{ $referral_code_url }}</textarea>
                            </div>
                            <div class="col-lg-2 col-sm-3">
                                <button type=button id="ref-cpurl-btn"
                                    class="btn btn-primary btn-block rounded-0"
                                    data-attrcpy="{{ translate('Copied') }}"
                                    onclick="copyToClipboard('url')">{{ translate('Copy Url') }}</button>
                            </div>
                        </div>
                        <h4 class="fs-13 mb-1">{{ translate('Instructions:') }}</h4>
                        <p class="fs-11 mb-0">-{{ translate('Share this link to invite new sellers and earn commissions.') }}</p>
                        <p class="fs-11 mb-0">-{{ translate('Commission will be added with the first package purchase of the referal Seller.') }}</p>
                        <p class="fs-11 mb-0">-{{ translate('Commission rate or fixed commission can be changed any time by the admintration.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Affiliate Earning History -->
    <div class="card rounded-0 shadow-none border">
        <div class="card-header border-bottom-0">
            <h5 class="mb-0 fs-18 fw-700 text-dark mt-4">{{ translate('Affiliate Earning History') }}</h5>
        </div>
        <div class="card-body pt-0">
            <table class="table aiz-table mb-0">
                <thead class="text-gray fs-12">
                    <tr>
                        <th class="pl-0">#</th>
                        <th>{{ translate('Referral User') }}</th>
                        <th>{{ translate('Amount') }}</th>
                        <th data-breakpoints="md">{{ translate('Referral Type') }}</th>
                        <th data-breakpoints="md" class="text-right pr-0">{{ translate('Date') }}</th>
                    </tr>
                </thead>
                <tbody class="fs-14">
                    @foreach ($affiliate_logs as $key => $affiliate_log)
                        <tr>
                            <td class="pl-0" style="vertical-align: middle;">
                                {{ sprintf('%02d', $key + 1 + ($affiliate_logs->currentPage() - 1) * $affiliate_logs->perPage()) }}
                            </td>
                            <td class="fw-700" style="vertical-align: middle;">
                                @if ($affiliate_log->user_id !== null)
                                    {{ $affiliate_log->user->name }}
                                @else
                                    {{ translate('Guest') . ' (' . $affiliate_log->guest_id . ')' }}
                                @endif
                            </td>
                            <td class="fw-700" style="vertical-align: middle;">
                                {{ single_price($affiliate_log->amount) }}</td>
                            <td style="vertical-align: middle;">
                                {{ ucwords(str_replace('_', ' ', $affiliate_log->affiliate_type)) }}</td>
                            <td class="text-right pr-0" style="vertical-align: middle;">
                                {{ $affiliate_log->created_at->format('d-m-Y') }} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $affiliate_logs->links() }}
            </div>
        </div>
    </div>
@endsection

@section('modal')
    <!-- Affiliate Withdraw Modal -->
    @include('affiliate.seller.partials.withdraw_request_modal')
@endsection

@section('script')
    <script type="text/javascript">
        function copyToClipboard(btn) {
            var el_url = document.getElementById('referral_code_url');
            var c_u_b = document.getElementById('ref-cpurl-btn');

            if (btn == 'url') {
                if (el_url != null && c_u_b != null) {
                    el_url.select();
                    document.execCommand('copy');
                    c_u_b.innerHTML = c_u_b.dataset.attrcpy;
                    AIZ.plugins.notify('success', 'URL Copied to clipboard');
                }
            }
        }
    </script>
@endsection
