	<div class="swiper-container">
		<div class="swiper-wrapper">
			@if ( isset($sliderImages) && count($sliderImages) > 0 )
			@foreach( $sliderImages as $k => $v )
			@php $path = url('/').'/'.$v['path']; @endphp
			<div class="swiper-slide" style="background-image: url('{{ $path }}');">
				<div class="swiper-slide-caption">
					<h2>{{ $v['title'] }}</h2>
					<p>{!! $v['description'] !!}</p>
				</div>

			</div>
			@endforeach
			@endif
		</div>
		<div class="swiper-button-next"></div>
		<div class="swiper-button-prev"></div>
		<div class="swiper-pagination"></div>
	</div>
