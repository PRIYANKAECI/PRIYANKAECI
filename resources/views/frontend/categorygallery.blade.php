@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/frontend/jquery.fancybox.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<style type="text/css">
   
</style>
@endpush
@section('content')
	<div id="colorlib-doctor" style="background-color: #ffffff;">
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
			<div class="row animate-box mt-1 mb-5">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Gallery</span></h2>
				</div>
			</div>
			<div class="row mb-2">
				<div class="col-md-9">
					<div class="row">
				<?php // dd($allimages);echo"<pre>"; print_r($allimages); die(); ?>
				@if($allimages->count())
					<?php $np=0;?>
					<?php //dd($allimages); ?>
					@foreach($allimages  as $x =>$images)
					
					<?php $imgthmb = $images[$np]->gallery_attachment[$np]['attachment']  ?>
				
					
						<div class='col-md-4' id="gallery">
							<a class="thumbnail"   href="{{ url('/gallery') }}/{{ encrypt_decrypt('encrypt', $x)}}">
								<img class="img-responsive" alt="" src="{{ url('/') }}{{$imgthmb}}" style="height:220px;"/>
							</a>
								
							<div class='text-center'>
								<a href="{{ url('/gallery') }}/{{ encrypt_decrypt('encrypt', $x)}}">
									<small class='text-muted' style="text-transform:capitalize">{{ $x }}</small>
									
								</a>
							</div> <!-- text-center / end -->
							
						</div> <!-- col-6 / end -->						
					@endforeach
					
				@endif
					</div>
			<!-- This Below code use single gallery images end -->
			
			@include('frontend.newimagesgallery_albums')				
					
				</div>		
				<div class="col-md-3">
			
					@include('frontend.gallery-sidebar')
				</div>
		
		</div>
	</div></div>
@endsection
@push('custom-scripts')
	<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
	<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.fancybox.min.js') }}"></script>
	<script type="text/javascript">
		$(document).ready(function(){
			$('[data-fancybox]').fancybox({ 
				openEffect: "none", closeEffect: "none", helpers : { title : { type : 'inside' }, tag : { type : 'inside' } }, 
			});
		});
	</script>
@endpush