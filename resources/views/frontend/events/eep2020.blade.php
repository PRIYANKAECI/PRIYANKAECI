@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/frontend/jquery.fancybox.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<style type="text/css">
.lefth3{
	display:none;
}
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
						<li class="breadcrumb-item"><a href="javascript://">Events</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box mt-1 mb-3">
				<div class="col-md-12  text-left colorlib-heading">
					<h3 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class=""><span>{{$imgDetails->title}}</span></h3>
				</div>
				
			</div>
			<div class="row mb-2">
				<div class="col-sm-9 col-xs-9 col-md-9 col-lg-9">
					<div class="row">						
						<div class='text-center'>{!! $imgDetails->description !!}</small></div>
					
				<?php   //dd($imgDetails); ?>
				<?php $np=0;?>
				@if ( isset($imgDetails) )				
				@foreach($imgDetails['event_attachment']  as $k => $v)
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
			<h4 class="righth4">Webinar Presentations</h4>
		<div class="mt-2 pb-2" style="background-color: #fff;">
				<?php $np=0;?>
				@if ( isset($webnarpresentation) )
				
				@foreach($webnarpresentation as $v)
				
				<?php $imgthmb = $v->display_image; //dd($imgthmb);  ?>			
				
			<div class='nborder' id="gallery">
				<div class="row">	
				<div class="col-sm-2 col-xs-2 col-md-2 col-lg-2">
				<a class="thumbnail1"  href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">
					
					<img class="img-responsive imgwebinar" alt="" src="{{ url('/uploads/resource_attachments/display_images/') }}/{{$imgthmb}}" />
					
				</a>
			</div><div class="col-sm-10 col-xs-10 col-md-10 col-lg-10">
				<p class="smalltitle"><a href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">{{$v->title}} </a></p>
				<small style="font-size: 10px;"> {{ date('M d, Y', strtotime($v->publication_date)) }} </small>
			</div></div>
				<!-- text-center / end -->
			</div>
				@endforeach
				<?php $np++; ?>
				@endif
				
			</div>
				
			
		</div>
			<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
				<h4 class="righth4 mb-2">Webinar Report</h4>
				@if ( isset($recimages) )
				
				@foreach($recimages->skip(2)->take(1) as $v)
				
				<?php $imgthmb = $v->display_image; //dd($imgthmb);  ?>			
				
			<div class='' id="gallery">
				<div class="row">	
				<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
				<a class="thumbnail fancybox"  rel="ligthbox{{$v->id}}" data-fancybox="images{{$v->id}}" href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">
					
					<img class="img-responsive " alt="" src="{{ url('/uploads/resource_attachments/display_images/') }}/{{$imgthmb}}" />
					
				</a>
			</div><div class="col-sm-9 col-xs-9 col-md-9 col-lg-9	">
				<p class="smailtitle"><a href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">{{Str::limit($v->title, 40)}}</a></p>
			</div></div>
				<!-- text-center / end -->
				
			</div>
			
				@endforeach
				@endif
				<h4 class="righth4 mb-2">Webinar Schedule</h4>
				@if ( isset($recimages) )
				
				@foreach($recimages->take(1) as $v)
				
				<?php $imgthmb = $v->display_image; //dd($imgthmb);  ?>			
				
			<div class='' id="gallery">
				<div class="row">	
				<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
				<a class="thumbnail fancybox"  rel="ligthbox{{$v->id}}" data-fancybox="images{{$v->id}}" href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">
					
					<img class="img-responsive " alt="" src="{{ url('/uploads/resource_attachments/display_images/') }}/{{$imgthmb}}" />
					
				</a>
			</div><div class="col-sm-9 col-xs-9 col-md-9 col-lg-9	">
				<p class="smailtitle"><a href="{{ url('detail/')}}/{{ encrypt_decrypt('encrypt', $v->id) }}">{{Str::limit($v->title, 40)}}</a></p>
			</div></div>
				<!-- text-center / end -->
				
			</div>
			
				@endforeach
				@endif
				<h4 class="righth4">Webinar Gallery</h4>
				@include('frontend.gallery-sidebar')
				
				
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
