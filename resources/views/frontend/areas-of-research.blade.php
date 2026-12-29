@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
@endpush
@section('content')
	<div id="colorlib-doctor" style="background-color: #ffffff;">
		<div class="service_area">
			@include('frontend.common-slider')
		</div>
		@include('frontend.news-ticker')
		<div class="container" id="research_areas">
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Areas of Research</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy mb-4"><span>Areas of Thematic Research</span></h2>
				</div>
			</div>
            <div class="row mb-5 mt-1" id="areas_of_research">
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-book" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Voter Education</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-money" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Expenditure Management</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-laptop" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Use of Technology</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-microphone" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Regulation Of Media</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-share-square-o" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Regulation of Social Media</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-user-plus" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Electoral Registration</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-venus" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Facilitation for Gender</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-wheelchair-alt" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">PwD and senior citizens</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Electoral Reforms</h5></div>
                    </div>
                </div>
                <div class="col-md-2 mb-4"></div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-id-card" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Early Voting System</h5></div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center">
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <div class="card-body text-center"><h5 class="card-title mb-0 mt-0">Service and Overseas Electors</h5></div>
                    </div>
                </div>
                <div class="col-md-2 mb-4"></div>
            </div>
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush