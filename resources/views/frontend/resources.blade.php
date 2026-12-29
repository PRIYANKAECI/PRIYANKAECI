@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/custom.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/frontend/style.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/backend/sumoselect.min.css') }}" rel="stylesheet" />
<link href="{{ URL::asset('assets/css/common/multiple-select.min-1.5.2.css') }}" rel="stylesheet">
@endpush
@section('content')
	<style> ul.pagination{ margin-bottom:2rem; } </style>
    @if( $resources && count($resources) > 0 ) <div id="kh"></div> @endif
	<div id="colorlib-doctor" style="background-color: #ffffff;">
		@include('frontend.news-ticker')
		<div class="container" id="aweb-resources">
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						@if ( $resource_type_id && $resource_type_id != '' )
							<li class="breadcrumb-item"><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', $resource_type_id) }}">{{ ( ( $resource_type_id && $resource_type_id != '' ) ? getCategoryNameByID($resource_type_id) : 'Resources' ) }}</a></li>
						@else
							<li class="breadcrumb-item"><a href="javascript://">{{ ( ( $resource_type_id && $resource_type_id != '' ) ? getCategoryNameByID($resource_type_id) : 'Resources' ) }}</a></li>
						@endif
						@if ( $resource_type_sub_id && $resource_type_sub_id != '' )
							<li class="breadcrumb-item"><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', $resource_type_sub_id) }}">{{ ( ( $resource_type_sub_id && $resource_type_sub_id != '' ) ? getSubCategoryNameByID($resource_type_id, $resource_type_sub_id) : 'Resources' ) }}</a></li>
						@else
							<li class="breadcrumb-item"><a href="javascript://">{{ ( ( $resource_type_sub_id && $resource_type_sub_id != '' ) ? getSubCategoryNameByID($resource_type_id, $resource_type_sub_id) : 'Resources' ) }}</a></li>
						@endif
						@if ( $election_calendar_id && $election_calendar_id != '' )
							<li class="breadcrumb-item"><a href="javascript://">{{ ( ( $election_calendar_id && $election_calendar_id != '' && $election_calendar_id == 2 ) ? 'World Election Calendar' : 'India Election Calendar' ) }}</a></li>
						@endif
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy"><span>{{ ( ( $resource_type_id && $resource_type_id != '' ) ? getCategoryNameByID($resource_type_id) : 'Resources' ) }}</span></h2>
				</div>
				@if ( $resource_type_sub_id && $resource_type_sub_id != '' )
					<h4 class="subtitle subtitleR text-center mb-0 mt-2">( {{ ( ( $resource_type_sub_id && $resource_type_sub_id != '' ) ? getSubCategoryNameByID($resource_type_id, $resource_type_sub_id) : '' ) }} )</h4>
				@endif
				@if ( $election_calendar_id && $election_calendar_id != '' )
					<h4 class="subtitle subtitleR text-center mb-0 mt-2">( {{ ( ( $election_calendar_id && $election_calendar_id != '' && $election_calendar_id == 2 ) ? 'World Election Calendar' : 'India Election Calendar' ) }} )</h4>
				@endif
			</div>
			<div class="row">
				{{ csrf_field() }}
   				<div class="card shopping-cart" id="search-id">
            		<div id="mainResourcesDiv">
                		@if( $resources && count($resources) > 0 )
							@foreach( $resources as $k => $v )
                   				<div class="row bottom_line">
                       				<div class="col-12 col-sm-12 col-md-2 text-left article_image">
									   <input class="ccodef_val" value="{{ $v['id'] }}" style="display:none;" />
										@if ( isset($v) && $v['display_image'] )
											<img class="img1" src="{{ url('/') }}/uploads/resource_attachments/display_images/{{ $v['display_image'] }}" alt="Thumbnail" />
										@else
											<img class="img-responsive img2" src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" alt="prewiew">
										@endif
										<span class="article type badge badge-info">
											{{ getCategoryNameByID($v['resource_type_id']) }}
										</span>
                       				</div>
                       				<div class="col-12 col-sm-12 text-md-left col-md-10 left-border">
                           				<h5 class="product-name mt-1">
											<a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="{{ $v['title'] }}" class="headng">{{ $v['title'] }}</a>
										</h5>
                       					<span class="event-icon"> 
											<p class="txt mt-1 mb-0">
												@if ( $v['no_of_downloads'] )
													<i class="fa fa-arrow-circle-down" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ $v['no_of_downloads'] }} downloads</span>&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;
												@endif
												@if ( $v['publication_date'] )
													<i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ date('M j, Y', strtotime($v['publication_date'])); }}</span>&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;
												@endif
												@if ( $v['author'] )
													<i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ $v['author'] }}</span>&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;
												@endif
												@if ( $v['tag_names'] )
													<i class="fa fa-tags" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ $v['tag_names'] }}</span>
												@endif
											</p>
										</span>
										<div class="des" style="font-size:13px;">{!! limit_string(strip_tags($v['description']), '500') !!}</div>
										<a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="Read More" class="btn-cus">Read More&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                       				</div>
                   				</div>
                			@endforeach
						@else 
							<p style="" class="alert alert-info text-center mb-5">No records found for the search criteria</p>
						@endif	
            		</div>
        		</div>
			</div>
			<div class="row">
				<div class="col-md-12 text-center">
					<p id="loadData" class="text-center">
						<a href="javascript://" id="" class="btn btn-lg btn-warning" style="color: #000;font-size: 13px;" onClick="loadMoreResources()">Load More...</a>
					</p>
				</div>
			</div>
		</div>
	</div>
	<script>
		window.oldTag = '<?php echo ( ( $filters && isset($filters["tg_d"]) && $filters["tg_d"] ) ? implode(',', $filters["tg_d"]) : '' ); ?>';
	</script>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/backend/sumoselect.min.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
<script> 
	var dm = '{{ url("/") }}'; var rti = '{{ ( ( $resource_type_id && $resource_type_id != '' ) ? encrypt_decrypt("encrypt", $resource_type_id) : '' ) }}';
	var sci = '{{ ( ( $resource_type_sub_id && $resource_type_sub_id != '' ) ? encrypt_decrypt("encrypt", $resource_type_sub_id) : '' ) }}';
	var ecl = '{{ ( ( $election_calendar_id && $election_calendar_id != '' ) ? encrypt_decrypt("encrypt", $election_calendar_id) : '' ) }}';
	$(document).ready(function() {
		$("#accordion").accordion();
		$('#sy_b').datepicker({ format: 'yyyy-mm-dd', modal: true, header: true, footer: true, });
		$("#ey_b").datepicker({ format: 'yyyy-mm-dd', modal: true, header: true, footer: true, change: function (e) { filterRecords(); } });
		$('#tg_d').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Tags', selectAll: true });
		$('#r_t').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Resource Type', selectAll: true });
	});
</script>
@endpush