@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
@endpush
<style>
	.pagination li{background:#777; color: #ffff;}
</style>
@section('content')
	<section style="background-color: #f8f9fa;">
		<div class="container">
			<div class="row">
				
				@if ( isset($newslist) && count($newslist) > 0 )
				@foreach( $newslist as $k => $v )
				
				<div class="col-md-12">
					<h2>{{ $v['title'] }}</h2>
					
							<p>{{ $v['content'] }}</p>
					
				</div>
				@endforeach
				
				@endif
				
			</div>
			
	<div class="mb-2">
		<div class="col-md-12" style="text-align:right;">
			{{ $newslist->onEachSide(2)->links('pagination::bootstrap-4') }}
			</div>
	</div>
		</div>
		
	</section>
	
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush