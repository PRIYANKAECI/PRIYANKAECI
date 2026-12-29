@extends('admin_layout.master', ['pageSlug' => 'add-gallery'])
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
					<a href="{{url('admin/galleries/list')}}">All Gallery</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-gallery') ? 'Add' : 'Update') }} Gallery </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(2)=='add-gallery') ? 'Add' : 'Update') }} Gallery</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0 !important;font-size: 11px !important;color:#000 !important;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle !important;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					@if ( Request::segment(3)=='edit' )
					<form action="{{ url('admin/galleries/update-gallery/').'/'.( ( isset($galleryDetails) && $galleryDetails['id'] ) ? encrypt_decrypt('encrypt', $galleryDetails['id']) : '' ) }}" name="galleryForm" method="POST" class="add-event" id="galleryForm" enctype="multipart/form-data" style="margin-top: 15px;">
					@else
					<form action="post-gallery" method="POST" class="add-event" name="galleryForm" id="galleryForm" enctype='multipart/form-data' style="margin-top: 15px;">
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
												<input type="text" class="form-control" name="title" id="title" placeholder="Title" value="{{ ( (isset($galleryDetails) && $galleryDetails['title']!='') ? $galleryDetails['title'] : old('title') ) }}">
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
											<label for="category" class="col-sm-3 col-form-label">Category<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="category" id="category" placeholder="category" value="{{ ( (isset($galleryDetails) && $galleryDetails['category']!='') ? $galleryDetails['category'] : old('title') ) }}">
												<span class="error"> <?php echo $errors->first('category'); ?></span>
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
											<label for="galdescription" class="col-sm-3 col-form-label">Gallry Description<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<textarea  id="galdescription" name="galdescription">@if( isset($galleryDetails) && $galleryDetails['description']!='' ) {{ $galleryDetails['description'] }} @else ( old('description') ) {{ old('galdescription') }} @endif</textarea>
												<span class="error"> <?php echo $errors->first('galdescription'); ?></span>
												@if(Session::has('malicious_error'))
                                                    <span class="error">{!! session('malicious_error') !!}</span>
                                                @endif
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
															<option value="{{ $v['id'] }}" {{ ( ( isset($galleryDetails['tags']) && in_array($v['id'], explode(',',$galleryDetails['tags'])) ) ? 'selected=selected' : '' ) }} >{{ $v['title'] }}</option>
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
											<label for="event_date" class="col-sm-3 col-form-label">Event Date<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" id="event_date" value="{{ ( (isset($galleryDetails) && $galleryDetails['event_date']!='') ? $galleryDetails['event_date'] : old('event_date') ) }}" name="event_date" placeholder="Select Event Date">
												<span class="error"> <?php echo $errors->first('event_date'); ?></span>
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
											<label for="event_place" class="col-sm-3 col-form-label">Venue Place</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="event_place" value="{{ ( (isset($galleryDetails) && $galleryDetails['event_place']!='') ? $galleryDetails['event_place'] : old('event_place') ) }}" id="event_place" placeholder="Event Place">
												<span class="error"> <?php echo $errors->first('event_place'); ?></span>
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
											<label for="remarks" class="col-sm-3 col-form-label">Upload Gallery Photos</label>
											<div class="col-sm-9">
												<div class="custom-file">
													<input type="file" class="custom-file-input form-control" name="gallery_photos[]" accept="image/x-png,image/gif,image/jpeg" id="gallery_photos" placeholder="" multiple="multiple" />
													<label class="custom-file-label" style="left:0px !important;" for="customFile">Choose Files...</label>
													<input type="hidden" value="{{ ( ( isset($galleryDetails) && isset($galleryDetails['gallery_attachment']) && count($galleryDetails['gallery_attachment']) > 0 ) ? count($galleryDetails['gallery_attachment']) : 0 ) }}" id="prevAttachmentCount" />
												</div>
												<p style="font-size: 11px;color: red;margin-top: 10px !important;display:block;">(max. upto 5  images of upto 5 mb each format: JPEG, JPG, PNG)</p>
												<p class="error"> <?php echo $errors->first('gallery_photos.*'); ?></p>
												<p class="error"> <?php echo $errors->first('gallery_photos'); ?></p>
												<p class="galleryerror error"></p>
                                                <div class="error error-message mb-0 mt-0" id="errorMessage"></div>
                                                @if(Session::has('file_malicious_error'))
                                                    <span class="error">{!! session('file_malicious_error') !!}</span>
                                                @endif
												<div class="row" style="margin-top: 20px;">
												<?php
													if ( isset($galleryDetails) && count($galleryDetails['gallery_attachment']) > 0 ){
														for ($i=0; $i<count($galleryDetails['gallery_attachment']); $i++) {
															@$file_ext = strtolower(end(explode('.', $galleryDetails['gallery_attachment'][$i]['attachment'])));
															$exts = array("jpeg", "jpg", "png");
															if (in_array($file_ext, $exts) === true) {
																$singleImage = url('/').$galleryDetails['gallery_attachment'][$i]['attachment'];
															} else {
																$singleImage = url('/').'/assets/images/document.png';
															}
													?>
															<div class="close-icon-button" id="{{ encrypt_decrypt('encrypt', $galleryDetails['gallery_attachment'][$i]['id']) }}" >
																<a target="_blank" href="{{ url('/').$galleryDetails['gallery_attachment'][$i]['attachment'] }}" title="View File: {{ $galleryDetails['gallery_attachment'][$i]['attachment'] }}">
																	<img height="100px" width="100px" style="margin-left: 12px;" src="<?php echo $singleImage; ?>">
																</a>
																<span id="closeImg">
																	@php $gallery_id = encrypt_decrypt('encrypt', $galleryDetails['gallery_attachment'][$i]['id']); @endphp
																	<a style="color: red;" href="javascript:void('0');" onclick="confirm_gal_delete('{{ $gallery_id }}')" id="{{ $gallery_id }}"><img height="20px" width="20px" src="{{ url('/') }}/assets/images/admin/delete.png" /></a>
																</span>
															</div>
													<?php
														}
													}
												?>
												</div>
												<div id="gallery-photos-parent"></div>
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
												<button class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">{{ ( ( Request::segment(3)=='edit' ) ? 'Update' : 'Save' ) }}</button>
												<a href="{{ url('admin/galleries/list') }}" title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
		window.editTagsVal = "<?php echo ( ( isset($galleryDetails) && $galleryDetails['tag_id'] ) ? $galleryDetails['tag_id'] : '' ); ?>";
	</script>
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
	<!--script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/ckeditor.js') }}"></!--script>
	<script-- src="{{ URL::asset('assets/js/backend/laravel-ckeditor/adapters/jquery.js') }}"></script-->
    <script src="{{ URL::asset('assets/js/backend/plugins/tinymce/tinymce.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/build-sc_fdp.min.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/sc_fdp.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/module_file_validate/_gallery_file_validate.js') }}" type="text/javascript"></script>
	<script>
		var reqSegm = '{{ Request::segment(2) }}'; var dm = '{{ url("/") }}';
		//CKEDITOR.replace( 'galdescription' );
        tinymce.init({
            selector: 'textarea#galdescription',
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

                    fetch('/admin/galleries/tmce-upload-image', {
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
		$('#tag_id').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Tags', selectAll: true });
		$('#event_date').datepicker({ dateFormat: 'dd-mm-yy' });
	</script>
@endpush
