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
    <div class="container">
        <div id="indiaaweb-about2">
            <div class="row row1">
                <div class="col-sm-12 breadcrumbs">
                    <ol class="breadcrumb breadcrumb-2new">
                        <li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a title="Go to About" href="{{ url('about/team-a-web') }}">About</a></li>
                        <li class="breadcrumb-item"><a href="javascript://">India A-Web Centre</a></li>
                    </ol>
                </div>
            </div>
            <div class="row animate-box">
                <div class="col-md-12 text-center colorlib-heading">
                    <h2 class="subtitle fancy mb-4"><span>India A-Web Centre</span></h2>
                </div>
            </div>
            <div class="row mb-3 row3">
                <div class="col-md-9 row3a">
                    <div class="text-center img-div">
                        <img src="{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}" title="India A-Web Centre" alt="India A-Web Centre" />
                        <h3 class="text-center mt-3">India A-WEB Centre</h3>
                    </div>
                    <div class="text-left" style="font-size:14px;">
                        <p>The 4th General Assembly of the A-WEB was held on 03 Sept., 2019 wherein Sh. Sunil Arora Hon’ble Chief Election Commissioner of India took over as the Chairperson of A-WEB. </p>
                        <p>This decision of the General Assembly of A-WEB demonstrates leadership of the Election Commission of India among Election Management Bodies of the world</p>
                        <p>The 4th General Assembly of the A-WEB was held on 03 Sept., 2019 wherein Sh. Sunil Arora Hon’ble Chief Election Commissioner of India took over as the Chairperson of A-WEB. </p>
                        <p>This decision of the General Assembly of A-WEB demonstrates leadership of the Election Commission of India among Election Management Bodies of the world</p>
                        <p>The Executive Board of the A-WEB, in its Extraordinary Executive Board Meeting held on 2nd September, 2019, approved the following: </p>
                        <ul class="lst mb-1">
                            <li>Establishing an A-WEB Center in New Delhi; and </li>
                            <li>The appointment of Mr Umesh Sinha, Secretary General, ECI as Senior Adviser for the aforesaid A-WEB Centre. </li>
                        </ul>
                        <p>The Centre will function under the administrative control of the Election Commission of India as its integral part. It will maintain coordination with the A-WEB for its fulfillment of its mandate.</p>
                        <p>The Centre is mandated to take up ‘Documentation, Research and Training’ for A-WEB Members for sharing best practices and capacity building among the members of A-WEB in election management. </p>
                        <p>ECI will provide necessary resources for the A-WEB Centre. </p>
                        <h4 class="">Aims</h4>
                        <p>The India A-WEB Center aims to become a global ‘Knowledge and Resource Center’ for world class ‘Documentation, Research and Training’ in pursuit of supporting free, fair, inclusive, accessible, efficient, transparent and credible elections and strengthening Electoral Democracy.</p>
                        <h4 class="mt-4">Objectives of India A-Web Centre</h4>
                        <ul class="lst mb-1">
                            <li>Documentation of systems and best practices on important themes namely electoral reforms, use of technology, voter education, expenditure management, regulation of media and social media, electoral registration, facilitation for Gender, PwD and senior citizens at the polling station, early voting system, facilities for service electors and overseas electors.</li>
                            <li>Publication of International Magazine, Journal and documents on focused topics</li>
                            <li>Voice international to be magazine of AWEB and partnership with all partner countries for obtaining write ups from EMBs and International Organisations</li>
                            <li>Training and Capacity Building of EMB officials on focused topics in coordination with IIIDEM</li>
                        </ul>
                    </div>
                    <div class="row3aa">

                        <div class="card card1 text-center mt-4 p-0">
                            <a href="{{ url('about/team-a-web') }}" title="Team A-Web">
                                <div class="img-sec" style="background-image: url('{{ URL::asset('assets/images/about/Alexander-Vega-Rocha.png') }}');"></div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-0 mt-0 text-center" style="font-size: 19px;font-weight: 500;">Team A-WEB</h5>
                                    <p class="mb-0 text-left">Chairperson of the Association of World Election Bodies Mr Mosotho Moepya Nationality: South Africa Organization: Electoral Commission of (South Africa) Position:Chairperson Vice-Chairperson of the Association of World Elect...</p>
                                </div>
                            </a>
                        </div>

                        <div class="card card2 text-center mt-4 pb-2">
                            <a href="{{ url('/') }}" title="India A-Web">
                                <div class="img-sec2" style="background-image: url('{{ URL::asset('assets/images/542810563_India-A-web-Centrelogo.png') }}');"></div>
                            </a>
                        </div>
                    </div>

                </div>
                <div class="col-md-3 pl-2" style="font-size:14px;margin-top:0px;">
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

            <div class="row mb-5">
                <div class="col-md-12 pb-4" style="border: 1px solid #ddd;padding: 0;border-radius:5px;margin-right:12px;">
                    @include('frontend._gallery_albums')
                </div>
            </div>
        </div>
    </div>


</div>
</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush