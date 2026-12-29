@extends('admin_layout.master', ['pageSlug' => 'list'])
@push('css')
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
@endpush
@section('content')
	<div class="row">
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ url('admin/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item active">{{'All Events'}}</li>
				
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">All Events</h4>
					
					<div class="pull-right-add">
						<a href="{{ url('admin/events/add-event') }}" class="btn btn-success add-btn" style="padding:8px;" title="Add User"><i class="tim-icons icon-simple-add"></i> Add Event</a>
						
					</div>
				</div>
				<div class="card-body">
					<div class="filters text-right mb-3">
						<div class="col-md-4 text-right" style="display:flex;left: 68%;">
							<input id="search_text" style="margin-left: 9px;height: 45px;" type="text" class="form-control ml-1" name="search_text" value="{{ ( ( isset($search_text) && $search_text ) ? $search_text : '' ) }}" placeholder="Search...">
							<a class="clearFilter" id="searchBtn" onClick="filterRecords()"><i class="fas fa-search"></i></a>
							@if ( ( isset($search_text) && $search_text != '' ) )
								<a href="javascript://" class="clearFilters" id="clearBtn" title="Clear Filters" onClick="clearFilters()"><i class="fas fa-sync-alt"></i></a>
							@endif
						</div>
						<h4 id="sr_err" style="display:none;font-size: 12px;color: red;margin-right: 42px;"></h4>
					</div>
					@if(Session::has('success'))
						<div class="alert alert-success">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>    
							<span class="glyphicon glyphicon-ok"></span><em> {!! session('success') !!}</em>
						</div>
					@endif
					<div class="table-responsive">
						<table class="table tablesorter">
							<thead>
								<tr>
									<th> S.No. </th>
									<th> Title </th>
									<th> Event Date </th>
									<th> Event Coordinator </th>
									<th> Actions </th>
								</tr>
							</thead> 
							<tbody>
								{{ csrf_field() }}
								
								@php $ctr = 0 @endphp
								@if( isset($events) && count($events) > 0 )
								@php $a=0; @endphp
									@foreach($events as $k => $v)
									
										<tr>
											<td class="py-1">{{ $a+1+(( ( (isset($_GET['page'])) ? $_GET['page'] : 1 )-1)*10) }}.</td>
											
										
											<td style="width: 35%;">{{ $v['title'] }}</td>
											<td>{{ date('M, d Y', strtotime($v['start_date'])) }} &ndash; {{ date('M, d Y', strtotime($v['end_date'])) }}</td>
											<td>{{ $v['event_coordinator'] }}</td>
											<td class="action-btns" id="event-actions-{{ encrypt_decrypt('encrypt', $v['id']) }}" class="text-center">
												@php $event_id = encrypt_decrypt('encrypt', $v['id']); @endphp
												<a href="{{ url('admin/events/edit') }}/{{ $event_id }}" title="Edit Event" class="actions list-actions"><i class="fas fa-pencil-alt"></i></a>
												@if ( $v['is_deleted'] == 0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="SoftDeleteEvent('{{ $event_id }}')" title="Delete Event" class="actions list-actions"><i class="fas fa-trash-alt"></i></a>
												@endif
												@if( $v['is_published']==0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="approveEvent('{{ $event_id }}')" title="Publish this Event" class="approveEvent" id="{{ $event_id }}"><i class="fas fa-check"></i></a>
												@else
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="backToUnpublishEvent('{{ $event_id }}')" title="Un-Publish this Event" class="unPublishEvent" id="{{ $event_id }}"><i class="fas fa-times"></i></a>
												@endif
											</td>
										</tr>
										@php $a++; @endphp
										@endforeach
										@endif
							</tbody>
						</table>
					</div>
					@if( count($events)==0 )
					
						<div class="alert alert-info text-center" style="margin-top:12px;">No records found</div>
					@endif
				</div>
				@if(count($events) > 0)
					{{ $events->render("pagination::bootstrap-4") }}				
				@endif
			</div>
		</div>
</div>
@endsection

@push('js')
<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
<script> var reqSegm = '{{ Request::segment(2) }}'; var dm = '{{ url("/") }}'; </script>
@endpush