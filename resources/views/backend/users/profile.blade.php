@extends('admin_layout.master', ['pageSlug' => 'profile'])
@push('css')
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
@endpush

@section('content')
	<div class="row">
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ url('/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{url('users/list')}}">Users</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(3)=='profile') ? 'Update Profile' : '') }} </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(3)=='profile') ? 'Update Profile' : '') }}</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0;font-size: 11px;color:#000;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					<form action="{{ url('admin/users/profile/update').'/'.( ( isset($userDetails) && $userDetails['id'] ) ? encrypt_decrypt('encrypt', $userDetails['id']) : '' ) }}" name="profileForm" method="POST" class="add-user" id="profileForm" enctype="multipart/form-data" style="margin-top: 15px;">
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
											<label for="name" class="col-sm-3 col-form-label">Name<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="name" id="name" placeholder="Name" value="{{ ( (isset($userDetails) && $userDetails['name']!='') ? $userDetails['name'] : old('name') ) }}">
												<div id="nameErr" style="font-size:12px;color:red;"></div>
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
											<label for="mobile" class="col-sm-3 col-form-label">Mobile<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile" value="{{ ( (isset($userDetails) && $userDetails['mobile']!='') ? $userDetails['mobile'] : old('mobile') ) }}">
												<span class="error"> <?php echo $errors->first('mobile'); ?></span>
												<div id="mobErr" style="font-size:12px;color:red;"></div>
												@if(Session::has('userExists')) <span class="error">{!! session('userExists') !!}</span> @endif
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
											<label for="email" class="col-sm-3 col-form-label">Email<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" readonly disabled class="form-control" name="email" id="email" placeholder="Email" value="{{ ( (isset($userDetails) && $userDetails['email']!='') ? $userDetails['email'] : old('email') ) }}">
												<span class="error">This is used as user login id for login purposes</span>
												<span class="error"> <?php echo $errors->first('email'); ?></span>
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
											<label for="role" class="col-sm-3 col-form-label">Role<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
                                                <input type="text" readonly disabled class="form-control" id="role" value="{{ ( ( Str::contains($userDetails['role'], '_') ) ? Str::ucfirst( str_replace( '_', ' ', ucwords( $userDetails['role'], '_' ) ) ) : $userDetails['role'] ) }}" />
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
											<label for="password" class="col-sm-3 col-form-label">Password<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="password" class="form-control" name="password" id="password" data-val="{{ ( (isset($userDetails) && $userDetails['password']!='') ? $userDetails['password'] : old('password') ) }}" placeholder="Password" value="{{ ( (isset($userDetails) && $userDetails['password']!='') ? $userDetails['password'] : old('password') ) }}" onChange="pPasswordValue(this.value)" title="Click here to enter a new password" readonly>
                                                <small class="error">Click the input field to enter a new password</small><br/>
												<span class="error"> <?php echo $errors->first('password'); ?></span>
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
											<label for="password_confirmation" class="col-sm-3 col-form-label">Confirm Password<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="password" class="form-control" name="password_confirmation" id="password_confirmation" data-val="" placeholder="Confirm Password" value="" onChange="confirmPasswordValue(this.value)">
												<span class="error"> <?php echo $errors->first('password_confirmation'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw mb-5" id="btn-sec">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10 mb-5">
										<div class="form-row row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-right">
												<button type="submit" class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">{{ ( ( Request::segment(3)=='profile' ) ? 'Update' : 'Save' ) }}</button>
												<a href="{{ url('admin/dashboard') }}" title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
		window.editTagsVal = "<?php echo ( ( isset($eventDetails) && $eventDetails['tag_id'] ) ? $eventDetails['tag_id'] : '' ); ?>";
	</script>
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/shaen.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/jquery-validation/crypto.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/jquery-validation/custom_en_validate.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
	<script> var dm = '{{ url("/") }}'; var reqSegm = '{{ Request::segment(3) }}'; </script>
@endpush
