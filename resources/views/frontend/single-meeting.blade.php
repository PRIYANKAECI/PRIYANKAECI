@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<style>
	.pdflink a{
	#background: #007bff;
    color: #007bff;
    padding: 5px;
	margin:10px;
	margin-left:auto;
	margin-right:auto;
}

.pdflink a:hover {
  color: #fff;
}
.card-body{background:#f0efef;}
.card-body:hover{background:#045;}
.mb-r-card {
    border: 1px solid rgba(0, 0, 0, .125) !important;
    border-radius: .25rem !important;
    margin-right: 27px !important;
    width: 16rem !important;
	padding-left:0; padding-right:0;
}
</style>
@endpush
@section('content')

<div id="colorlib-doctor" style="background-color: #ffffff;">
	@include('frontend.news-ticker')
		<div class="container">
			<div class="row" style="padding-top: 15px">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Previous Meetings</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box" style="margin: 10px 0 30px 0">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Meetings</span></h2>
				</div>
				
			</div>
			<div class="row" style="margin-bottom: 20px">
				<?php // print_r($mDetails); die();?>
				@if ( isset($mDetails) )
				@php if(!$mDetails['front_image_url']){
					$path = url('/').'/uploads/meeting-images/no-image.png';}		 
				 else{
					$path = url('/').'/uploads/meeting-images/'.$mDetails['front_image_url']; 
				 }				 
				 @endphp				
				<div class="col-md-12">
					<h2><img src="{{ URL::asset('assets/images/fembosa-logo-small.png') }}" class="tmb">
					{{ $mDetails['title'] }}</h2>
					<div class="row">
						<div class="col-md-9 justify-content-center pdflink">
							<p>{!! $mDetails['content'] !!}</p>
							
						</div>
						<div class="col-md-3 justify-content-center">
							<div class="t-image">
                          <img src="{{ $path }}">
							</div>
						</div>
					
					</div>
				</div>
				
				@endif
			</div>
		</div>
	</section>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush