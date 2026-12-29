<div class="iaw_right_sidebar">
    <div class="card text-center">
        <h3 class="text-center mt-0 mb-0 p-3">Categories</h3>
        <div class="card-body text-center p-0">
            @if ( isset( $resource_types ) && !empty( $resource_types ) )
                @foreach ( $resource_types as $k => $v )
                    @if ( $v['id'] == 7 )
                        <h5 class="card-title mb-0 mt-0 p-3 card-title1">
                    @else
                        <h5 class="card-title mb-0 mt-0 p-3 card-title2">
                    @endif
                        <a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', $v['id']) }}" title="{{ $v['title'] }}" class="">
                            <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;{{ $v['title'] }}
                        </a>
                        <span class="pull-right iwaSpan">
                            {{ $v['resources_count'] }}
                        </span>
                    </h5>
                    @if ( isset($v['resource_type_sub_categories']) && count( $v['resource_type_sub_categories'] ) > 0 )
                        <div class="text-left sub_cataegories_div">
                            @foreach ( $v['resource_type_sub_categories'] as $i => $j )
                                <h6 class="mt-0 mb-2 text-left" style="text-align: left;font-size: 12px;">
                                    <a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', $v['id']) }}/{{ encrypt_decrypt('encrypt', $j['id']) }}" title="{{ $j['title'] }}">{{ $j['title'] }}</a>
                                    <span class="pull-right" style="font-size: 12px;font-weight: 400;color: #000;">
                                        {{ $j['resources_sub_count'] }}
                                    </span>
                                </h6>
                            @endforeach
                        </div> 
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</div>