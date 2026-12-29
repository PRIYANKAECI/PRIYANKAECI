<h3 class="mt-0 mb-0 home-h3">Latest Articles</h3>
<div class="row mb-4" id="latest-articles">
    @if ( isset($articles) && count($articles) > 0 )
        @foreach($articles as $k => $v)
            <div class="{{ ( ( $k <= 0 ) ) ? 'col-md-8' : 'col-md-4' }}">
                @php $encrypted_id = encrypt_decrypt('encrypt', $v['id']); $path = url('/').'/uploads/resource_attachments/display_images/'.$v['display_image']; @endphp
                <div class="card mt-4 mb-4">
                    <a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="Articles">
                        <div class="bg-image" style="background-image: url('{{ $path }}');"></div>
                        <div class="card-body">
                            <h5 class="card-title mb-0 mt-0" style="font-size: 19px;font-weight: 500;">
                            <a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" class="card-a-title">{{$v->title}}</a>
                            </h5>
                            <p class="mb-0 pt-2 text-left">{!! limit_string($v['short_description'], '500') !!}</p>
                        </div>
                    </a>
                    <p class="mb-0 main-desc">
                        <img class="" src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" /> 
                        <span>
                            ECI&nbsp;&nbsp;|&nbsp;&nbsp;
                            {{ date('M d, Y', strtotime($v['publication_date'])) }}&nbsp;&nbsp;|&nbsp;&nbsp;
                            <small>{{ getCategoryNameByID($v['resource_type_id']) }}</small>
                        </span>
                    </p>
                </div>
            </div>
        @endforeach
    @endif
</div>