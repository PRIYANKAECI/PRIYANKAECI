	<header id="header-main-sec">
		<div class="container-fluid">
			<div class="row align-items-center">
				<div class="col-md-6 col-sm-6">
					<span class="mob-btn mob-menu-btn"><i class="fa fa-bars" aria-hidden="true"></i></span>
					<a href="{{ url('/') }}">
						<img src="{{ URL::asset('assets/images/indiaawebcentre-logo.png') }}" class="logo-image img-fluid mob pt-3 pb-3">
					</a>
				</div>

				<div class="col-md-6 col-sm-6">
					<ul class="social-links">
						<li>
							<a id="social_media_fb" href="https://www.facebook.com/eci/" target="_blank" rel="noopener noreferrer" title="Facebook">
								<i class="fa fa-facebook" aria-hidden="true"></i>
							</a>
						</li>
						<li>
							<a id="social_media_tw" href="https://twitter.com/ECISVEEP" target="_blank" rel="noopener noreferrer" title="Twitter">
								<i class="fa fa-twitter" aria-hidden="true"></i>
							</a>
						</li>
						<li>
							<a id="social_media_yt" href="https://www.youtube.com/eci/" target="_blank" rel="noopener noreferrer" title="Twitter">
								<i class="fa fa-youtube-play" aria-hidden="true"></i>
							</a>
						</li>
						<li>
							<a id="social_media_in" href="https://www.instagram.com/ecisveep/" target="_blank" rel="noopener noreferrer" title="Twitter">
								<i class="fa fa-instagram" aria-hidden="true"></i>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<div class="header-area no-print">
			<div id="sticky-header" class="main-header-area">
				<div class="container-fluid" id="header-area-div">
					<div class="">
						<div class="row text-center">
							<div class="col-xl-12 col-lg-12">
								<div class="main-menu">
									<nav>
										<ul id="navigation">
											<li><a class="{{ ( ( Request::segment(1) == '' ) ? 'active' : '' ) }}" href="{{ url('/') }}">Home&nbsp;&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></a>
												<ul class="submenu submenu1">
													<li><a href="{{ url('areas-of-research') }}">Areas of Research</a></li>
													<hr class="header-hr" />
													<li><a href="https://eci.gov.in/">ECI Website</a></li>
													<hr class="header-hr" />
													<li><a href="https://www.aweb.org/eng/main.do">A-WEB</a></li>
												</ul>
											</li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'about' ) ? 'active' : '' ) }}" href="{{ url('about/team-a-web') }}">About</a></li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'events' ) ? 'active' : '' ) }}" href="{{ url('events') }}">Events&nbsp;&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></a>
												<ul class="submenu submenu2">
													<li><a href="{{ url('events/ievp2022') }}">IEVP 2022</a></li>
													<hr class="header-hr" />
													<li><a href="{{ url('events/eep2021') }}">International Webinar 2021</a></li>
													<hr class="header-hr" />
													<li><a href="{{ url('events/ievp2021') }}">IEVP 2021</a></li>
													<hr class="header-hr" />
													<li><a href="{{ url('events/ievp2020') }}">IEVP 2020</a></li>
													<hr class="header-hr" />
													<li><a href="{{ url('events/eep2020') }}">International Webinar 2020</a></li>
												</ul>
											</li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'resources' ) ? 'active' : '' ) }}" href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '9') }}">Election Calendar&nbsp;&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></a>
												<ul class="submenu submenu3">
													<li><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '9') }}/{{ encrypt_decrypt('encrypt', '') }}/{{ encrypt_decrypt('encrypt', '1') }}">India Election Calendar</a></li>
													<hr class="header-hr" />
													<li><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '9') }}/{{ encrypt_decrypt('encrypt', '') }}/{{ encrypt_decrypt('encrypt', '2') }}">World Election Calendar</a></li>
												</ul>
											</li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'gallery' ) ? 'active' : '' ) }}" href="{{ url('gallery') }}">Gallery</a></li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'files' ) ? 'active' : '' ) }}" href="{{ url('files') }}">Downloads</a></li><span class="devider">&nbsp;</span>
											<li><a class="{{ ( ( Request::segment(1) == 'contact' ) ? 'active' : '' ) }}" href="{{ url('contact') }}">Contact Us</a></li>
										</ul>
									</nav>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- slider_area_start -->
	<div class="single_slider d-flex align-items-center {{ ( ( Request::segment(1) == 'home' || Request::segment(1) == '' ) ? 'slider_bg_2_home' : 'slider_bg_2' ) }} overlay2 print"></div>