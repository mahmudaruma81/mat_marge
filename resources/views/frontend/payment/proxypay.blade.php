@extends('frontend.layouts.app')

@section('content')
    <style>
        .swipe-eloader-overlay {
            position: relative;
            z-index: 9;
            background: #ffffff;
            width: 100%;
            height: 100%;
        }


        .swipe-eloader {
            position: absolute;
            top: 50%;
            left: 45%;
            width: 50px;
            aspect-ratio: 1;
            border-radius: 50%;
            background:
                radial-gradient(farthest-side, #ff2516 94%, #0000) top/8px 8px no-repeat,
                conic-gradient(#0000 30%, #ff1616);
            -webkit-mask: radial-gradient(farthest-side, #0000 calc(100% - 8px), #000 0);
            animation: l13 1s infinite linear;
        }

        @keyframes l13 {
            100% {
                transform: rotate(1turn)
            }
        }
    </style>
    <section class="gry-bg py-6">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 mx-auto">

                        <!--h2 class="fs-20 fs-md-24 fw-700 text-primary">{{ translate('ProxyPay') }}</h2 -->
                        <div class="card shadow-none rounded-0 border">
                            <div class="row">
                                <!-- Left Side -->

                                <div class="col-lg-12 p-4 p-lg-5 text-center">
                                    <h2 class="fs-20 fs-md-24"><span>{{ translate('Amount') }}:</span> </h2>
                                    <h1><strong
                                            id="amo">{{format_amount($amounts)}}</strong><strong>
                                            {{ currency_symbol() }}</strong></h1>

                                    <button type="button" class="btn btn-success" onclick="showModal()">
                                        {{ translate('Pay Now') }}
                                    </button>
                                    <a class="btn btn-danger"
                                        href="{{ route('gpo.cancel') }}">{{ translate('Cancel Purchase') }}</a>.


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </section>


    <!-- The Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border: none;">
               <div class="modal-body p-0 d-flex align-items-center justify-content-center" style="overflow-y: hidden;">
    <span class="swipe-eloader-overlay new-eloader" id="epayLoader">
        <span class="swipe-eloader"></span>
    </span>

    <div class="col-lg-12 p-4 p-lg-5 text-center" id="epayContent">
        <!-- Titles -->
      <h3 class="mb-3 mt-5">{{translate('Multicaixa Payment')}}</h3>
        <div class="card shadow-none rounded-0 border p-4 text-center">
            <h2 class="fs-20 fs-md-24"><span>{{ translate('Entity')}}:</span> <strong id="ntt">01077</strong>  <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('ntt')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
            <h2 class="fs-20 fs-md-24"><span>{{ translate('Reference')}}:</span> <strong id="reff">{{$reff_id}}</strong>   <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('reff')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
            <h2 class="fs-20 fs-md-24"><span>{{ translate('Amount')}}:</span> <strong id="amo">{{format_amount($amounts)}}</strong><strong> {{currency_symbol()}}</strong>   <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('amo')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
        </div>

        <p class="fw-700">
            {{ translate("You can copy the entity, the reference and the value and paste it into your bank's App or insert it in a box (Multicaixa.)") }}
        </p>
        <p class="fw-700">{{ translate(' Thank you for your attention.') }}</p>
    </div>
</div>
              
                    <a style="position: absolute; top: 10px; right: 10px;z-index: 10;" class="btn btn-danger"  href="{{ route('gpo.cancel') }}">Close</a>
                <div class="modal-footer justify-content-center p-2">
                  
                  <a href="{{route('proxy.complete',['reference_id' => $reff_id])}}" class="btn btn-success">
                                        {{ translate('Payment Completed') }}
                                    </a>
                                  
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
    window.addEventListener('DOMContentLoaded', function () {
      	showModal();
    });
        function showModal() {
            // Set the source of the iframe
            const epaycontent = document.getElementById('epayContent');
            document.getElementById('epayLoader').style.display = 'block';
            epaycontent.style.display = 'none';
            // Show the modal
            $('#myModal').modal({
                backdrop: 'static', // Disable closing by clicking outside
                keyboard: false // Disable closing with the "Escape" key
            });

            setTimeout(() => {
                epaycontent.style.display = 'block';
                document.getElementById('epayLoader').style.display = 'none';
            }, 1000);


        }
function CopyToClipboard(containerid) {
            // Get the text content from the specified container
            const text = document.getElementById(containerid).innerText;

            // Use the Clipboard API to copy the text to the clipboard
            navigator.clipboard.writeText(text)
                .then(() => {
                    // Success message or action can be added here
              		AIZ.plugins.notify('success', "Copied!");
                    console.log('Text copied to clipboard');
                })
                .catch((err) => {
                    // Handle any errors that occur during the copying process
                    console.error('Failed to copy text: ', err);
                });
        }

    </script>
@endsection
