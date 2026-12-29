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
						<li class="breadcrumb-item"><a href="javascript://">{{encrypt_decrypt('decrypt', Request::segment(2))}}</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box mt-1 mb-5">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;text-transform:uppercase" class="subtitle fancy"><span>{{encrypt_decrypt('decrypt', Request::segment(2))}}</span></h2>
				</div>
			</div>
			<div class="row mb-2">
				<div class="col-sm-9 col-xs-9 col-md-9 col-lg-9">
				<?php // dd($allimages);echo"<pre>"; print_r($allimages); die(); ?>
				@if($allimages)
					<?php $np=0;?>
					@foreach($allimages as $images)
						
						<div class="col-sm-12 col-xs-3 col-md-12 col-lg-12">
							<div class="row rowbox">
							<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
								<div class='text-left'>
									<a href="{{ url('/gallery/single-gallery') }}/{{$images['encrypted_id']}}">
										<small class='text-muted'>{{ $images->title }}</small>
										
									</a>
								</div> <!-- text-center / end -->
							</div>
						<div class='col-sm-9 col-xs-6 col-md-9 col-lg-9' id="gallery">
							<div class="row">
							<?php /*<a class="thumbnail fancybox" title="{{ $images->title }}" tag="{{ $images->tag }}" rel="ligthbox{{$images->id}}" data-fancybox="images{{$images->id}}" href="{{$imgthmb}}">
								*/?>
								
								
 								<?php $allgal=$allimages[$np]['gallery_attachment']; //dd($allgal)?>
								
								 <?php $gc=0; ?>
								@foreach($allgal->take(6) as $galimages)
									<?php $imgnewtm = $galimages['attachment'];  ?>
									
									<div class='col-sm-4 col-xs-4 col-md-4 col-lg-4' id="gallery">
										<a class="thumbnail fancybox" href="{{ url('/gallery/single-gallery') }}/{{$images['encrypted_id']}}">
											<img class="img-responsive imagestyle" alt="" src="{{ url('/') }}{{$imgnewtm}}" />
										</a>				
									</div> 
									<?php $gc++; ?>
								@endforeach		
								
								</div>
						</div> <!-- col-6 / end -->
					</div></div>
						<?php $np++; ?>
						@endforeach
					
				@endif
				</div>
				<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">
			
					@include('frontend.gallery-sidebar')
				</div>
			</div>
			
		</div>
	</div>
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