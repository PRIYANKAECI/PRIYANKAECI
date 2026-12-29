@extends('admin_layout.master', ['pageSlug' => 'add-resource'])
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
					<a href="{{url('admin/resources/list')}}">All Resources</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-resource') ? 'Add' : 'Update') }} Resource </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(3)=='add-resource') ? 'Add' : 'Update') }} Resource</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0 !important;font-size: 11px !important;color: #000 !important;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle !important;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					@if ( Request::segment(3)=='edit' )
					<form action="{{ url('admin/resources/update-resource/').'/'.( ( isset($resourceDetails) && $resourceDetails['id'] ) ? encrypt_decrypt('encrypt', $resourceDetails['id']) : '' ) }}" name="resourceeForm" method="POST" class="add-resource" id="resourceeForm" enctype="multipart/form-data" style="margin-top: 65px;">
					@else
					<form action="post-resource" method="POST" class="add-resource" name="resourceeForm" id="resourceeForm" enctype='multipart/form-data' style="margin-top: 55px;">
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
											<label for="resource_type_id" class="col-sm-3 col-form-label">Resource Type<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<select class="form-control" id="resourceTypeID" name="resource_type_id" onChange="onResourceTypeChange()">
													<option value="">Select Resource Type</option>
													@if ( $resources && count( $resources ) > 0 )
														@foreach ( $resources as $k => $v )
															<option @if ( isset($resourceDetails) && $resourceDetails['resource_type_id'] == $v['id'] ) {{'selected=selected'}} @elseif( old('resource_type_id') && old('resource_type_id') == $v['id'] ) {{'selected=selected'}} @else {{''}} @endif value="{{ $v['id'] }}">{{ $v['title'] }}</option>
														@endforeach
													@endif
												</select>
												<span class="error"> <?php echo $errors->first('resource_type_id'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="election_calendar" style="display:none;">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="election_calendar" class="col-sm-3 col-form-label">Election Calendar Type</label>
											<div class="col-sm-9">
												<select class="form-control" id="electionCalendarTypeID" name="election_calendar">
													<option value="">Select Election Calendar Type</option>
													<option value="1" @if ( isset($resourceDetails) && $resourceDetails['election_calendar'] == 1 ) {{'selected=selected'}} @elseif( old('election_calendar') && old('election_calendar') == 1 ) {{'selected=selected'}} @else {{''}} @endif>India Election Calendar</option>
													<option value="2" @if ( isset($resourceDetails) && $resourceDetails['election_calendar'] == 2 ) {{'selected=selected'}} @elseif( old('election_calendar') && old('election_calendar') == 2 ) {{'selected=selected'}} @else {{''}} @endif>World Election Calendar </option>
												</select>
												<span class="error"> <?php echo $errors->first('election_calendar'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="sub_categories" style="display:none;">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="resource_type_sub_cat_id" class="col-sm-3 col-form-label">Sub Categories</label>
											<div class="col-sm-9">
												<select class="form-control" id="resourceTypeSubCatID" name="resource_type_sub_cat_id">
													<option value="">Select Sub Category</option>
												</select>
												<span class="error"> <?php echo $errors->first('resource_type_sub_cat_id'); ?></span>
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
											<label for="title" class="col-sm-3 col-form-label">Title<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="title" id="title" placeholder="Title" value="{{ ( (isset($resourceDetails) && $resourceDetails['title']!='') ? $resourceDetails['title'] : old('title') ) }}">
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
												<textarea id="description" name="description">@if( isset($resourceDetails) && $resourceDetails['description']!='' ) {{ $resourceDetails['description'] }} @else ( old('description') ) {{ old('description') }} @endif</textarea>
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

							<div class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="short_description" class="col-sm-3 col-form-label">Short Description</label>
											<div class="col-sm-9">
												<textarea id="short_description" name="short_description" style="height:75px !important;" class="form-control" placeholder="Short Description">@if( isset($resourceDetails) && $resourceDetails['short_description']!='' ) {{ $resourceDetails['short_description'] }} @else ( old('short_description') ) {{ old('short_description') }} @endif</textarea>
												<span class="error"> <?php echo $errors->first('short_description'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="publicationDate">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="publication_date" class="col-sm-3 col-form-label">Publication Date<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="publication_date" value="{{ ( (isset($resourceDetails) && $resourceDetails['publication_date']!='') ? $resourceDetails['publication_date'] : old('publication_date') ) }}" id="publication_date" placeholder="Publication Date">
												<span class="error"> <?php echo $errors->first('publication_date'); ?></span>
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
											<div class="col-sm-9">
												<select name="tag_id[]" class="form-control multiple_tags" id="tag_id" multiple>
													@if( count($tags) > 0 )
														@foreach( $tags as $i => $v )
															<option value="{{ $v['id'] }}" {{ ( ( isset($resourceDetails['tag_id']) && in_array($v['id'], explode(',',$resourceDetails['tag_id'])) ) ? 'selected=selected' : '' ) }} >{{ $v['title'] }}</option>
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

							<div class="col-12 nextRw" id="authorF">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="author" class="col-sm-3 col-form-label">Author</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="author" value="{{ ( (isset($resourceDetails) && $resourceDetails['author']!='') ? $resourceDetails['author'] : old('author') ) }}" id="author" placeholder="Author">
												<span class="error"> <?php echo $errors->first('author'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="url">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="url" class="col-sm-3 col-form-label">URL</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="url" value="{{ ( (isset($resourceDetails) && $resourceDetails['url']!='') ? $resourceDetails['url'] : old('url') ) }}" id="url" placeholder="URL">
												<span class="error"> <?php echo $errors->first('url'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div id="attachDocument" class="col-12 nextRw">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-row row">
											<label for="attachment" class="col-sm-3 col-form-label">Attach Document</label>
											<div class="col-sm-9">
												<div class="custom-file">
													<input type="file" class="custom-file-input form-control" name="attachments[]" id="attachment" placeholder="" accept="application/pdf,application/vnd.ms-powerpoint, application/vnd.openxmlformats-officedocument.presentationml.slideshow, application/vnd.openxmlformats-officedocument.presentationml.presentation,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" multiple="multiple" />
													<label class="custom-file-label" style="left:0px !important;" for="customFile">Choose Files...</label>
													<p class="mt-2 pt-1" style="font-size: 11px;color: red;">(Max. upto 5 files of upto 20 mb each format: .doc / .docx / .pdf / .ppt / .pptx)</p>
													<input type="hidden" value="{{ ( ( !empty($resourceDetails) && isset($resourceDetails['resource_attachment']) && count($resourceDetails['resource_attachment']) > 0 ) ? count($resourceDetails['resource_attachment']) : 0 ) }}" id="prevAttachmentCount" />
													<p class="doc_attachment_htm" style="font-size:12px;color:red;display:none;">Please upload a file size upto 20 MB and only .doc / .docx / .pdf / .ppt / .pptx format is allowed</p>
													<p class="error"> <?php echo $errors->first('attachments.*'); ?></p>
													<p class="error"> <?php echo $errors->first('attachments'); ?></p>
													@if(Session::has('image_error')) <p class="error"><em> {!! session('image_error') !!}</em></p> @endif
													<p class="docerror error"></p>
                                                    <div class="error error-message mb-0 mt-0" id="errorMessage"></div>
                                                    @if(Session::has('file_malicious_error'))
                                                        <span class="error">{!! session('file_malicious_error') !!}</span>
                                                    @endif
												</div>
												<?php
													if ( !empty($resourceDetails) && isset($resourceDetails['resource_attachment']) && count($resourceDetails['resource_attachment']) > 0 ){ ?>
														<div class="row" style="margin-top: 20px;margin-left:0px;">
														<?php
															for ($i=0; $i<count($resourceDetails['resource_attachment']); $i++) {
																@$file_ext = strtolower(end(explode('.', $resourceDetails['resource_attachment'][$i]['attachment'])));
																$exts = array("jpeg", "jpg", "png");
																if (in_array($file_ext, $exts) === true) {
																	$singleImage = $resourceDetails['resource_attachment'][$i]['attachment'];
																} else {
																	$singleImage = url("assets/images/document.png");
																}
														?>
															<div class="close-icon-button" id="res-div-{{ $resourceDetails['resource_attachment'][$i]['id'] }}" >
																<a target="_blank" href="{{url('/')}}{{ $resourceDetails['resource_attachment'][$i]['attachment'] }}" title="View File: {{ $resourceDetails['resource_attachment'][$i]['attachment'] }}">
																	<img height="50px" width="50px" style="margin-left: 12px;" src="<?php echo $singleImage; ?>">
																</a>
																<span id="closeImg" style="left:-25px;top:-20px;">
																	<a style="color: red;" href="javascript:void('0');" onclick="resource_delete('{{ $resourceDetails['resource_attachment'][$i]['id'] }}')" id="aresource-{{ $resourceDetails['resource_attachment'][$i]['id'] }}"><img src="{{ url('/') }}/assets/images/admin/delete.png" style="width: 18px;" title="Delete Image" /></a>
																</span>
															</div>
														<?php
															}
														?>
													</div>
												<?php
													}
												?>
												<div id="resource-parent" class="ml-0"></div>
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
											<label for="display_image" class="col-sm-3 col-form-label">Display Image</label>
											<div class="col-sm-9">
												<input type="file" class="custom-file-input form-control" name="display_image" id="display_image" accept="image/x-png,image/jpg,image/jpeg" placeholder="" onchange="readResDisplayImageURL(this);" />
												<label class="custom-file-label" for="customFile">Choose File...</label>
												<p class="error mt-2"> <?php echo $errors->first('display_image'); ?></p>
												<p class="disimgerror error"></p>
											</div>
											<p class="image_htm mt-1" style="margin-left: 225px;">
												@if ( isset($resourceDetails) && $resourceDetails['display_image'] )
													<img style="height:100px; width:140px;" src="{{ url('/') }}/uploads/resource_attachments/display_images/{{$resourceDetails['display_image']}}" alt="Display Image" />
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
												<a href="{{ url('admin/resources/list') }}" title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
	<!--script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/ckeditor.js') }}"></!--script>
	<script-- src="{{ URL::asset('assets/js/backend/laravel-ckeditor/adapters/jquery.js') }}"></script-->
    <script src="{{ URL::asset('assets/js/backend/plugins/tinymce/tinymce.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/build-sc_fdp.min.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/sc_fdp.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/js/backend/module_file_validate/_resource_file_validate.js') }}" type="text/javascript"></script>
	<script>
		var reqSegm = '{{ Request::segment(2) }}'; var dm = '{{ url("/") }}';
		var rssc = "{{ ( ( isset($resourceDetails) && $resourceDetails['resource_type_sub_cat_id'] && $resourceDetails['resource_type_sub_cat_id']!='' ) ? $resourceDetails['resource_type_sub_cat_id'] : '' ) }}";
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

                        fetch('/admin/resources/tmce-upload-image', {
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
		$('#start_date, #end_date, #publication_date').datepicker({ dateFormat: 'dd-mm-yy', changeYear:true, changeMonth: true });
	</script>
@endpush
