<html>

<head>
    <title>Multicaixa Express - Payment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ static_asset('assets/css/custom-style.css') }}">
</head>
  <style>
    .btn{
      background-color: #d00906;
      border-color: #d00906;
      color: #ffffff;
      padding: 0.6rem 1rem;
      font-size: 0.8125rem;
      text-decoration: none;
      
    }
    body{
    background-color: #eee;
    padding: 30px;
    }
    iframe{
    border-width:0px;
    }
  
  </style>
  
    
<link rel="stylesheet" href="https://pagamentonline.emis.co.ao/gpoconfig/qr_code_mobile_v2.css">
<body>

<div class="container">
    <div class="row text-center">
        <div class="col-md-12" style="text-align: center;">
            {{--<h3 style="color:black;">{{ trans('Multicaixa Express Payment') }}</h3>--}}

            <iframe width="100%" height="900px"
                src="https://pagamentonline.emis.co.ao/online-payment-gateway/portal/frame?token={{$token}}"
                title="description"></iframe>
            <br>
            <a class="btn btn-default flat" href="{{route('api.gpo.cancel')}}">{{ trans('Cancel
                Purchase') }}</a>.

        </div>
    </div>
</div>

<script>
window.addEventListener('message', receiveMessage, false);

function receiveMessage(event) {
if (event.origin !== 'https://pagamentonline.emis.co.ao') { return; }

var base = "{!! route('api.gpo.success') !!}";

var url = base+'?{{$_SERVER['QUERY_STRING']}}&gpo_id='+event.data ;

  setTimeout(function() {
    window.location.replace(url);
  }, 2000);
    //window.location.replace(url);

     // console.log('Received from GPO: ', event.data);
      //console.log('URL: ', url);


}

</script>
</body>

</html>
