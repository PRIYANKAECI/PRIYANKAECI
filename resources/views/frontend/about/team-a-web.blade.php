@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
@endpush
@section('content')
<div id="colorlib-doctor" style="background-color: #ffffff;">
    <div class="service_area">
        @include('frontend.common-slider')
    </div>
    @include('frontend.news-ticker')
    <div class="container" id="teamaweb-about2">
        <div class="row row1">
            <div class="col-sm-12 breadcrumbs">
                <ol class="breadcrumb breadcrumb-2new">
                    <li class="breadcrumb-item"><a title="Go to Hoem" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a title="Go to About" href="{{ url('about/team-a-web') }}">About</a></li>
                    <li class="breadcrumb-item"><a href="javascript://">Team A-Web</a></li>
                </ol>
            </div>
        </div>
        <div class="row animate-box">
            <div class="col-md-12  text-center colorlib-heading">
                <h2 class="subtitle fancy mb-4"><span>Team A-Web</span></h2>
            </div>
        </div>
        <div class="row mb-3" id="taw_row">
            <div class="col-md-9 pull-left" style="font-size:14px;text-align:left;">
                <div class="row taw_row_main pt-0">
                    <div class="col-md-3">
                        <img src="{{ URL::asset('assets/images/about/Mosotho-Moepya.jpg') }}" title="Mosotho-Moepya" alt="Mosotho-Moepya" />
                    </div>
                    <div class="col-md-9 pt-5">
                        <h4 class="mb-0 mt-1"><b>Chairperson</b> of the Association of World Election Bodies</h4>
                        <h4 class="mt-2 mb-2"><b>Mr Mosotho Moepya</b></h4>
                        <p class="mb-0">Nationality: South Africa</p>
                        <p class="mb-0">Organization: Electoral Commission of (South Africa)</p>
                        <p class="mb-0">Position:Chairperson</p>
                    </div>
                </div>
                <div class="row taw_row_main pt-0">
                    <div class="col-md-3">
                        <img src="{{ URL::asset('assets/images/about/Alexander-Vega-Rocha.png') }}" title="Alexander-Vega-Rocha" alt="Alexander-Vega-Rocha" />
                    </div>
                    <div class="col-md-9 pt-5">
                        <h4 class="mb-0 mt-1"><b>Vice-Chairperson</b> of the Association of World Election Bodies</h4>
                        <h4 class="mt-2 mb-2"><b>Dr Alexander Vega Rocha</b></h4>
                        <p class="mb-0">Nationality: Colombia</p>
                        <p class="mb-0">Organization: National Civil Registry of Colombia (RNEC)</p>
                        <p class="mb-0">Position: National Registrar of Civil Status</p>
                    </div>
                </div>
                <div class="row taw_row_main pt-0">
                    <div class="col-md-3">
                        <img src="{{ URL::asset('assets/images/about/ln-sik-Jang.jpg') }}" title="ln-sik-Jang" alt="ln-sik-Jang" />
                    </div>
                    <div class="col-md-9 pt-5">
                        <h4 class="mb-0 mt-1"><b>Secretary General</b> of the Association of World Election Bodies</b></h4>
                        <h4 class="mt-2 mb-2"><b>Dr In-sik Jang</b></h4>
                        <p class="mb-0">Nationality: Republic of Korea</p>
                        <p class="mb-0">Organization: Association of World Election Bodies (A-WEB)</p>
                        <p class="mb-0">Position: Secretary General</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 pl-2">
                <div class="iaw_right_sidebar">
                    <div class="card text-center">
                        <h3 class="text-center mt-0 mb-0 p-3">WHO WE ARE</h3>
                        <div class="card-body text-center p-0">
                            <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'team-a-web' ) ? 'team-a-web' : '' ) }}">
                                <a href="{{ url('about/team-a-web') }}" title="Team A-Web" class="">
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;Team A-WEB
                                </a>
                            </h5>
                            <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'india-a-web' ) ? 'india-a-web' : '' ) }}">
                                <a href="{{ url('about/india-a-web') }}" title="Team A-Web" class="">
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;India A-Web Centre
                                </a>
                            </h5>
                            <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'a-web-organisation' ) ? 'a-web-organisation' : '' ) }}">
                                <a href="{{ url('about/a-web-organisation') }}" title="Team A-Web" class="">
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;A-WEB Organisation
                                </a>
                            </h5>
                            <h5 class="card-title mb-0 mt-0 p-3 {{ ( ( Request::segment('2') == 'history' ) ? 'history' : '' ) }}">
                                <a href="{{ url('about/history') }}" title="History" class="">
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>&nbsp;&nbsp;History
                                </a>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-5 main-gallery">
            <div class="col-md-12 pb-4">
                @include('frontend._gallery_albums')
            </div>
        </div>
    </div>
</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush