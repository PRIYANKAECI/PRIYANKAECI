<!DOCTYPE HTML>
<html lang="{{ app()->getLocale() }}">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-9" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
		<meta name="csrf-token" content="{{ csrf_token() }}" />
		<meta name="poppins" content="all,follow">
		<input type="hidden" name="base_url" id="base_url" value="<?php echo url('/'); ?>" />
		<title>404 Page not found</title>
		<meta name="description" content="">
		<meta name="keywords" content="">
		<link href="{{ URL::asset('assets/css/frontend/bootstrap.min.css') }}" rel="stylesheet">
		<link href="{{ URL::asset('assets/css/frontend/font-awesome.min.css') }}" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
		<link rel="shortcut icon" href="{{ asset('/favicon.ico') }}">
		<style type="text/css"> .midBox { max-width: 570px;margin: auto;box-shadow: 0 0 9px 4px #e5e5e5;width: 100%; } </style>
	</head>
	<body class="d-flex flex-column h-100">
		<div class="midBox mt-5">
			<div class="card">
				<div class="card-header d-flex align-items-center"> 
					<h4 class="title-case">{{ ( ( isset($title) && $title ) ? $title : 'Page Not Found' ) }}</h4> 
				</div>
				<div class="card-body mb-0">
					<div class="row">
						<div class="col">
							<h3>{{ ( ( isset($sub_title) && $sub_title ) ? $sub_title : '404' ) }}</h3>
							<p>{{ ( ( isset($description) && $description ) ? $description : 'The page you are looking for doesn\'t exist or an other error occured.' ) }}<br><br><a href="{{url('/')}}" class="btn btn-primary">Please take me to the Homepage</a><br><br></p>
						</div> 
					</div>
				</div>
			</div>
		</div>
	</body>
</html>