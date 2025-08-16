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
    
    
<link rel="stylesheet" href="https://pagamentonline.emis.co.ao/gpoconfig/qr_code_mobile_v2.css">

    <section class="gry-bg py-6">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 mx-auto">

                        <!--h2 class="fs-20 fs-md-24 fw-700 text-primary">{{ translate('ProxyPay') }}</h2 -->
                        <div class="card shadow-none rounded-0 border">
                            <div class="row">
                                {{-- @dd(decrypt($token)) --}}
                                <div class="col-lg-12 p-4 p-lg-5 text-center">
                                    <h2 class="fs-20 fs-md-24"><span>{{ translate('Amount') }}:</span> </h2>
                                    <h1><strong
                                            id="amo">{{ request()->session()->get('gpo_amount') }}</strong><strong>
                                            {{ currency_symbol() }}</strong></h1>

                                    <button type="button" class="btn btn-success" onclick="showModal()">
                                        {{ translate('Pay Now') }}
                                    </button>
                                    <a class="btn btn-danger"
                                        href="{{ route('gpo.cancel') }}">{{ translate('Cancel Purchase') }}</a>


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
            <div class="modal-content" style="background: none; border: none; height: 100vh;">
                <div class="modal-body p-0" style="height: 90vh;overflow-y: hidden;">
                    <span class="swipe-eloader-overlay new-eloader" id="epayLoader">
                        <span class="swipe-eloader"></span>
                    </span>
                    <!-- Iframe goes here -->
                    <iframe id="iframeContent" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
                <div class="modal-footer justify-content-end p-2"
                    style="position: absolute; top: 10px; right: 10px; background: none; border: none;z-index: 10;">
                    <a class="btn btn-danger" href="{{ route('gpo.cancel') }}">Close</a>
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
            const iframe = document.getElementById('iframeContent');
            iframe.src = 'https://pagamentonline.emis.co.ao/online-payment-gateway/portal/frame?token={{ decrypt($token) }}'; // Replace with the desired URL
            document.getElementById('epayLoader').style.display = 'block';
            iframe.style.display = 'none';
            // Show the modal
            $('#myModal').modal({
                backdrop: 'static', // Disable closing by clicking outside
                keyboard: false // Disable closing with the "Escape" key
            });
            iframe.onload = function() {
              iframe.style.display = 'block';
                setTimeout(() => {
                    
                    document.getElementById('epayLoader').style.display = 'none';
                }, 1000);
            };

        }


window.addEventListener('message', receiveMessage, false);

function receiveMessage(event) {

if (event.origin !== 'https://pagamentonline.emis.co.ao') { return; }

var base = "{!! route('gpo.payment.success') !!}";

var url = base+'?gpo_id='+event.data ;
      console.log('Received from GPO: ', event.data);
      //console.log('URL: ', url);
  setTimeout(function() {
    window.location.replace(url);
  }, 2000);
    //window.location.replace(url);




}
    </script>
@endsection
