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
		<div class="container" id="aweb-about2">
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a title="Go to About" href="javascript://">About Us</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy mb-4"><span>About Us</span></h2>
				</div>
			</div>
			<div class="row mb-3 row3">
                <div class="col-md-9 colmd101 pt-0 pb-0">
					<div class="row row3-subrow">
						<div class="col-md-3">
							<img src="{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
						</div>
						<div class="col-md-9">
							<h3 class="mt-3 mb-1">Team A-WEB</h3>
							<div class="text-left" style="font-size:14px;">
								<p class="mb-2" style="font-size:14px;">
									Chairperson of the Association of World Election Bodies<br/>
									Mr Mosotho Moepya<br/>
									Nationality: South Africa<br/>
									Organization: Electoral Commission of (South Africa)<br/>
									Position: Chairperson Vice-Chairperson of the Association of World Election Bodies<br/>
									Dr Alexander Vega Rocha
								</p>
								<p class="row3-p mb-3">
									<a href="{{ url('about/team-a-web') }}" title="About Team A-Web" class="btn btn-default">Read More  <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
								</p>
							</div>
						</div>
					</div>
                </div>
                <div class="col-md-3 pl-2 row3-sidebar" style="font-size:14px;margin-top:0px;">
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
			<div class="row mt-3 mb-3 row4">
				<div class="col-md-1"></div>
				<div class="col-md-5 pt-2 pb-4 row4-left-div">
					<div class="row">
						<div class="col-md-3">
							<img src="{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
						</div>
						<div class="col-md-9"><h3 class="">India A-WEB</h3></div>
						<div class="text-left col-md-12">
							<p style="font-size:15px;">
								The 4th General Assembly of the A-WEB was held on 03 Sept., 2019 wherein Sh Sunil Arora Hon’ble Chief Election Commissioner of India took over as the Chairperson of A-WEB. 
								This decision of the General Assembly of A-WEB demonstrates leadership of the Election Commission of India among Election...
							</p>
							<p class="pb-0 mb-0">
								<a href="{{ url('about/india-a-web') }}" title="About India A-Web" class="btn btn-default">Read More  <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
							</p>
						</div>
					</div>
				</div>
				<div class="col-md-5 pt-2 pb-2 row4-right-div">
					<div class="row">
						<div class="col-md-3">
							<img src="{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
						</div>
						<div class="col-md-9"><h3 class="">History</h3></div>
						<div class="text-left col-md-12">
							<p style="font-size:15px;">The 7th Executive Board Meeting Mar. Fijian Elections Office Information Security Training Election Management Capacity Building Program(1st) Apr. Election Management Capacity Building Program Signing of an MoU between A-WEB and ANFREL May. Information Security Intensive Training for Fijian Elections Office...
							</p>
							<p class="pb-0 mb-0">
								<a href="{{ url('about/history') }}" title="History" class="btn btn-default">Read More  <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row mb-3 row5">
				<div class="col-md-12 pt-2 pb-4">
					<div class="row">
						<div class="col-md-1">
							<img src="{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
						</div>
						<div class="col-md-11"><h3 class="">A-WEB Organisation</h3></div>
						<div class="text-left video-div">
							<div> 
								<iframe id="ytplayer" type="text/html" width="100%" height="390" src="https://www.youtube.com/embed/6O2d97SBbPc?=&amp;width=640&amp;height=390"></iframe>
							</div>
							<div class="row mt-2">
								<div class="col-md-2">
									<img src="{{ URL::asset('assets/images/about/a-web-org.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
								</div>
								<div class="col-md-10">
									There was a time when two key words, free and fair, were sufficient to describe a good election; however, as stated in the Charter of A-WEB, adjectives like inclusive, participatory, and transparent are now also required to explain what constitutes a well-run election. Such change reflects the enlarged role of an EMB in ensuring an accurate representation of citizens’ ideas through free and fair elections....
									<p class="pb-0 mb-0 mt-2">
										<a href="{{ url('about/india-a-web') }}" title="About India A-Web" class="btn btn-default">Read More  <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row mb-5 main-gallery">
				<div class="col-md-12 pb-0">
					@include('frontend._gallery_albums')
				</div>
			</div>
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush