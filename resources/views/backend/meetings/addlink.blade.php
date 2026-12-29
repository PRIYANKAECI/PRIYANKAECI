<!DOCTYPE HTML>
@extends('admin_layout.master', ['pageSlug' => 'add-meetings'])
<script src="{{ URL::asset('assets/js/backend/jquery.min.js') }}"></script>
@push('css')
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
@endpush
<style>
	.custom-file-label{color: #000!important;}
	textarea.form-control{border:1px solid #2b3553!important;}
	
</style>

@section('content')
    <div class="row">
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ url('/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{url('admin/linklist')}}">All Meeting Link</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-meeting-link') ? 'Add' : 'Update') }} Meeting </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(2)=='add-meeting-link') ? 'Add' : 'Update') }} Meeting</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0;font-size: 11px;color:#000;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
			@if ( Request::segment('3')=='get-edit-meeting-link' )
			<form action="{{ url('admin/meetings/post-edit-meeting-link/').'/'.( ( isset($LinkDetails) && $LinkDetails['encrypted_id'] ) ? $LinkDetails['encrypted_id'] : '' ) }}" name="meetinglinkform" method="POST" class="add-data" id="meetinglinkform" enctype="multipart/form-data">
    @else 
	<form action="{{ url('admin/meetings/post-meeting-link') }}" method="POST" class="add-data" name="meetingform" id="meetingform" enctype='multipart/form-data'>
    @endif
					{{ csrf_field() }}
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
						<div class="col-12 nextRw">
							<div class="form-row">	
								<div class="col-1"></div>
								<div class="col-10">		
									<div class="form-group row">
			          <label for="name" class="col-sm-3 col-form-label ">Name<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			      <div class="col-sm-9">
			              <input id="name" type="text" class="form-control input-group-prepend" name="name" value="{{ ((isset($LinkDetails) && $LinkDetails['name']!='' ) ? $LinkDetails['name'] : old('name') ) }}" placeholder="Meeting Link Title"  />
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
			<label for="link_desc" class="col-sm-3 col-form-label ">Meeting Lin Description<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
			<textarea  id="link_desc" placeholder="Enter Page Content here..." name="link_desc">{{ ( (isset($LinkDetails) && $LinkDetails['link_desc']!='') ? $LinkDetails['link_desc'] : old('link_desc') ) }}</textarea>
			<span class="error"> <?php echo $errors->first('link_desc'); ?></span>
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
			<label for="Meeting" class="col-sm-3 col-form-label ">Meeting<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
				
				<select name="meeting_id" id="meeting_id" class="form-control">
					<option value="">-- Select Meeting--</option>
					@if( count($meetingdetail) > 0 )
														@foreach( $meetingdetail as $i => $v )
														<option value="{{$v['id']}}" {{ ( ( isset($LinkDetails['meeting_id']) && $v['id']==$LinkDetails['meeting_id'] ) ? 'selected=selected' : '' ) }}>{{$v['title']}}</option>
														
															
														@endforeach
													@endif
					
				</select>			
			<span class="error"> <?php echo $errors->first('type'); ?></span>
		</div>
	</div>
	</div>
	<div class="col-1"></div>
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
			<a href="{{ url('admin/linklist') }}"  title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
		</div>
	</div>
</div>
<div class="col-1"></div>
</div>
</div>
	</div>
	</form>
</div></div>
    </div>
</div>
@endsection
@push('js')
<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
		<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
		<script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/ckeditor.js') }}"></script>
		<script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/adapters/jquery.js') }}"></script>
		<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
		<script> var reqSegm = '{{ Request::segment(2) }}'; </script>
		<script> 
			var reqSegm = '{{ Request::segment(2) }}'; 
			CKEDITOR.replace( 'link_desc' );
			
		</script>
		
		
@endpush





