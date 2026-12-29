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
		<div class="container">
			<div class="row pt-2">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Events</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box mt-1 mb-5">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Events</span></h2>
				</div>
			</div>
			
			@if( $events && count($events) > 0 )
			<?php $np=0; 	//dd($events);?>
				@foreach( $events as $k => $v )
				
				<?php $imgthmb = $v->event_attachment[$np]['attachment']; //dd($imgthmb); ?>
				
				@if($loop->iteration % 2 != 0)
				<div class="detail-box">
					<div class="row detail">          				
            				
								<div class="col-7 col-sm-7 col-md-7 col-lg-7">
									
									<?php if($v['url']!=''){ ?>
										<h4><a href="{{ url('/events') }}/{{$v['url']}}"  title="{{ $v['title'] }}">{{ $v['title'] }}</a></h4>
					
								<?php	}else{ ?>
									<h4><a href="{{ url('/events/single-event') }}/{{$v['encrypted_id']}}"  title="{{ $v['title'] }}">{{ $v['title'] }}</a></h4>		
									<?php } ?>
             					<ul>
									@if ( $v['venue'] )
										<li><strong><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;</strong> {{ $v['venue'] }}</li>
									@endif
									
									<li><strong><i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;</strong> 			
            							@php 
											$start_date = $v['start_date'];
											$end_date = $v['end_date'];	
											$st_dt = date('Y-m-d', strtotime($start_date));
											$ed_dt = date('Y-m-d', strtotime($end_date));
										@endphp
										@if ( $st_dt != $ed_dt )
											<span>{{ date('F d, Y', strtotime($v['start_date'])) }} &mdash; {{ date('F d, Y', strtotime($v['end_date'])) }}</span>
										@else
											<span>{{ date('F d, Y', strtotime($v['start_date'])) }}</span>
										@endif
									</li>
              					</ul>
							</div>
							<div class="col-5 col-sm-5 col-md-5 col-lg-5">
              					<img class="img-responsive eventimg" alt="" src="{{ url('/') }}{{$imgthmb}}" />
							</div>
            				</div>
          				
					<?php //$np++;?>
				</div>
			@else
			<div class="detail-box">
				<div class="row detail2">        
					<div class="col-5 col-sm-5 col-md-5 col-lg-5">
						<img class="img-responsive eventimg" alt="" src="{{ url('/') }}{{$imgthmb}}" />
				  </div> 				
						
							<div class="col-7 col-sm-7 col-md-7 col-lg-7">
								
								<?php if($v['url']!=''){ ?>
									<h4><a href="{{ url('/events') }}/{{$v['url']}}"  title="{{ $v['title'] }}">{{ $v['title'] }}</a></h4>
				
							<?php	}else{ ?>
								<h4><a href="{{ url('/events/single-event') }}/{{$v['encrypted_id']}}"  title="{{ $v['title'] }}">{{ $v['title'] }}</a></h4>		
								<?php } ?>
							 <ul>
								@if ( $v['venue'] )
									<li><strong><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;</strong> {{ $v['venue'] }}</li>
								@endif
								
								<li><strong><i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;</strong> 			
									@php 
										$start_date = $v['start_date'];
										$end_date = $v['end_date'];	
										$st_dt = date('Y-m-d', strtotime($start_date));
										$ed_dt = date('Y-m-d', strtotime($end_date));
									@endphp
									@if ( $st_dt != $ed_dt )
										<span>{{ date('F d, Y', strtotime($v['start_date'])) }} &mdash; {{ date('F d, Y', strtotime($v['end_date'])) }}</span>
									@else
										<span>{{ date('F d, Y', strtotime($v['start_date'])) }}</span>
									@endif
								</li>
							  </ul>
						</div>
						
						</div>
					  
				<?php //$np++;?>
			</div>
			@endif
				@endforeach
			</div>
		</div>
			@else 
				<p class="alert alert-info text-center mt-6">No records found for the search criteria</p>
			@endif	
			
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script> var reqSegm = '{{ Request::segment(1) }}'; var dm = '{{ url("/") }}'; </script>
@endpush
