@extends('admin_layout.master', ['pageSlug' => 'add-banner'])
@push('css')
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
@endpush
@section('content')
	<div class="row">
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ route('dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{route('bannerlist')}}">Banner Images</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-banner') ? 'Add' : 'Update') }} Banner Image </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(3)=='add-banner') ? 'Add' : 'Update') }} Banner Image</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0 !important;font-size: 11px !important;color: #000 !important;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle !important;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					@if ( Request::segment(3)=='edit' )
                     
<form action="{{ route('update-banner', ['id' => (isset($bannerDetails) && $bannerDetails['id'])? encrypt_decrypt('encrypt', $bannerDetails['id']): '']) }}"name="bannerForm"
method="POST" class="add-banner"id="bannerForm" enctype="multipart/form-data"style="margin-top: 65px;">

@else

<form action="post-banner" method="POST" class="add-banner" name="bannerForm" id="bannerForm" enctype='multipart/form-data' style="margin-top: 55px;">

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
											<label for="title" class="col-sm-3 col-form-label">Title<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="title" id="title" placeholder="Title" value="{{ ( (isset($bannerDetails) && $bannerDetails['title']!='') ? $bannerDetails['title'] : old('title') ) }}">
												<span class="error"> <?php echo $errors->first('title'); ?></span>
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
											<label for="description" class="col-sm-3 col-form-label">Description<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<textarea id="description" name="description">@if( isset($bannerDetails) && $bannerDetails['description']!='' ) {{ $bannerDetails['description'] }} @else ( old('description') ) {{ old('description') }} @endif</textarea>
												<span class="error"> <?php echo $errors->first('description'); ?></span>
												@if(Session::has('malicious_error'))
                                                    <span class="error">{!! session('malicious_error') !!}</span>
                                                @endif
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="mainDateDiv">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="date" class="col-sm-3 col-form-label">Date<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="date" value="{{ ( (isset($bannerDetails) && $bannerDetails['date']!='') ? $bannerDetails['date'] : old('date') ) }}" id="date" placeholder="Date">
												<span class="error"> <?php echo $errors->first('date'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw mt-2">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-row row">
											<label for="path" class="col-sm-3 col-form-label">Banner Image<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="file" class="custom-file-input form-control" name="path" id="path" accept="image/x-png,image/jpg,image/jpeg" placeholder="" onchange="readBannerImageURL(this);" />
												<label class="custom-file-label" for="customFile">Choose File...</label>
                                                <input type="hidden" value="" name="ifHasAttachment" class="form-control" id="ifHasAttachment" />
												<p class="error mt-2"> <?php echo $errors->first('path'); ?></p>
                                                <div class="error error-message mb-0 mt-0" id="errorMessage"></div>
												<p class="disimgerror error"></p>
                                                @if(Session::has('file_malicious_error'))
                                                    <span class="error">{!! session('file_malicious_error') !!}</span>
                                                @endif
											</div>
											<p class="image_htm preview_uploaded_items mt-1" id="bannerImage" style="margin-left: 223px;">
												@if ( isset($bannerDetails) && $bannerDetails['path'] )
													<img style="height:100px !important; width:140px !important;" src="{{ url('/') }}/{{$bannerDetails['path']}}" alt="Banner Image" />
												@endif
											</p>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw mt-5 mb-5" id="btn-sec">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-row row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-right">
												<button type="submit" class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">{{ ( ( Request::segment(3)=='edit' ) ? 'Update' : 'Save' ) }}</button>
												<a href="{{ route('bannerlist') }}" title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
	<!--script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/ckeditor.js') }}"></script>
	<script-- src="{{ URL::asset('assets/js/backend/laravel-ckeditor/adapters/jquery.js') }}"></script-->
    <script src="{{ URL::asset('assets/js/backend/plugins/tinymce/tinymce.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/build-sc_fdp.min.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/sc_fdp.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/module_file_validate/_banner_file_validate.js') }}" type="text/javascript"></script>
	<script>
		var reqSegm = '{{ Request::segment(2) }}'; var dm = '{{ url("/") }}';
		//CKEDITOR.replace( 'description' );
        tinymce.init({
            selector: 'textarea#description',
            height: 360,
            menubar: false,
            highlight_on_focus: false,
            statusbar: false,
            license_key: 'gpl',
            plugins: 'code table lists image link',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table | image link',
            file_picker_types: 'image file',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true,
            file_picker_callback: function (callback, value, meta) {

                let input = document.createElement('input');
                input.type = 'file';

                if (meta.filetype === 'image') {
                    input.accept = 'image/*';
                } else {
                    input.accept = '.pdf';
                }

                input.onchange = function () {

                    let file = this.files[0];

                    let formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('/admin/banner_images/tmce-upload-image', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(json => {

                        if (!json.location) return;

                        if (meta.filetype === 'image') {
                            callback(json.location, { alt: file.name });
                        } else {
                            let icon = '/uploads/resource_attachments/pdf-icon-png-2058.png';

                            let html =
                                "<a href='"+json.location+"' target='_blank' class='editor-file-link'><img src='"+icon+"' alt='"+file.name+"' class='editor-file-icon'></a>";

                            console.log(' ---- '+ html);
                            tinymce.activeEditor.insertContent(html);
                        }
                    });
                };

                input.click();
            }
        });
		$('#date').datepicker({ dateFormat: 'dd-mm-yy', changeYear:true, changeMonth: true });
	</script>
@endpush
