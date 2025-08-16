
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, user-scalable=no"/>
    <link rel="stylesheet" href="{{ static_asset('assets/css/vendors.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/aiz-core.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/custom-style.css') }}">
</head>

<body>
    <section class="gry-bg py-6">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 mx-auto">
                      
                                        <!--h2 class="fs-20 fs-md-24 fw-700 text-primary">{{ translate('ProxyPay')}}</h2 -->
                        <div class="card shadow-none rounded-0 border">
                            <div class="row">
                                <!-- Left Side -->
                                <div class="col-lg-12 p-4 p-lg-5">
                                  
                                    <!-- Titles -->
                                    <div class="card shadow-none rounded-0 border p-4 text-center">
                                        <h2 class="fs-20 fs-md-24"><span>{{ translate('Entity')}}:</span> <strong id="ntt">01077</strong>  <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('ntt')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
                                        <h2 class="fs-20 fs-md-24"><span>{{ translate('Reference')}}:</span> <strong id="reff">{{$reff_id}}</strong>   <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('reff')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
                                        <h2 class="fs-20 fs-md-24"><span>{{ translate('Amount')}}:</span> <strong id="amo">{{format_amount($amounts)}}</strong><strong> {{currency_symbol()}}</strong>   <i class="la la-copy fw-700" role="button" onclick="CopyToClipboard('amo')" data-toggle="tooltip" data-placement="top" title="Click To Copy"></i></h2>
                                    </div>
                                    
                                      <p class="fw-700">{{ translate("You can copy the entity, the reference and the value and paste it into your bank's App or insert it in a box (Multicaixa.)")}}</p>
                                     <p class="fw-700">{{ translate(' Thank you for your attention.')}}</p>
                                     
                                </div>

                                <div class="col-lg-12 p-4 p-lg-5 text-center">
                                  <a href="{{route('api.proxypay.cancel')}}" class="btn btn-danger">
                                    {{ translate('Cancel') }}
                                </a>
                                  <a href="{{route('api.proxypay.success', ['reference_id' => $reff_id])}}" class="btn btn-success">
                                    {{ translate('Done') }}
                                </a>
                            	</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
  
    <script type="text/javascript">
        function CopyToClipboard (containerid) {
  // Create a new textarea element and give it id='temp_element'
  const textarea = document.createElement('textarea')
  textarea.id = 'temp_element'
  // Optional step to make less noise on the page, if any!
  textarea.style.height = 0
  // Now append it to your page somewhere, I chose <body>
  document.body.appendChild(textarea)
  // Give our textarea a value of whatever inside the div of id=containerid
  textarea.value = document.getElementById(containerid).innerText
  // Now copy whatever inside the textarea to clipboard
  const selector = document.querySelector('#temp_element')
  selector.select()
  document.execCommand('copy')
  // Remove the textarea
  document.body.removeChild(textarea)
          AIZ.plugins.notify('success', "Copied!");

}
      
    </script>
</body>

</html>
