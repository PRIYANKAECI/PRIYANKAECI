@php $newsticker = newsticker(); @endphp
<div class="container">
	<section class="newstickersection">
		<div class="row">
			<div class="col-md-2">
				<div class="tickerstyle">
					<i class="fa fa-newspaper-o" aria-hidden="true"></i> News Ticker
				</div>
			</div>
			<div class="col-md-10">
				<div class="marqueeticker">
					<marquee class="marq" direction="left" loop="" id="newsTickerMarq">
						<a href="{{ url('/detail') }}/eGZRbTVTM25VNEg5ZDRJVEtMWFJCZz09"><span style="color: #173b60;font-weight: 500;">{{ $newsticker->content }}</a></span>
					</marquee>
				</div>
			</div>
		</div>
	</section>
</div>
<script>
    $('#newsTickerMarq').on('mouseover', function(){
        this.stop();
    });

    $('#newsTickerMarq').on('mouseout', function(){
        this.start();
    });
</script>
