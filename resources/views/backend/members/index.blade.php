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
				<li class="breadcrumb-item active">{{'Member Countries'}}</li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">Member Countries</h4>
					<div class="pull-right-add">
						<a href="{{ url('admin/members/add-member') }}" class="btn btn-success add-btn" style="padding:8px;" title="Add User"><i class="tim-icons icon-simple-add"></i> Add Member</a>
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
									<th> Thumbnail</th> 
									<th> Title </th>
									<th> Status </th>
									<th> Actions </th>
								</tr>
							</thead> 
							<tbody>
								{{ csrf_field() }}
								@php $ctr = 0 @endphp
								@if( isset($members) && count($members) > 0 )
									@php $a=0; @endphp
									@foreach($members as $k => $v)
										<tr>
											<td style="width: 5%;" class="py-1">{{ $a+1+(( ( (isset($_GET['page'])) ? $_GET['page'] : 1 )-1)*10) }}.</td>
											<td style="width: 15%;">
												@if ( isset($v) && isset($v['member_attachment']) && $v['member_attachment'][0]['attachment'] )	
													<img src="{{ url('/') }}{{ $v['member_attachment'][0]['attachment'] }}" style="height:100px; width:150px;" alt="{{ $v['title'] }}" />
												@endif	
											</td>
											<td style="width: 35%;">{{ $v['title'] }}</td>
											<td style="width: 15%;">
												@if( $v['is_published'] == 1 )
													<span class="badge badge-success tab-badge">Published</span>												
												@else
													@if ( $v['is_deleted'] == 1 )
														<span class="badge badge-danger tab-badge">Deleted</span>
													@else 
														<span class="badge badge-warning tab-badge">Un-Published</span>										
													@endif
												@endif
											</td>
											<td class="action-btns" style="width: 20%;" id="member-actions-{{ encrypt_decrypt('encrypt', $v['id']) }}" class="text-center">
												@php $member_id = encrypt_decrypt('encrypt', $v['id']); @endphp
												<a href="{{ url('admin/members/edit') }}/{{ $member_id }}" title="Edit Event" class="actions list-actions"><i class="fas fa-pencil-alt"></i></a>
												@if ( $v['is_deleted'] == 0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="SoftDeleteMember('{{ $member_id }}')" title="Delete Member" class="actions list-actions"><i class="fas fa-trash-alt"></i></a>
												@endif
												@if( $v['is_published']==0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="approveMember('{{ $member_id }}')" title="Publish this Member" class="Member" id="{{ $member_id }}"><i class="fas fa-check"></i></a>
												@else
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="backToUnpublishMember('{{ $member_id }}')" title="Un-Publish this Member" class="unPublishMember" id="{{ $member_id }}"><i class="fas fa-times"></i></a>
												@endif
											</td>
										</tr>
										@php $a++; @endphp
									@endforeach
								@endif
							</tbody>
						</table>
					</div>
					@if( count($members)==0 )
						<div class="alert alert-info text-center" style="margin-top:12px;">No records found</div>
					@endif
				</div>
				@if(count($members) > 0)
					{{ $members->render("pagination::bootstrap-4") }}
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