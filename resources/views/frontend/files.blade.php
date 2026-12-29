@extends('layout.frontend.master')
@push('custom-style')
	<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/custom.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/style.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/backend/sumoselect.min.css') }}" rel="stylesheet" />
	<link href="{{ URL::asset('assets/css/common/multiple-select.min-1.5.2.css') }}" rel="stylesheet">
@endpush
@section('content')
    @if( $featured_resources && count($featured_resources) > 0 ) <div id="kh"></div> @endif
	<div id="colorlib-doctor" style="background-color: #ffffff;">
		@include('frontend.news-ticker')
		<div class="container" id="filesPage">
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript://">Downloads</a></li>
					</ol>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-12  text-center colorlib-heading">
					<h2 class="subtitle fancy"><span>Downloads</span></h2>
				</div>
			</div>
			<div class="row mb-5">
				{{ csrf_field() }}
				<div class="col-md-9">
					@include('frontend._featured_downloads')
					@include('frontend._whats_new')
					@include('frontend._most_downloaded')
				</div>
				<div class="col-md-3">
					@include('frontend._files_sidebar')
				</div>
			</div>
		</div>
		<div class="modal fade" id="filesDownloadModal" tabindex="-1" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
          				<h4 class="modal-title">Download your files</h4>
						<small id="filesCount"></small>
					</div>
					<div class="modal-body pt-0 pb-0">
						<div id="download_files"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/backend/sumoselect.min.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
<script> 
	var dm = '{{ url("/") }}'; 
	$(document).ready(function() {
		$("#accordion").accordion();
		$('#sy_b').datepicker({ format: 'yyyy-mm-dd', modal: true, header: true, footer: true, });
		$("#ey_b").datepicker({ format: 'yyyy-mm-dd', modal: true, header: true, footer: true, change: function (e) { filterRecords(); } });
		$('#tg_d').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Tags', selectAll: true });
		$('#r_t').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Resource Type', selectAll: true });
	});
</script>
@endpush