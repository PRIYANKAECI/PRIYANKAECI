<h3 class="mt-0 mb-0 home-h3">Latest Publications</h3>
<div class="row mb-4" id="latest-publications">
    @if ( isset($publications) && count($publications) > 0 )
    @foreach($publications as $k => $v)
    <div class="col-md-4 {{ ( ( $k <= 2 ) ) ? 'border-class' : '' }}">
        @php $encrypted_id = encrypt_decrypt('encrypt', $v['id']); $path = url('/').'/uploads/resource_attachments/display_images/'.$v['display_image']; @endphp
        <div class="card mt-4 mb-4">
            <a href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}" title="Publication">
                <div class="bg-image" style="background-image: url('{{ $path }}');"></div>
                <div class="card-body">
                    <h5 class="card-title mb-0 mt-0">
                        <a class="" href="{{ url('/') }}/detail/{{ encrypt_decrypt('encrypt', $v['id'])}}">{{$v->title}}</a>
                    </h5>
                    <p class="mb-0 mt-3 text-left">{!! limit_string($v['short_description'], '160') !!}</p>
                </div>
            </a>
            <p class="mb-0">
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