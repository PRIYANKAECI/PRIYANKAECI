<!DOCTYPE html>
<html>

<head>
	<title>India A-Web Centre</title>
	<meta name="description" content="India A-Web Centre" />
	<meta name="keyword" content="India A-Web Centre" />
	<meta name="twitter:site" content="India A-Web Centre" />
	<meta property="og:type" content="article" />
	<meta property="og:url" content="https://indiaawebcentre.org" />
	<meta property="og:title" content="India A-Web Centre" />
	<meta property="og:description" content="India A-Web Centre" />
	<meta name="twitter:image" content="xxxxxxxxx" />
	<meta property="og:image" content="xxxxxx" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta property="fb:app_id" content="India A-Web Centre" />
	<link rel="canonical" href="https://indiaawebcentre.org" />
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- CSRF Token -->
	<meta name="_token" content="{{ csrf_token() }}">
	<link rel="shortcut icon" href="{{ asset('/favicon.ico') }}">
	@stack('plugin-styles')
	<link href="{{ URL::asset('assets/plugins/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/owl.carousel.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/magnific-popup.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/font-awesome.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/themify-icons.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/nice-select.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/flaticon.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/gijgo.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/animate.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/common/multiple-select.min-1.5.2.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/slick.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/slicknav.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/style.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/swiper.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/swiper_slider.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/responsive.css') }}" rel="stylesheet">
	@stack('custom-style')
	<script type="text/javascript" src="{{ URL::asset('assets/js/jquery-otf.js') }}"></script>
</head>

<body data-base-url="{{url('/')}}">
	<div class="container-scroller" id="">
		@include('layout.frontend._header')
		<div class="page-body-wrapper">
			<div class="main-panel wid-100">
				<div class="content">
					@yield('content')
				</div>
				@include('layout.frontend._footer')
			</div>
		</div>
	</div>
	<div class="modal" data-backdrop="static" data-keyboard="false" id="loginModal">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-body">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h3 class="text-center"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> <span>Sorry! You are not allowed to proceed.</span></h3>
					<p class="text-center">Please <a href="{{ url('login') }}" title="Login">login</a> to continue...</p>
				</div>
			</div>
		</div>
	</div>
	<!-- base js -->
	<!-- end common js -->
	<!--script src="{{ URL::asset('assets/js/app.js') }}"></script-->
	<script type="text/javascript" src="{{ URL::asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/jquery-ui-otf.js') }}"></script>
	<script type="text/JavaScript" src="{{ URL::asset('assets/js/frontend/bootstrap.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/modernizr-3.5.0.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/owl.carousel.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/popper.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/waypoints.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/isotope.pkgd.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/imagesloaded.pkgd.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/scrollIt.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.counterup.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/nice-select.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/wow.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.slicknav.min.js') }}"></script>
	<!--script src="{{ URL::asset('assets/js/frontend/plugins.js') }}"></script-->
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.magnific-popup.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.slicknav.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/gijgo.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/slick.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.ajaxchimp.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.form.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.validate.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/swiper-bundle.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/lodash.min.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/custom-jQuery.js') }}"></script>
	@stack('custom-scripts')
	@stack('plugin-scripts')
	<script>
		window.reqSegment = '{{ Request::segment(1) }}';
	</script>
</body>

</html>