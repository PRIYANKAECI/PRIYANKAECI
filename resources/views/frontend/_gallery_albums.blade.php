<div class="row albumspadding">
<h3 class="mt-0 mb-3 home-h3">Latest Gallery Albums</h3>
			
			<?php  // dd($lattestimg['0']['gallery_attachment']['0']['attachment']); ?>
			
			@if ( isset($lattestimg) )
			
			<?php $np=0; ?>
			
			@foreach($lattestimg->take(3) as $v)
			
			@php $encrypted_id = encrypt_decrypt('encrypt', $v['gallery_attachment']['0']['gallery_id']) @endphp
			<?php $imgthmb = $v['gallery_attachment']['0']['attachment'];  ?>
			
				
				<div class="col-md-4 gallery-albm">
					<a class="thumbnail fancybox" href="{{ url('/gallery/single-gallery') }}/{{$encrypted_id}}">
					<img class="img-responsive albumimghigh" alt="" src="{{ url('/') }}{{$imgthmb}}" /></a>
					<h5><a class="" href="{{ url('/gallery/single-gallery') }}/{{$encrypted_id}}">{{$v->title}}</h5></a>
					
					<p>{!! limit_string(strip_tags($v['description']), '98') !!}</p>
				</div>
				
					
				<?php $np++; ?>
		
			@endforeach
		
			
			@endif
		
            </div>
			
