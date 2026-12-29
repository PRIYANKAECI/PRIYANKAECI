@extends('layout.frontend.master')
@push('custom-style')
@endpush
@section('content')
	<div id="colorlib-doctor" style="background-color: #ffffff;">
		@include('frontend.news-ticker')
		<div class="container">
			<div class="row" style="padding-top: 15px">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Events</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box" style="margin: 10px 0 30px 0">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 style="color: #1a77c9; font-family: 'Encode Sans', sans-serif;" class="subtitle fancy"><span>Events</span></h2>
				</div>
			</div>
			<div class="row" style="margin-bottom: 20px">
				<div class="col-md-7"></div>
				<div class="col-md-5 pull-right">
					@if ( ( isset($s_t) && $s_t != '' ) || ( isset($s_m) && $s_m != '' ) || ( isset($s_y) && $s_y != '' ) ) @php $sty = 'margin-left: -72px;'; @endphp @else @php $sty = 'margin-left: -35px;'; @endphp @endif
					<span class="" style="display:inline-flex; margin-bottom:0px;{{ $sty }}">
						<select name="s_m" class="form-control" id="s_m" style="margin-right:5px;width:125px;color: #000;border: 1px solid #bdc3c7;">
							<option value="">Month</option>
							@foreach ( $months as $k => $v )
								<option value="{{ $k }}" {{ ( ( isset($s_m) && $s_m == $k ) ? 'selected=selected' : '' ) }}>{{ $v }}</option>
							@endforeach
						</select>
						<select name="s_y" class="form-control" id="s_y" style="margin-right:5px;width:125px;color: #000;border: 1px solid #bdc3c7;">
							<option value="">Year</option>
							@foreach ( $years as $k => $v )
								<option value="{{ $v }}" {{ ( ( isset($s_y) && $s_y == $v ) ? 'selected=selected' : '' ) }}>{{ $v }}</option>
							@endforeach
						</select>
						<input type="text" placeholder="Search..." class="form-control" name="s_t" id="s_t" placeholder="Search" value="{{ ( ( isset($s_t) && $s_t ) ? $s_t : '' ) }}" style="width: 180px;color: #000;border: 1px solid #bdc3c7;" />
						<a style="margin-left: 4px;cursor: pointer;" class="srch-btn btn btn-sm btn-primary" id="myBtn" onClick="filterEvents()"><i class="fa fa-search" style="padding-top: 5px;"></i></a>
						@if ( ( isset($s_t) && $s_t != '' ) || ( isset($s_m) && $s_m != '' ) || ( isset($s_y) && $s_y != '' ) )
							<a style="margin-left: 4px;cursor: pointer;" href="javascript://" class="clearFilters btn btn-warning btn-sm" id="clearBtn" title="Clear Filters" onClick="clearFilters()"><i class="fa fa-refresh" style="padding-top: 5px;" aria-hidden="true"></i></a>
						@endif
					</span>
					<h4 id="sr_err" class="mt-0 mb-0 text-center" style="display:none;font-size: 12px;color: red;margin-right: 42px;font-weight:400;"></h4>
				</div>
			</div>
			@if( $events && count($events) > 0 )
				@foreach( $events as $k => $v )
					<div class="row detail">
          				<div class="col-12 col-sm-12 col-md-12 col-lg-12 p-0">
            				<div class="detail-box">
              					<h4><a href="{{ ( ( $v['url'] ) ? $v['url'] : 'javascript://' ) }}" target="{{ ( ( $v['url'] ) ? '_blank' : '' ) }}" title="{{ $v['title'] }}">{{ $v['title'] }}</a></h4>
             					<ul>
									@if ( $v['venue'] )
										<li><strong><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;</strong> {{ $v['venue'] }}</li>
									@endif
									@if ( $v['event_coordinator'] )
										<li><strong><i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;</strong> {{ $v['event_coordinator'] }}</li>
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
              					<p>{!! $v['description'] !!}</p>
            				</div>
          				</div>
        			</div>
				@endforeach
			@else 
				<p style="margin-top: 60px;" class="alert alert-info text-center">No records found for the search criteria</p>
			@endif	
			<div class="row mb-4 mt-4 text-center"> 
				@if(count($events) > 0) {{ $events->render("pagination::bootstrap-4") }} @endif
			</div>
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script> var reqSegm = '{{ Request::segment(1) }}'; var dm = '{{ url("/") }}'; </script>
@endpush