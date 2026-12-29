@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/frontend/jquery.fancybox.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<style type="text/css">

    </style>
@endpush
@section('content')

<div id="colorlib-doctor" style="background-color: #ffffff;">
	<div class="service_area">
		@include('frontend.common-slider')
	</div>
	@include('frontend.news-ticker')
		<div class="container">
			<div class="row pt-2">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Gallery</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box mt-1 mb-3">
				<div class="col-md-12  text-left colorlib-heading">
					<h3 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class=""><span>{{$eventname->title}}</span></h3>
				</div>
				
			</div>
			<div class="row mt-2 mb-5">
				<div class="col-sm-9 col-xs-9 col-md-9 col-lg-9">
					<div class="row">						
						<div class='text-center'>{!! $eventname->description !!}</small></div>
					
				<?php   //dd($imgDetails); ?>
				<?php $np=0;?>
				@if ( isset($imgDetails) )				
				@foreach($imgDetails  as $k => $v)
				<?php $imgthmb = $v['attachment'];  ?>			
				
			<div class='col-sm-12 col-xs-12 col-md-12 col-lg-12 gallery1' id="gallery">
				
				<a class="fancybox"  rel="ligthbox{{$v->event_id}}" data-fancybox="images{{$v->event_id}}" href="{{ url('/') }}{{$imgthmb}}">

					<img class="img-responsive " alt="" src="{{ url('/') }}{{$imgthmb}}" />
					
				</a>
				
				<!-- text-center / end -->
			</div>
				@endforeach
				<?php $np++; ?>
				@endif
				
			</div>
		</div>
			<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
				<h3 class="righth3">Register here</h3>
				<img class="eventimgstyle" src="{{ URL::asset('assets/images/event/ievp22.png') }}" title="Alexander-Vega-Rocha" alt="Alexander-Vega-Rocha" />
				<h3 class="righth3 mt-2">Programme Schedule</h3>
				<a class="fancybox"  rel="ligthbox{{$v->event_id}}" data-fancybox="images{{$v->event_id}}" href="{{ URL::asset('assets/images/event/IEVP_2022_AGENDA_DELEGATES.thumb.jpg') }}">

				<img class="eventimgstyle" src="{{ URL::asset('assets/images/event/IEVP_2022_AGENDA_DELEGATES.thumb.jpg') }}" title="Alexander-Vega-Rocha" alt="Alexander-Vega-Rocha" />
				</a>
			</div>
		</div>
	</section>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.fancybox.min.js') }}"></script>
<script type="text/javascript">

    $(document).ready(function(){

        $('[data-fancybox]').fancybox({
			  openEffect: "none",

            closeEffect: "none",
			helpers : { 
    title : { type : 'inside' },
	tag : { type : 'inside' }
   }, // helpers
  

        });
		
    });
	

</script>
@endpush