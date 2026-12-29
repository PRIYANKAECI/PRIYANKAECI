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
						<li class="breadcrumb-item"><a href="javascript://">{{Request::segment(2)}}</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box titlebox">
				<div class="col-md-12  text-left colorlib-heading">
					<h3 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class=""><span>{{$galname->title}}</span></h3>
				</div>

			</div>
			<div class="row mb-2">
				<div class="col-sm-9 col-xs-9 col-md-9 col-lg-9">
					<div class="row">
				<div class='text-center'><small class='text-muted'>{!! $galname->description !!}</small></div>
				<?php   //dd($imgDetails); ?>
				<?php $np=0;?>
				@if ( isset($imgDetails) )

				@foreach($imgDetails  as $k => $v)
				<?php $imgthmb = $v['attachment'];  ?>

			<div class='col-sm-4 col-xs-4 col-md-4 col-lg-4' id="gallery">

				<a class="thumbnail fancybox"  rel="ligthbox{{$v->gallery_id}}" data-fancybox="images{{$v->gallery_id}}" href="{{ url('/') }}{{$imgthmb}}">

					<img class="img-responsive singleimagestyle" alt="" src="{{ url('/') }}{{$imgthmb}}" />

				</a>

				<!-- text-center / end -->
			</div>
				@endforeach
				<?php $np++; ?>
				@endif
				<div class="row mb-4 mt-4 text-center">
					@if(count($imgDetails) > 0) {{ $imgDetails->render("pagination::bootstrap-4") }} @endif
				</div>
			</div>
		</div>
			<div class="col-sm-3 col-xs-3 col-md-3 col-lg-3">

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
			helpers : { title : { type : 'inside' }, tag : { type : 'inside' } }, // helpers
        });
    });
</script>
@endpush
