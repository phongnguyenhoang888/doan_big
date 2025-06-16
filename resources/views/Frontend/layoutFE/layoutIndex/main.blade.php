<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token"content="{{csrf_token()}}" />
    <title>Home | E-Shopper</title>
    
    <link href="{{asset('FrontEnd/css/bootstrap.min.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/font-awesome.min.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/prettyPhoto.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/price-range.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/animate.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/main.css')}}" rel="stylesheet" />
    <link href="{{asset('FrontEnd/css/responsive.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset ('FrontEnd/css/rate.css')}}" />



    
    <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" href="{{asset('FrontEnd/images/ico/favicon.ico')}}" />
    <link
      rel="apple-touch-icon-precomposed"
      sizes="144x144"
      href="{{asset('FrontEnd/images/ico/apple-touch-icon-144-precomposed.png"')}}"
    />
    <link
      rel="apple-touch-icon-precomposed"
      sizes="114x114"
      href="{{asset('FrontEnd/images/ico/apple-touch-icon-114-precomposed.png"')}}"
    />
    <link
      rel="apple-touch-icon-precomposed"
      sizes="72x72"
      href="{{asset('FrontEnd/images/ico/apple-touch-icon-72-precomposed.png')}}"
    />
    <link
      rel="apple-touch-icon-precomposed"
      href="{{asset('FrontEnd/images/ico/apple-touch-icon-57-precomposed.png')}}"
    /></head
  ><!--/head-->
<body>


    @include('Frontend.layoutFE.header')
    @include('Frontend.layoutFE.slide')

    @yield('contentFE')
   
    @include('Frontend.layoutFE.foorter')
    <script src="{{asset('FrontEnd/js/jquery.js')}}"></script>
    <script src="{{asset('FrontEnd/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('FrontEnd/js/jquery.scrollUp.min.js')}}"></script>
    <script src="{{asset('FrontEnd/js/price-range.js')}}"></script>
    <script src="{{asset('FrontEnd/js/jquery.prettyPhoto.js')}}"></script>
    <script src="{{asset('FrontEnd/js/main.js')}}"></script>
    <script type="text/javascript">
    	$(document).ready(function(){
		    $("a[rel^='prettyPhoto']").prettyPhoto();
		});
    </script>
    @yield('js')
    @yield('js_addproduct')
    @yield('js_product_detail')
    @yield('js_addtocart')
    @yield('js_showCart')
    @yield('js_price_rance')
    @yield('js_showcheck_out')
</body>
</html>


