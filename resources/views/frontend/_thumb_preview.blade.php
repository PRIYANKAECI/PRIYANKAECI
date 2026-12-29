<div class="row thumb-row mb-3 mt-3">
    <div id="owl-thumbpreviews" class="owl-carousel owl-theme">
        @if ( $resourceDetail['resource_preview_thumb'] && isset($resourceDetail['resource_preview_thumb']) && count($resourceDetail['resource_preview_thumb']) > 0 )
            @foreach( $resourceDetail['resource_preview_thumb'] as $k => $v )
                <div class="item">
                    <div class="element element-{{ $v['id'] }}">
                        @php $path = url('/').'/uploads/resource_attachments/thumb_previews/'.$v['thumb']; @endphp
                        <a href="{{ $path }}" data-fancybox="gallery">
                            @if ( isset($v) && $v['thumb'] )
                                <img src="{{ $path }}" class="homegallery">
                            @endif
                        </a>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>