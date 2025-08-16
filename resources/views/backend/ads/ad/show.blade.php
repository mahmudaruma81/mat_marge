@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ $ad->name }}</h1>
            </div>
            <div class="col-md-3 text-right">
                {{-- <p class="mb-0 text-secondary fs-11">{{ translate('Ad Type') }}: <span class="text-dark">{{ $ad->type }}</span></p> --}}
                <p class="mb-0 text-secondary fs-11">{{ translate('Bid Amount') }}: <span class="text-dark">{{ single_price($ad->bid_amount) }}</span></p>
            </div>
            <div class="col-md-3 text-right">
                <p class="mb-0 text-secondary fs-11">
                    {{ translate('Duration') }}:
                    <span class="text-dark">{{ date('d M, Y', strtotime($ad->starts_at)) }} - {{ date('d M, Y', strtotime($ad->ends_at)) }}</span>
                </p>
                <span class="badge badge-inline {{ $ad->status == 1 ? 'badge-info' : 'badge-danger' }}">
                    {{ $ad->status == 1 ? translate('Active') : translate('Inactive') }}
                </span>
                <span class="badge badge-inline {{ $ad->status == 1 ? 'badge-success' : 'badge-warning' }}">
                    {{ $ad->status == 1 ? translate('Approved') : translate('Pending') }}
                </span>
            </div>
        </div>
    </div>
    <div class="row gutters-5 mb-4">
        <div class="col-6 col-md-3 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Clicks') }}</span></p>
                <h4 class="fs-16 fw-600">{{ $ad->total_clicks }}</h4>
                {{-- <p class="text-dark fs-11 mb-1">33.38%</span></p> --}}
            </div>
        </div>
        <div class="col-6 col-md-3 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Impressions') }}</span></p>
                <h4 class="fs-16 fw-600">{{ $ad->total_impressions }}</h4>
                {{-- <p class="text-dark fs-11 mb-1">33.38%</span></p> --}}
            </div>
        </div>
        {{-- <div class="col-6 col-md-4 col-xl-2 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Targets') }}</span></p>
                <h4 class="fs-16 fw-600">7,033</h4>
                <p class="text-dark fs-11 mb-1">33.38%</span></p>
            </div>
        </div> --}}
        <div class="col-6 col-md-3 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Quantity Sold') }}</span></p>
                <h4 class="fs-16 fw-600">{{ array_sum($quantities) }}</h4>
                {{-- <p class="text-dark fs-11 mb-1">33.38%</span></p> --}}
            </div>
        </div>
        <div class="col-6 col-md-3 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Sales') }}</span></p>
                <h4 class="fs-16 fw-600">{{ single_price( array_sum($revenue)) }}</h4>
                {{-- <p class="text-dark fs-11 mb-1">33.38%</span></p> --}}
            </div>
        </div>
        {{-- <div class="col-6 col-md-4 col-xl-2 mb-2 mb-xl-0">
            <div class="rounded-2 bg-light p-3">
                <p class="text-secondary fs-12 mb-1">{{ translate('Total Cost') }}</span></p>
                <h4 class="fs-16 fw-600">{{ single_price($ad->total_spent ) }}</h4>
                <p class="text-dark fs-11 mb-1">33.38%</span></p>
            </div>
        </div> --}}
    </div>
    <div class="card shadow-none bg-light">
        <div class="card-body">
            <div class="card-title text-dark fs-16 fw-600">
                {{ translate('Performance') }}
            </div>
            <canvas id="performance_graph" class="w-100" height="350"></canvas>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        let last_12_months = "{{ str_replace(['"','[',']'], '', json_encode($last_12_months)) }}";
        let clicks = '{{ json_encode($clicks) }}';
        let impressions = '{{ json_encode($impressions) }}';
        AIZ.plugins.chart('#performance_graph', {
            type: 'line',
            data: {
                labels: last_12_months.split(','),
                datasets: [
                    {
                        label: "{{ translate('Impressions') }}",
                        data: JSON.parse(impressions),

                        backgroundColor: '#2E294E',
                        borderColor: '#2E294E',
                        borderWidth: 1
                    },
                    {
                        label: "{{ translate('Clicks') }}",
                        data: JSON.parse(clicks),

                        backgroundColor: '#e51d1d ',
                        borderColor: '#e51d1d ',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true
                }
                }
            }
        });
    </script>
@endsection
