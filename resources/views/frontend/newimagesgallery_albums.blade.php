@php $lattestimg = getGallerylattestimage(); @endphp
<div class="row paddingrow">
<h3 class="mt-0 mb-3 home-h3">New Images</h3>
			
			<?php  // dd($lattestimg['0']->gallery_id); ?>
			
			@if ( isset($lattestimg) )
			@php $encrypted_id = encrypt_decrypt('encrypt', $lattestimg['0']->gallery_id) @endphp
			<?php //dd($encrypted_id); ?>
			
			@foreach($lattestimg->take(9) as $v)
			
			<?php $imgthmb = $v->attachment;  ?>	
			
				
				<div class="col-md-4" id="gallery">
					<a class="thumbnail fancybox" href="{{ url('/gallery/single-gallery') }}/{{$encrypted_id}}">
					<img class="img-responsive imghight" alt="" src="{{ url('/') }}{{$imgthmb}}" /></a>
				</div>
			<?php	/*<div class="col-md-4" id="gallery">
					<a class="thumbnail fancybox" rel="ligthbox{{$v->gallery_id}}" data-fancybox="images{{$v->gallery_id}}" href="{{$imgthmb}}">
					<img class="img-responsive " style="height: 160px;" alt="" src="{{ url('/') }}{{$imgthmb}}" /></a>
					
				</div>*/ ?>
					
			
		
			@endforeach
		
			
			@endif
		
            </div>
			
