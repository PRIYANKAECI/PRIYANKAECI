@extends('layout.frontend.master')
@push('custom-style')
	<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/custom.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/style.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/css/frontend/jquery.sfancybox.min.css') }}" rel="stylesheet">
@endpush
@section('content')
	<div id="colorlib-doctor" style=" margin-bottom: 20px;">
		<div class="service_area">
			@include('frontend.common-slider')
		</div>
		@include('frontend.news-ticker')
		<div class="container" id="filesDetailPage">
			{{ csrf_field() }}
			<div class="row row1">
				<div class="col-sm-12 breadcrumbs">
					<ol class="breadcrumb breadcrumb-2new">
						<li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
						<li class="breadcrumb-item"><a href="{{ url('/') }}/resources">{{ ( ( $resourceDetail && $resourceDetail['resource_type_id'] ) ? getCategoryNameByID($resourceDetail['resource_type_id']) : '' ) }}</a></li>
						<li class="breadcrumb-item"><a href="#">{{ ( ( $resourceDetail && $resourceDetail['title'] ) ? $resourceDetail['title'] : '' ) }}</a></li>
					</ol>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 text-center p-0 mb-1">
					<h2 class="detail-title"><span>{{ ( ( $resourceDetail && $resourceDetail['title'] ) ? $resourceDetail['title'] : '' ) }}</span></h2>
				</div>
			</div>
			@if ( $resourceDetail && $resourceDetail['resource_preview_thumb'] && isset($resourceDetail['resource_preview_thumb']) && count($resourceDetail['resource_preview_thumb']) > 0 )
				@include('frontend._thumb_preview')
			@else
				<div class="row mb-3 banner-preview" id="">
					@if ( $resourceDetail && isset($resourceDetail) && $resourceDetail['display_image'] )
						@php $path = url('/').'/uploads/resource_attachments/display_images/'.$resourceDetail['display_image']; @endphp
						@if ( $resourceDetail && $resourceDetail['resource_type_id'] == 8 && $resourceDetail['id'] == 3 )
							<div class="preview1" style="background-image: url('{{ $path }}');"></div>
						@else
							<div class="preview2" style="background-image: url('{{ $path }}');"></div>
						@endif
					@else
						@php $path = "{{ URL::asset('assets/images/about/history-logo.jpg') }}"; @endphp
						<div class="preview3" style="background-image: url('{{ $path }}');"></div>
					@endif
				</div>
			@endif
			<div class="row">
				<ul class="resourceTags">
					@if ( $resourceDetail && isset($resourceDetail['tag_id']) && $resourceDetail['tag_id'] )
						@php $tags = explode(',', $resourceDetail['tag_id']); @endphp
						@if ( $tags && count($tags) > 0 )
							@foreach( $tags as $k => $v )
								<li class="tag_icon">
                                    <span class="tag_label"> <span class="tag_dot"></span>&nbsp;&nbsp;&nbsp;{{ getTagNameByID($v) }} </span>
								</li>
							@endforeach
						@endif
					@endif
				</ul>
			</div>
			<div class="row mb-5" id="single_detail_page">
				<div class="{{ ( ( $resourceDetail && !in_array($resourceDetail['resource_type_id'], ['1','8','9']) ) ? 'col-md-9' : 'col-md-12' ) }} single_detail_page_desc">
					{!! ( ( $resourceDetail && isset($resourceDetail['description'] ) ) ? $resourceDetail['description'] : '' ) !!}
				</div>
				@if ( $resourceDetail && !in_array($resourceDetail['resource_type_id'], ['1','8','9']) )
					<div class="col-md-3 pt-5 deatiled-right">
						<div class="row main-row">
							<div class="col-md-12 main-rw-right">
								@if ( $resourceDetail && isset( $resourceDetail['resource_attachment'] ) )
									@if ( count($resourceDetail['resource_attachment']) == 1 )
										<a href="#" onClick="increaseDownloadCount('{{ encrypt_decrypt('encrypt', $resourceDetail['id']) }}', '{{ encrypt_decrypt('encrypt', $resourceDetail['resource_type_id']) }}', '{{ encrypt_decrypt('encrypt', $resourceDetail['resource_attachment'][0]['id']) }}');" title="Read More" class="btn-cus mr-3">Download&nbsp;&nbsp;File&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
									@else
										<a href="#" onClick="viewFilesDeatailPage('{{ encrypt_decrypt('encrypt', $resourceDetail['id']) }}', 'filesDetailDownloadModal')" title="Read More" class="btn-cus mr-3">Download&nbsp;&nbsp;File&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
									@endif
								@else
									<a href="#" title="Read More" class="btn-cus mr-3">Download&nbsp;&nbsp;File&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
								@endif
							</div>
							<div class="col-md-12 right-div-details">
								<h4 class="mb-3">File Information</h4>
								<div class="row">
									<div class="col-md-7"><p class="mb-2">Views</p></div>
									<div class="col-md-5"><p class="mb-2">{{ $resourceDetail['no_of_views'] }}</p></div>
								</div>
								<div class="row">
									<div class="col-md-7"><p class="mb-2 mt-2">Downloads</p></div>
									<div class="col-md-5"><p class="mb-2 mt-2">{{ $resourceDetail['no_of_downloads'] }}</p></div>
								</div>
								<div class="row">
									<div class="col-md-7"><p class="mb-2 mt-2">Submitted</p></div>
									<div class="col-md-5"><p class="mb-2 mt-2">{{ date('M j, Y', strtotime($resourceDetail['publication_date'])); }}</p></div>
								</div>
								<div class="row">
									<div class="col-md-7"><p class="mb-2 mt-2">Updated</p></div>
									<div class="col-md-5"><p class="mb-2 mt-2">{{ date('M j, Y', strtotime($resourceDetail['updated_at'])); }}</p></div>
								</div>
								<div class="row">
									<div class="col-md-7"><p class="mb-2 mt-2">File Size</p></div>
									<div class="col-md-5"><p class="mb-2 mt-2">{{ $resourceDetail['file_sizes'] }}</p></div>
								</div>
							</div>
						</div>
					</div>
				@endif
			</div>
			<div class="modal fade" id="filesDetailDownloadModal" tabindex="-1" role="dialog">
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
	</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/frontend/jquery.sfancybox.min.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/page.js') }}"></script>
<script> var reqSegm = '{{ Request::segment(1) }}'; var dm = '{{ url("/") }}'; </script>
@endpush
