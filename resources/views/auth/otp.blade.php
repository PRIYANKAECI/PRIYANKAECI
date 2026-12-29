@extends('admin_layout.master', ['class' => 'login-page', 'page' => _('Login Page'), 'contentClass' => 'login-page'])
<style>
    .form-control[readonly]{ background: #fff !important; }
    .loadingClass { background: url("../assets/images/loader.gif") no-repeat center !important; opacity: 0.5 !important; }
    .smallLoadingClass { background: url("../assets/images/small-loader.gif") no-repeat center !important; opacity: 0.5; padding: 7px; }
    a.btn.btn-default.otp-refresh:hover, a.btn.btn-default.otp-refresh:focus, a.btn.btn-default.otp-refresh:active{ border: none !important;padding-top: 0 !important;color: #3b7ddd !important;float: right !important;font-size: 12px !important;font-weight: 600 !important;background: #fff !important;text-transform: none !important;text-decoration: underline !important;background-image: none !important; }
    a.btn.btn-default.otp-refresh{ height: 30px;border: none;width: 130px;padding-top: 0;color: #3b7ddd;float: right;font-size: 12px;font-weight: 600;background: #fff;text-transform: none;text-decoration: underline;background-image: none !important; }
    #otp_error .csp_css_18{ color: #fff;font-size: 14px; text-align: center; font-weight: 500; }
</style>
@section('content')
    <div class="col-lg-4 col-md-6 ml-auto mr-auto">
        <form class="form otpForm" id="login_via_ajax" method="post" action="{{ url('admin/otpValidate') }}" autocomplete="off" autocapitalize="off" spellcheck="false" enctype="x-www-urlencoded">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <div class="alert alert-success green" id="otpSent" style="display: none;width: 100%;text-align: center;"></div>
            <div class="card card-login card-white">
                <div class="card-header">
                    <img src="{{ URL::asset('assets/images/admin/card-primary.png') }}" alt="">
                    <h1 style="font-size: 3em;padding-top: 42px;" class="card-title text-center mt-3">{{ _('Enter OTP') }}</h1>
                </div>
                <div class="card-body">
                    @if (Session::has('invalid_input'))
                        <div class="alert alert-danger red" style="width: 100%;text-align: center;">
                            {{ Session::get('invalid_input') }}
                        </div>
                    @endif
                    @if (Session::has('invalid_input1'))
                        <div class="alert alert-danger red" style="width: 100%;text-align: center;">
                            {{ Session::get('invalid_input1') }}
                        </div>
                    @endif
                    <div id="otp_error"></div>
                    <input type="hidden" name="_token" value="{!! csrf_token() !!}" id="token">
                    <input type="text" style="display:none;" id="d_t" name="d_t" class="form-control form-control-lg" value="{{ $d_t }}" autocomplete="off">
                    <div class="mb-0 otp-inp-grp input-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="tim-icons icon-lock-circle"></i>
                            </div>
                        </div>
                        <input type="password" id="otp" name="otp" placeholder="Enter your OTP" class="form-control form-control-lg{{ $errors->has('otp') ? ' is-invalid' : '' }}" value="" autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]*" autocapitalize="off" spellcheck="false" data-lpignore="true" data-form-type="other">
                        @include('alerts.feedback', ['field' => 'otp'])
                    </div>
                    @if ( $showResendBtn && $showResendBtn == true  )
                        <p class="">
                            <span id="timerDiv" style="padding-left: 7px;display: none;padding-top: 4px;"> Time Remaining: <span id="timer"></span></span>
                            <a title="Click here to resend OTP" class="otp-refresh obtn btn btn-default mt-0" style="height: 30px;border: none;width: 130px;padding-top: 0;color: #3b7ddd;float: right;font-size: 12px;font-weight: 600;background: #fff;text-transform: none;text-decoration: underline;background-image: none !important;">
                                <i style="vertical-align: middle;padding-right: 5px;font-size: 13px;font-weight: 600;" class="tim-icons icon-refresh-01"></i>Resend OTP
                            </a>
                        <p>
                    @endif
                    <div class="input-group"><div class="input-group-prepend"></div></div>
                    <div class="cpt">
                        <div class="d-flex align-items-center my-2">
                            <div class="captcha">
                                <span id="captcha"><img id="refresh" src="{{ captcha_src('default') }}" alt="captcha" class="captcha-img" data-refresh-config="default"></span>
                            </div>
                            <div class="capchtainpyt">
                                <div class="d-flex align-items-center">
                                    <input id="captcha" type="text" class="mx-1 form-control{{ $errors->has('captcha') ? ' is-invalid' : '' }}" name="captcha" placeholder="captcha" autocomplete="off" value="" />
                                    <button type="button" data-refresh-config="default" id="btn-refresh" class="btn btn-success btn-refresh captcha-img refresh btn-sm"><i class="tim-icons icon-refresh-01"></i></button>
                                </div>
                            </div>
                        </div>
                        @if ( $errors->has('captcha') )
                            <p class="cap-error">Invalid Captcha!!</p>
                        @endif
                    </div>
                    @include('alerts.feedback', ['field' => 'captcha'])
                </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-primary btn-lg btn-block mb-3" id="subBtn">{{ _('Confirm') }}</button>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('js')
	<script src="{{ URL::asset('assets/js/backend/jquery-validation/crypto.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/jquery-validation/custom_en_validate.js') }}"></script>
    <script src="{{ URL::asset('assets/js/backend/src.js') }}"></script>
    <script> var dm = '{{ url("/") }}'; var reqSegm = '{{ Request::segment(2) }}'; </script>
@endpush
