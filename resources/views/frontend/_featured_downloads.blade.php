<h3 class="mt-0 mb-0 home-h3">Featured Downloads</h3>
<div id="owl-featured" class="owl-carousel owl-theme">
	@if ( $featured_resources && isset($featured_resources) )
        @foreach( $featured_resources as $k => $v )
			<div class="item">
				<div class="row">
					<div class="col-md-2 article_image">
						@if ( isset($v) && $v['display_image'] )
							<img src="{{ url('/') }}/uploads/resource_attachments/display_images/{{ $v['display_image'] }}" class="img1" alt="Thumbnail" />
						@else
							<img class="img-responsive img2" src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" alt="prewiew">
						@endif
						<span class="article type badge badge-info">{{ getCategoryNameByID($v['resource_type_id']) }}</span>
					</div>
					<div class="col-md-10">
						<h5 class="product-name mt-1">
							<a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="{{ $v['title'] }}" class="headng">{{ $v['title'] }}</a>
						</h5>
						<span class="event-icon"> 
							<p class="txt mt-1 mb-0">
								@if ( $v['publication_date'] )
									<i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ date('M j, Y', strtotime($v['publication_date'])); }}</span>&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;
								@endif
								@if ( $v['author'] )
									<i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ $v['author'] }}</span>&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;
								@endif
								@if ( $v['tag_names'] )
									<i class="fa fa-tags" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<span class="txt">{{ $v['tag_names'] }}</span>
								@endif
							</p>
						</span>
						<div class="des mb-3">{!! limit_string(strip_tags($v['description']), '400') !!}</div>
						<a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="Read More" class="btn-cus btn-cus1 ml-2">More Information&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
						@if ( isset( $v['resource_attachment'] ) )
							@if ( count($v['resource_attachment']) == 1 )
								<a href="javascript://" onClick="increaseDownloadCount('{{ encrypt_decrypt('encrypt', $v['id']) }}', '{{ encrypt_decrypt('encrypt', $v['resource_type_id']) }}', '{{ encrypt_decrypt('encrypt', $v['resource_attachment'][0]['id']) }}');" title="Read More" class="rdmr-btn btn-cus mr-3 homegallery" download>Download&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
							@else
								<a href="javascript://" onClick="viewFilesDeatailPage('{{ encrypt_decrypt('encrypt', $v['id']) }}', 'filesDownloadModal')" title="Read More" class="rdmr-btn btn-cus mr-3 homegallery">Download&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
							@endif
						@else 
							<a href="javascript://" title="Read More" class="rdmr-btn btn-cus mr-3 homegallery">Download&nbsp;&nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></a>
						@endif
					</div>
				</div>
			</div>
		@endforeach
    @endif
</div>