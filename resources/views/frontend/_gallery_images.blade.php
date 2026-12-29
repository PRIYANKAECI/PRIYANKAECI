<div id="owl-galleryimages" class="owl-carousel owl-theme">
    @if ( $galleryImages && isset($galleryImages) )
        @foreach( $galleryImages['gallery_attachment']->take(8) as $k => $v )
            <div class="item">
                <div class="element element-{{ $v['id'] }}">
                    <a href="{{ url('/') }}/gallery/single-gallery/{{ encrypt_decrypt('encrypt', $v['gallery_id']) }}">
                        <img src="{{ url('/') }}{{ $v['attachment'] }}" class="homegallery">
                    </a>
                </div>
                <p class="gallery-title text-center">
                    <a href="{{ url('/') }}/gallery/single-gallery/{{ encrypt_decrypt('encrypt', $v['gallery_id']) }}">
                        {{ \Illuminate\Support\Str::limit($galleryImages['title'], 25, $end='...') }}<br/>                        
                    </a>
                </p>
            </div>
        @endforeach
    @endif
</div>