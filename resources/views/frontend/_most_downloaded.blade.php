<h3 class="mt-4 mb-0 home-h3">Most Downloaded</h3>
<div id="owl-mostdownloaded" class="owl-carousel owl-theme">
    @if ( $most_downloaded && isset($most_downloaded) )
        @foreach( $most_downloaded as $k => $v )
            <div class="item">
                <div class="element element-{{ $v['id'] }}">
                    <a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}">
                        @if ( isset($v) && $v['display_image'] )
                            @php $path = url('/').'/uploads/resource_attachments/display_images/'.$v['display_image']; @endphp
                            <img src="{{ $path }}" class="homegallery">
                        @else
                            @php $path = url('/').'/assets/images/about/history-logo.jpg'; @endphp
                            <img src="{{ $path }}" class="homegallery">
                        @endif
                    </a>
                </div>
                <p class="gallery-title text-center">
                    <a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}">
                        {{ \Illuminate\Support\Str::limit($v['title'], 15, $end='...') }}
                    </a>
                    <span class="span1"><i class="fa fa-arrow-circle-down" aria-hidden="true"></i> {{ $v['no_of_downloads'] }}</span>
                    <span class="span2 article type badge badge-info">{{ getCategoryNameByID($v['resource_type_id']) }}</span>
                </p>
            </div>
        @endforeach
    @endif
</div>