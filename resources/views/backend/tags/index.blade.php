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
				<li class="breadcrumb-item active">{{'All Tags'}}</li>
				
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">All Tags</h4>
					<div class="pull-right-add">
						<a href="{{ url('admin/tags/add-tag') }}" class="btn btn-success add-btn" style="padding:8px;" title="Add User"><i class="tim-icons icon-simple-add"></i> Add Tag</a>
						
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
						<table class="table table-striped">
							<thead>
								<tr>
									<th> S.No. </th> 
									<th> Title </th>
									<th> Description </th>
									<th> Status </th>
									<th> Actions </th>
								</tr>
							</thead> 
							<tbody>
								{{ csrf_field() }}
								@php $ctr = 0 @endphp
								@if( isset($tags) && count($tags) > 0 )
									@php $a=0; @endphp
									@foreach($tags as $k => $v)
										<tr>
											<td class="py-1">{{ $a+1+(( ( (isset($_GET['page'])) ? $_GET['page'] : 1 )-1)*10) }}</td>
											<td>{{ $v['title'] }}</td>
											<td>{{ $v['description'] }}</td>
											<td>
												@if ( $v['is_published'] == 1 )
													<span class="badge badge-info" style="border-radius: 70px;font-size: 10px;font-weight: 600;">Published</span>
												@else 
													@if ( $v['is_published'] == 0 && $v['is_deleted'] == 1 )
														<span class="badge badge-danger" style="border-radius: 70px;font-size: 10px;font-weight: 600;">Deleted</span>
													@elseif ( $v['is_published'] == 0 && $v['is_deleted'] == 0 )
														<span class="badge badge-warning" style="border-radius: 70px;font-size: 10px;font-weight: 600;">Un-Published</span>
													@else
													@endif
												@endif
											</td>
											<td class="action-btns" id="tag-actions-{{ encrypt_decrypt('encrypt', $v['id']) }}" class="text-center">
												@php $tag_id = encrypt_decrypt('encrypt', $v['id']); @endphp
												<a href="{{ url('admin/tags/edit') }}/{{ $tag_id }}" title="Edit Tag" class="actions list-actions"><i class="fas fa-pencil-alt"></i></a>
												@if ( $v['is_deleted'] == 0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="SoftDeleteTag('{{ $tag_id }}')" title="Delete Tag" class="actions list-actions"><i class="fas fa-trash-alt"></i></a>
												@endif
												@if( $v['is_published']==0 )
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="approveTag('{{ $tag_id }}')" title="Publish this Tag" class="approveTag" id="{{ $tag_id }}"><i class="fas fa-check"></i></a>
												@else
													&nbsp;|&nbsp; <a href="javascript:void(0)" onclick="backToUnpublishTag('{{ $tag_id }}')" title="Un-Publish this Tag" class="unPublishTag" id="{{ $tag_id }}"><i class="fas fa-times"></i></a>
												@endif
											</td>
										</tr>
										@php $a++; @endphp
									@endforeach
								@endif
							</tbody>
						</table>
					</div>
					@if( count($tags)==0 )
						<div class="alert alert-info text-center" style="margin-top:12px;">No records found</div>
					@endif
				</div>
				@if(count($tags) > 0)
					{{ $tags->render("pagination::bootstrap-4") }}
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