@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/frontend/_iwc_home_detail.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/frontend/_slick.css') }}" rel="stylesheet">
@endpush
@section('content')
	<section style="background-color: #fff;">
		<div class="service_area">
			@include('frontend.common-slider')
		</div>
		@include('frontend.news-ticker')
		<div class="container">
			<div class="mt-3">
				@include('frontend._latest_publications')
			</div>
			<div class="mt-3">
				@include('frontend._vision_of_aweb')
			</div>
			<div class="">
				@include('frontend._gallery_albums')
			</div>
			<div class="">
				@include('frontend._latest_articles')
			</div>
		</div>
	</section>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/_slick.min.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush