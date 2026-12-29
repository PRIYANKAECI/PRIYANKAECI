@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<style>
	.t-image img{max-width: 200px;}
	.pagination li{background:#777; color: #ffff;}
</style>
@endpush
@section('content')
<div id="colorlib-doctor" style="background-color: #ffffff;margin-bottom: 20px;">
	<div class="service_area">
		@include('frontend.common-slider')
	</div>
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
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Previous Meetings</span></h2>
				</div>
				
			</div>
			<div class="row pt-5">

				@if ( isset($meetinglist) && count($meetinglist) > 0 )
				@foreach( $meetinglist as $k => $v )
				@php if(!$v['front_image_url']){
					$path = url('/').'/uploads/meeting-images/no-image.png';}		 
				 else{
					$path = url('/').'/uploads/meeting-images/'.$v['front_image_url']; 
				 }				 
				 @endphp
				<div class="col-md-12">
					<h3><a href="{{ url('/previous-meetings/single-meeting') }}/{{$v['encrypted_id']}}" ><img src="{{ URL::asset('assets/images/fembosa-logo-small.png') }}" class="tmb">
					{{ $v['title'] }}</a></h3>
					<div class="row">
						
						<div class="col-md-3 justify-content-center">
							<div class="t-image">
                          <img src="{{ $path }}">
							</div>
						</div>
						<div class="col-md-9">
							<p>{!! $v['excerpt'] !!}</p>
							<p><a href="{{ url('/previous-meetings/single-meeting') }}/{{$v['encrypted_id']}}" style="background-color: #ffff;color: #428dc9;border: 1px solid #428dc9;" class="btn btn-default" title="Read More...">Read more</a></p>
						</div>
					
					</div>
				</div>
				@endforeach
				
				@endif
				
			</div>
			
	<div style="margin-bottom:10px">
		<div class="col-md-12" style="text-align:right;">
			{{ $meetinglist->onEachSide(2)->links('pagination::bootstrap-4') }}
			</div>
	</div>
		</div>
		
	</div>
	
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush