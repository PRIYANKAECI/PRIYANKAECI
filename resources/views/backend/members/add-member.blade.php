@extends('admin_layout.master', ['pageSlug' => 'add-member'])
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
					<a href="{{url('admin/members/list')}}">All Members</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-member') ? 'Add' : 'Update') }} Member </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(2)=='add-member') ? 'Add' : 'Update') }} Member</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0;font-size: 11px;color:#000;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
					@if ( Request::segment(3)=='edit' )
					<form action="{{ url('admin/members/update-member/').'/'.( ( isset($memberDetails) && $memberDetails['id'] ) ? encrypt_decrypt('encrypt', $memberDetails['id']) : '' ) }}" name="memberForm" method="POST" class="add-member" id="memberForm" enctype="multipart/form-data" style="margin-top: 15px;">
					@else
					<form action="post-member" method="POST" class="add-member" name="memberForm" id="memberForm" enctype='multipart/form-data' style="margin-top: 15px;">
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
												<input type="text" class="form-control" name="title" id="title" placeholder="Title" value="{{ ( (isset($memberDetails) && $memberDetails['title']!='') ? $memberDetails['title'] : old('title') ) }}">
												<span class="error"> <?php echo $errors->first('title'); ?></span>
											</div>
										</div>
									</div>
									<div class="col-1"></div>
								</div>
							</div>

							<div class="col-12 nextRw" id="member_description_div">
								<div class="form-row">
									<div class="col-1"></div>
									<div class="col-10">
										<div class="form-group row">
											<label for="description" class="col-sm-3 col-form-label">Description<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<textarea  id="description" name="description" placeholder="Description">@if( isset($memberDetails) && $memberDetails['description']!='' ) {{ $memberDetails['description'] }} @else ( old('description') ) {{ old('description') }} @endif</textarea>
												<span class="error"> <?php echo $errors->first('description'); ?></span>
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
											<label for="tags" class="col-sm-3 col-form-label">Tags<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9" id="tags_div">
												<select name="tags[]" class="form-control multiple_tags" id="tag_id" multiple>
													@if( count($tags) > 0 )
														@foreach( $tags as $i => $v )
															<option value="{{ $v['id'] }}" {{ ( ( isset($memberDetails['tags']) && in_array($v['id'], explode(',',$memberDetails['tags'])) ) ? 'selected=selected' : '' ) }} >{{ $v['title'] }}</option>
														@endforeach
													@endif
												</select>
												<span class="error"> <?php echo $errors->first('tags'); ?></span>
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
											<label for="thumbnail" class="col-sm-3 col-form-label">Thumbnail<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
											<div class="col-sm-9">
												<input type="file" class="custom-file-input form-control" name="thumbnail" id="thumbnail" placeholder="" onchange="readMemberThumbnailURL(this);" />
												<label class="custom-file-label" for="customFile">Choose File...</label>
												<p class="member_thumb_htm" style="margin-top: 15px;">
													@if ( isset($memberDetails) && isset($memberDetails['member_attachment']) && $memberDetails['member_attachment'][0]['attachment'] )
														<img style="height:160px; width:250px;" src="{{ url('/') }}{{ $memberDetails['member_attachment'][0]['attachment'] }}" alt="Thumbnail" />
													@endif
												</p>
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
												<button class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">{{ ( ( Request::segment(3)=='edit' ) ? 'Update' : 'Save' ) }}</button>
												<a href="{{ url('admin/members/list') }}" title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
		window.oldTag = "<?php echo ( ( old('tags') && old('tags')!='' ) ? implode(',', old('tags')) : '' ); ?>";
		window.editTagsVal = "<?php echo ( ( isset($memberDetails) && $memberDetails['tags'] ) ? $memberDetails['tags'] : '' ); ?>";
	</script>
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/plugins/jquery.sparkline.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/ckeditor.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/laravel-ckeditor/adapters/jquery.js') }}"></script>
	<script src="{{ URL::asset('assets/js/common/multiple-select-1.5.2.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/backend/backend_script.js') }}"></script>
	<script>
		var reqSegm = '{{ Request::segment(2) }}';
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

                        fetch('/admin/members/tmce-upload-image', {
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
	</script>
@endpush
