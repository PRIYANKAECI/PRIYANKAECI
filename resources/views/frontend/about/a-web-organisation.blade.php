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
		<div class="container" id="about-a-web-org">
			<div class="row breadcrumb-main-row">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a title="Go to About" href="{{ url('about/team-a-web') }}">About</a></li>
						<li class="breadcrumb-item"><a href="javascript://">A-WEB Organisation</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy mb-4"><span>A-WEB Organisation</span></h2>
				</div>
			</div>
			<div class="row mb-3 main-row-div">
                <div class="col-md-9 div-9">
                    <div class="text-center">
                        <div class="ipsEmbeddedVideo" contenteditable="false">
                            <div>
                                <iframe id="ytplayer" type="text/html" width="100%" height="390" src="https://www.youtube.com/embed/6O2d97SBbPc?=&amp;width=640&amp;height=390"></iframe>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4 mb-2">
                        <img class="aweborg-img" src="{{ URL::asset('assets/images/about/a-web-org.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
                    </div>
                    <div class="text-left" style="font-size:14px;">
                        <p><span style="font-size:27px;font-weight:500;">T</span>here was a time when two key words, free and fair, were sufficient to describe a good election; however, as stated in the Charter of A-WEB, adjectives like inclusive, participatory, and transparent are now also required to explain what constitutes a well-run election. Such change reflects the enlarged role of an EMB in ensuring an accurate representation of citizens’ ideas through free and fair elections.</p>
                        <p>However, the problem is that the newly established democratic election management bodies have neither capability nor resources to achieve their goals all at the same time. These EMBs are asked to meet the principles of a democratic election, the principles which democratically advanced countries have achieved one by one over the past few centuries. Moreover, due to political and systemic insecurity in the countries in transition to democracy, the international community's economic development assistance is not able to bring a substantial outcome. Recognizing this vicious cycle, the Association of World Election Bodies was founded to systematically support the nascent democracies to achieve good governance and socio-economic improvements that are sustained under political stability.</p>
                        <p>Based on these thoughts, A-WEB supports each EMB’s capacity building efforts. For democracy must grow together, we must share our experience and ideas. The international community will foster a venue for a mutual growth through an active cooperation. For this purpose, A-WEB provides training for election officials and organizes various election observations. A-WEB also plans and implements country programs to improve electoral democracy and works in collaboration with other international organizations with a goal of spreading the democratic election system around the globe and taking actions responding to the political and electoral issues of our time.</p>
                        <p>A-WEB’s dauntless efforts run on the fuel of passion for the cooperative development of democracy. We are A-WEB, the Association of World Election Bodies.</p>
                    </div>
                </div>
                <div class="col-md-3 pl-2" id="iaw_right_sidebar_about" style="font-size:14px;margin-top:0px;">
                    <div class="iaw_right_sidebar">
                        <div class="card text-center">
                            <h3 class="text-center mt-0 mb-0 p-3">WHO WE ARE</h3>
                            <div class="card-body text-center p-0">
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'team-a-web' ) ? 'team-a-web' : '' ) }}">
                                    <a href="{{ url('about/team-a-web') }}" title="Team A-Web" class="">
                                        <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;Team A-WEB
                                    </a>
                                </h5>
                                <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'team-a-web' ) ? 'india-a-web' : '' ) }}">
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