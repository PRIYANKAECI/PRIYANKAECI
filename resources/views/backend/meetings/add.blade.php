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
					<a href="{{ url('admin/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{url('admin/meetings/list')}}">All Meeting</a>
				</li>
				<li class="breadcrumb-item active">{{ ( (Request::segment(2)=='add-meeting') ? 'Add' : 'Update') }} Meeting </li>
			</ol>
			<div class="card">
				<div class="p-3 border-bottom bg-light">
					<h4 class="card-title mb-0" style="font-size:18px;">{{ ( (Request::segment(2)=='add-meeting') ? 'Add' : 'Update') }} Meeting</h4>
				</div>
				<div class="card-body">
					<p class="text-right" style="margin-bottom: 0;font-size: 11px;color:#000;">All fields marked with <font color="#B70000" size="3" style="vertical-align:middle;" face="Verdana, Arial, Helvetica, sans-serif">*</font> are mandatory</p>
			@if ( Request::segment('3')=='get-edit-meeting' )
			<form action="{{ url('admin/meetings/post-edit-meeting/').'/'.( ( isset($mDetails) && $mDetails['encrypted_id'] ) ? $mDetails['encrypted_id'] : '' ) }}" name="meetingform" method="POST" class="add-data" id="meetingform" enctype="multipart/form-data">
    @else
	<form action="{{ url('admin/meetings/post-meeting') }}" method="POST" class="add-data" name="meetingform" id="meetingform" enctype='multipart/form-data'>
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
			              <input id="name" type="text" class="form-control input-group-prepend" name="name" value="{{ ((isset($mDetails) && $mDetails['title']!='' ) ? $mDetails['title'] : old('name') ) }}" placeholder="Meeting Title" autocomplete="off" />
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
			<label for="dom" class="col-sm-3 col-form-label ">Date of Meeting<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
			<input type="text" class="form-control input-group-prepend" name="dom" id="dom" placeholder="Select Date" value="{{ ( (isset($mDetails) && $mDetails['date']!='') ? $mDetails['date'] : old('dom') ) }}" autocomplete="off">
			<span class="error"> <?php echo $errors->first('dom'); ?></span>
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
			<label for="place" class="col-sm-3 col-form-label ">Place<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
			<input id="place" type="text" class="form-control" name="place" value="{{ ( (isset($mDetails) && $mDetails['place']!='') ? $mDetails['place'] : old('place') ) }}" placeholder="Place Of Meeting" autofocus autocomplete="off" />
			<span class="error"> <?php echo $errors->first('place'); ?></span>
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
			<label for="excerpt" class="col-sm-3 col-form-label ">Excerpt<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
			<textarea class="form-control"  style="resize:none;height:50px;" id="excerpt" placeholder="Short description here..." name="excerpt">{{ ( (isset($mDetails) && $mDetails['excerpt']!='') ? $mDetails['excerpt'] : old('excerpt') ) }}</textarea>
			<span class="error"> <?php echo $errors->first('excerpt'); ?></span>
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
			<label for="page_content" class="col-sm-3 col-form-label ">Content<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
			<textarea  id="page_content" placeholder="Enter Page Content here..." name="page_content">{{ ( (isset($mDetails) && $mDetails['content']!='') ? $mDetails['content'] : old('page_content') ) }}</textarea>
			<span class="error"> <?php echo $errors->first('page_content'); ?></span>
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
			<label for="type" class="col-sm-3 col-form-label ">Type<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
			<div class="col-sm-9">
				<select name="type" id="type" class="form-control">
					<option value="">-- Select Type--</option>
					<option value="1" {{ ( (isset($mDetails) && $mDetails['type']==1) ? 'selected=selected' : '' ) }}>Meeting</option>
					<option value="2" {{ ( (isset($mDetails) && $mDetails['type']==2) ? 'selected=selected' : '' ) }}>Article</option>
				</select>
			<span class="error"> <?php echo $errors->first('type'); ?></span>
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
									<option value="{{ $v['id'] }}" {{ ( ( isset($mDetails['tags']) && in_array($v['id'], explode(',',$mDetails['tags'])) ) ? 'selected=selected' : '' ) }} >{{ $v['title'] }}</option>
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
		<label for="published_date" class="col-sm-3 col-form-label ">Published Date<font color="#B70000" size="3" face="Verdana, Arial, Helvetica, sans-serif">*</font></label>
		<div class="col-sm-9">
		<input type="text" class="form-control" name="published_date" id="published_date" placeholder="Select Date"  value="{{ ( (isset($mDetails) && $mDetails['m_published_date']!='') ? $mDetails['m_published_date'] : old('published_date') ) }}" autocomplete="off">
		<span class="error"> <?php echo $errors->first('published_date'); ?></span>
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
			<label for="image" class="col-sm-3 col-form-label ">Meeting Image</label>
			<div class="col-sm-9">
				<div class="custom-file">

				<input type="file" class="custom-file-input form-control" accept="image/x-png,image/gif,image/jpeg" name="image" id="image" placeholder="file"  />
				<label class="custom-file-label" style="left:0px !important;" for="customFile">Choose Files...</label>

			</div>
				<div class="row" style="margin-top: 20px;">
					<p class="profile_pic_htm" style="margin-left: 2px;">
						@if ( isset($mDetails) && $mDetails['front_image_url'] )
						@php $path = url('/').'/uploads/meeting-images/'.$mDetails['front_image_url']; @endphp
							<img style="height:150px; width:200px;" src="{{$path}}" alt="Image" />
						@endif
					</p>
				</div>
			</div>
		</div>
		</div>
		<div class="col-1"></div>
		</div>
		</div>
		@php /*
		<div class="col-12 nextRw" id="containernew">
			<div class="form-row">
				<div class="col-1"></div>
				<div class="col-10">
			<div class="form-group row">
				<div>
					<label for="name">Links of page(if any)</label>
				</div>
				<table id="myTable" style="border: 1px solid black">
					<tr>
						<td>
							<input type="text" name="lname[]" id="lname" class="fname" placeholder="Enter Name"/>
						</td>
						<td>
							<input type="text" name="lcontent[]" id="lcontent" class="name" placeholder="Enter Content"/>
						</td>
						<td>
							<input type="file" name="lfile[]" id="lfile" class="custom-file-input" placeholder="select file"/>
						</td>
						<td>
							<input type="button" value="Delete" />
						</td>
					</tr>


				</table>
				<p>
					<input type="button" value="Add row">
				</p>
			</div>
			<div class="col-1"></div>
		</div>
		*/ @endphp

	<div class="col-12 nextRw" id="btn-sec">
		<div class="form-row">
			<div class="col-1"></div>
			<div class="col-10 mb-4 mt-2">
				<div class="form-row row">
					<div class="col-sm-3"></div>
					<div class="col-sm-9 text-right">
			<button class="btn btn-success btn-rounded btn-fw btn-lg btn-prim" id="submitUpdateProfile">Save</button>
			<a href="{{ url('admin/list') }}"  title="Cancel" class="btn btn-warning btn-prim btn-rounded btn-fw btn-lg">Cancel</a>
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
<script>
	window.oldTag = "<?php echo ( ( old('tag_id') && old('tag_id')!='' ) ? implode(',', old('tag_id')) : '' ); ?>";
	window.editTagsVal = "<?php echo ( ( isset($galleryDetails) && $galleryDetails['tag_id'] ) ? $galleryDetails['tag_id'] : '' ); ?>";
</script>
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
			//CKEDITOR.replace( 'page_content' );
            tinymce.init({
                selector: 'textarea#page_content',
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

                        fetch('/admin/meetings/tmce-upload-image', {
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
		</script>

		<script>
			var reqSegm = '{{ Request::segment(2) }}';
			$('#tag_id').SumoSelect({ search: true, searchText: 'Search ...', placeholder: 'Select Tags', selectAll: true });

		</script>
@endpush





