@extends('admin_layout.master', ['pageSlug' => 'add-news'])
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
				<li class="breadcrumb-item">
					<a href="{{url('admin/news/list')}}">All News</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-news') ? 'Add' : 'Update') }} News </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(2)=='add-news') ? 'Add' : 'Update') }} News</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0 !important;font-size: 11px !important;color:#000 !important;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle !important;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					@if ( Request::segment('3')=='get-edit-news' )
					<form action="{{ url('admin/news/post-edit-news/').'/'.( ( isset($nDetails) && $nDetails['encrypted_id'] ) ? $nDetails['encrypted_id'] : '' ) }}" name="newsform" method="POST" class="add-data" id="newsform" enctype="multipart/form-data">
    				@else
					<form action="{{ url('admin/news/post-news') }}" method="POST" class="add-data" name="newsform" id="newsform" enctype='multipart/form-data'>
    				@endif
						{{ csrf_field() }}
                        <input type="hidden" name="form_token" value="{{ uniqid() }}">
						<div class="row">
							@if(Session::has('success'))
								<div class="col-12 nextRw">
									<div class="form-row">
										<div class="col-1"></div>
										<div class="col-10">
											<div class="alert alert-success">
												<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
												<span class="glyphicon glyphicon-ok"></span><em> {!! session('success') !!}</em>
											</div>
										</div>
										<div class="col-1"></div>
									</div>
								</div>
							@endif
                            @if(Session::has('duplicate_requests'))
                                <div class="col-12 nextRw">
                                    <div class="form-row">
                                        <div class="col-1"></div>
                                        <div class="col-10">
                                            <div class="alert alert-danger alert-duplicate-danger">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                <span class="glyphicon glyphicon-remove"></span><em>429 | {!! session('duplicate_requests') !!}</em>
                                            </div>
                                        </div>
                                        <div class="col-1"></div>
                                    </div>
                                </div>
                            @endif

							<div class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
			          						<label for="name" class="col-sm-3 col-form-label ">Title<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			      							<div class="col-sm-9">
			              						<input id="name" type="text" class="form-control input-group-prepend" name="name" value="{{ ((isset($nDetails) && $nDetails['title']!='' ) ? $nDetails['title'] : old('name') ) }}" placeholder="News Title"  autocomplete="off" />
			              						<span class="error"> <?php echo $errors->first('name'); ?></span>
		           							</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="content" class="col-sm-3 col-form-label ">News Content<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<textarea class="form-control"  style="resize:none;height:50px;" id="content" placeholder="Short description here..." name="content">{{ ( (isset($nDetails) && $nDetails['content']!='') ? $nDetails['content'] : old('content') ) }}</textarea>
												<span class="error"> <?php echo $errors->first('content'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>
							<div class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="tag_id" class="col-sm-3 col-form-label">Tags<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9" id="tags_div">
												<select name="tag_id[]" class="form-control multiple_tags" id="tag_id" multiple>
													@if( count($tags) > 0 )
														@foreach( $tags as $i => $v )
															<option value="{{ $v['id'] }}" {{ ( ( isset($nDetails['tags']) && in_array($v['id'], explode(',',$nDetails['tags'])) ) ? 'selected=selected' : '' ) }} >{{ $v['title'] }}</option>
														@endforeach
													@endif
												</select>
												<span class="error"> <?php echo $errors->first('tag_id'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>
							<div class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="m_published_date" class="col-sm-3 col-form-label ">Published Date<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="date" class="form-control" name="m_published_date" id="m_published_date" placeholder="Select Date"  value="{{ ( (isset($nDetails) && $nDetails['news_published_date']!='') ? $nDetails['news_published_date'] : old('m_published_date') ) }}" autocomplete="off">
												<span class="error"> <?php echo $errors->first('m_published_date'); ?></span>
											</div>
										</div>
									</div>
								</div>
							</div>



							<div class="col-12 nextRw" id="btn-sec">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10 mb-4 mt-2">
										<div class="form-row row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-right">
												<button class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">Save</button>
												<a href="{{ url('admin/news/newslist') }}"  title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
    	</div>
	</div>
	<script>
		window.oldTag = "<?php echo ( ( old('tag_id') && old('tag_id')!='' ) ? implode(',', old('tag_id')) : '' ); ?>";
		window.editTagsVal = "<?php echo ( ( isset($nDetails) && $nDetails['tag_id'] ) ? $galleryDetails['tag_id'] : '' ); ?>";
	</script>
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
	<script>
		var reqSegm = '{{ Request::segment(2) }}';
		$('#tag_id').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Tags', selectAll: true });
	</script>
@endpush
