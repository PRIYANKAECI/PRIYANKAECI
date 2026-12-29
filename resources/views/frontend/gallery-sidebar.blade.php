@php $lattestimg = getGallerylattestimage(); @endphp
<style>
</style>
	
	<h3 class="lefth3">Latest</h3>
			
			<?php   //dd($lattestimg); ?>
			<?php $np=0;?>
			@if ( isset($lattestimg) )
			
			@foreach($lattestimg->take(5) as $v)
			
			<?php $imgthmb = $v->attachment;  ?>			
			
		<div class='' id="gallery">
			
			<a class="thumbnail fancybox"  rel="ligthbox{{$v->gallery_id}}" data-fancybox="images{{$v->gallery_id}}" href="{{ url('/') }}{{$imgthmb}}">

				<img class="img-responsive " alt="" src="{{ url('/') }}{{$imgthmb}}" />
				
			</a>			
		<p class="smailtitle"><a href="{{ url('gallery/single-gallery/')}}/{{ encrypt_decrypt('encrypt', $v->gallery_id) }}">{{Str::limit($v->title, 40)}}</a></p>
		
		</div>
			@endforeach
			<?php $np++; ?>
			@endif
		
	
			
