@extends('layout.frontend.master')
@push('custom-style')
<link href="{{ URL::asset('assets/css/common/home.css') }}" rel="stylesheet">
@endpush
@section('content')
<div id="colorlib-doctor" style=" margin-bottom: 20px;">
  <div class="service_area">@include('frontend.common-slider')</div>
  @include('frontend.news-ticker')
  <div class="container" id="aweb-contact">
    <div class="row row1">
      <div class="col-sm-12 breadcrumbs">
        <ol class="breadcrumb breadcrumb-2new">
          <li class="breadcrumb-item"><a title="Go to Home" href="{{ url('/') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript://">Contact Us</a></li>
        </ol>
      </div>
    </div>
    <div class="row animate-box">
      <div class="col-md-12  text-center colorlib-heading">
        <h2 class="subtitle fancy"><span>Contact Us</span></h2>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3">
        <div class="contact-card">
          <div class="card text-center">
            <img class="card-img-top" src="{{ URL::asset('assets/images/about-location.png') }}" alt="address image ">
            <div class="card-body text-center">
              <h2>Address:</h2>
              <p class="card-text text-center"><strong style="font-weight: 500;">Election Commission of India</strong></p>
              <p class="card-text text-center"> Nirvachan Sadan, Ashoka Road, <br>New Delhi 110001</p>
            </div>
          </div>
        </div>

      </div>
      <div class="col-md-3">
        <div class="contact-card">
          <div class="card text-center">
            <img class="card-img-top" src="{{ URL::asset('assets/images/about-phone.png') }}" alt="Phone image ">
            <div class="card-body text-center">
              <h2>Phone</h2>
              <p class="card-text text-center">Monday to Friday, <br />( 9 AM to 6 PM IST )</p>
              <p class="card-text text-center"><strong style="font-weight: 500;">23052205 - 10, 23052212 - 18, 23052146, 23052148, 23052150</strong></p>
            </div>
          </div>
        </div>

      </div>
      <div class="col-md-3">
        <div class="contact-card">
          <div class="card text-center">
            <img class="card-img-top" src="{{ URL::asset('assets/images/about-mail.png') }}" alt="email image ">
            <div class="card-body text-center">
              <h2>E-mail</h2>
              <p class="card-text text-center">Please feel free to email us with any questions or concerns.</p>
              <p class="card-text text-center"><strong style="font-weight: 500;">indiaawebcentre[at]gmail[dot]com</strong></p>
            </div>
          </div>
        </div>

      </div>
      <div class="col-md-3">
        <div class="contact-card">
          <div class="card text-center">
            <img class="card-img-top" src="{{ URL::asset('assets/images/about-support.png') }}" alt="support image ">
            <div class="card-body text-center">
              <h2>Support</h2>
              <p class="card-text text-center">Just send us your questions or concerns by starting a new support request.</p>
              <p class="card-text text-center"><strong style="font-weight: 500;">indiaawebcentre[at]gmail[dot]com</strong></p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-5">
      <h2>How Can I reach to A-Web India Center?</h2>
      <p style="font-size: 16px;color: #000;"><b style="font-weight:600;">By Air:</b> Delhi’s Indira Gandhi International Airport is connected to all the important cities of the world with almost all the major international airlines operating out of here. Palam Domestic Airport connects Delhi to the major cities in India.</p>
      <p style="font-size: 16px;color: #000;"><b style="font-weight:600;">By Train:</b> The Indian Railway with their modern and organized network connects Delhi to all major and minor destinations in India. The city has three major railway stations at New Delhi, Old Delhi, and Nizamuddin.</p>
      <p style="font-size: 16px;color: #000;"><b style="font-weight:600;">By Road:</b> Delhi is well connected to all the major cities of India by a network of highways and roads. Buses can be taken from the three Inter State Bus Terminuses (ISBT) at Kashmere Gate, Sarai Kale Khan and AnandVihar as well as from many starting points in and around the city.</p>
      <p style="font-size: 16px;color: #000;"><b style="font-weight:600;">Approach to A-WEB India Center:</b> A-WEB India Center is located at Nirvachan Sadan, is very close to ConnaughtPlace. The Address of campus is: Nirvachan Sadan, Ashoka Road, New Delhi - 110001</p>
      <p style="font-size: 16px;color: #000;">
        <b style="font-weight:600;">Approximate Distance:</b><br /> From Airport (Indira Gandhi International Airport)– 25 Kms<br />
        New Delhi Railway Station – 2 Kms<br />
        Connaught Place – 1.5 Kms<br />
      </p>
    </div>
  </div>
</div>
@endsection
@push('custom-scripts')
<script type="text/javascript" src="{{ URL::asset('assets/js/modules/home.js') }}"></script>
@endpush