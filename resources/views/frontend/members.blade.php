@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
@endpush
@section('content')
<div id="colorlib-doctor" style=" margin-bottom: 20px;">
	<div class="service_area">
		@include('frontend.common-slider')
	</div>
	@include('frontend.news-ticker')
	<div class="container">
		<div class="row">
			<div class="col-sm-12 ">
				<div class="breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Member Countries</a></li>
					</ol>
				</div>
			</div>
		</div>
		<div class="row animate-box" style="margin: 10px 0 50px 0">
			<div class="col-md-12  text-center colorlib-heading">
				<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Member Countries</span></h2>
			</div>
		</div>
		<div class="row mb-5">
			@if( $members && count($members) > 0 )
			@foreach( $members as $k => $v )
			<a href="{{ url('/') }}/members/detail/{{ encrypt_decrypt('encrypt', $v['id']) }}" class="col-md-4" title="{{ $v['title'] }}">
				<div class="card mb-c-card mb-5" style="padding-left:0; padding-right:0;">
					<img src="{{ url('/') }}{{ $v['member_attachment'][0]['attachment'] }}" alt="{{ $v['title'] }}" class="card-img-top" />
					<div class="card-body">
						<h3 class="card-text text-center mt-2">{{ $v['title'] }}</h3>
					</div>
				</div>
			</a>
			@endforeach
			@else
			<p style="margin-top: 60px;" class="alert alert-info text-center">No records found for the search criteria</p>
			@endif
		</div>
		<div class="row mb-4 mt-4 text-center">
			@if(count($members) > 0) {{ $members->render("pagination::bootstrap-4") }} @endif
		</div>
	</div>
</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script>
	var reqSegm = '{{ Request::segment(1) }}';
	var dm = '{{ url("/") }}';
</script>
@endpush