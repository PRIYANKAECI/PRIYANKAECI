@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/frontend/_history.css') }}" rel="stylesheet">
@endpush
@section('content')
	<div id="colorlib-doctor" style="background-color: #ffffff;">
		<div class="service_area">
			@include('frontend.common-slider')
		</div>
		@include('frontend.news-ticker')
		<div class="container" id="history-about2">
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a title="Go to About" href="{{ url('about/team-a-web') }}">About</a></li>
						<li class="breadcrumb-item"><a href="javascript://">History</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy mb-4"><span>History</span></h2>
				</div>
			</div>
			<div class="row mb-3 border-row">
                <div class="col-md-9 border-row1">
                    <div class="row">
                        <div class="col-md-2">
                            <img class="" src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" />
                        </div>
                        <div class="col-md-10">
                            @include('frontend.about._history')
                        </div>
                    </div>
                </div>
                <div class="col-md-3 pl-2 border-row2">
                    <div class="iaw_right_sidebar">
                        <div class="card text-center">
                            <h3 class="text-center mt-0 mb-0 p-3">WHO WE ARE</h3>
                            <div class="card-body text-center p-0">
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'team-a-web' ) ? 'team-a-web' : '' ) }}">
                                    <a href="{{ url('about/team-a-web') }}" title="Team A-Web" class="">
                                        <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;Team A-WEB
                                    </a>
                                </h5>
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'india-a-web' ) ? 'india-a-web' : '' ) }}">
                                    <a href="{{ url('about/india-a-web') }}" title="Team A-Web" class="">
                                        <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;India A-Web Centre
                                    </a>
                                </h5>
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'a-web-organisation' ) ? 'a-web-organisation' : '' ) }}">
                                    <a href="{{ url('about/a-web-organisation') }}" title="Team A-Web" class="">
                                        <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;A-WEB Organisation
                                    </a>
                                </h5>
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'history' ) ? 'history' : '' ) }}">
                                    <a href="{{ url('about/history') }}" title="History" class="">
                                        <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;History
                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
            <div class="row mb-5">
				<div class="col-md-12 pb-4" style="border: 1px solid #ddd;padding: 0;border-radius:5px;margin-right:12px;">
					@include('frontend._gallery_albums')
				</div>
			</div>
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush