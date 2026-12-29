@extends('admin_layout.master', ['class' => 'login-page', 'page' => _('Login Page'), 'contentClass' => 'login-page'])
<style>
    .form-control[readonly]{ background: #fff !important; }
    .loadingClass { background: url("../assets/images/loader.gif") no-repeat center !important; opacity: 0.5 !important; }
    #login_secret_display{ -webkit-text-security: disc;}
</style>
@section('content')
    <div class="col-lg-4 col-md-6 ml-auto mr-auto">
        <form class="form loginForm" id="login_via_ajax" method="post" action="{{ url('admin/post-login') }}" autocomplete="off" autocapitalize="off" spellcheck="false">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            @csrf
            <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token">
            <div class="card card-login card-white">
                <div class="card-header">
                    <img src="{{ URL::asset('assets/images/admin/card-primary.png') }}" alt="">
                    <h1 class="card-title text-center mt-3">{{ _('Log In') }}</h1>
                </div>
                <div class="card-body">
                    @if (session('error_mes'))
                        <div class="col-12 row alert alert-danger mb-2 text-center" style="margin-left: 0px;font-size: 13px;">{!! session('error_mes') !!}</div>
                    @endif
                    <div class="input-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="tim-icons icon-email-85"></i>
                            </div>
                        </div>
                        <input type="hidden" name="_token" value="{!! csrf_token() !!}" id="token">
                        <input type="email" id="email" name="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" placeholder="{{ _('Email') }}" autocomplete="off" readonly>
                        @include('alerts.feedback', ['field' => 'email'])
                    </div>
                    <div class="input-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="tim-icons icon-lock-circle"></i>
                            </div>
                        </div>
                        <input type="text" id="login_secret_display" placeholder="{{ _('Password') }}" name="login_secret_display" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-form-type="other">
                        <input type="hidden" id="login_secret" name="password" value="" autocomplete="off">
                        @include('alerts.feedback', ['field' => 'password'])
                    </div>
                    <div class="cpt">
                        <div class="d-flex align-items-center my-2">
                            <div class="captcha">
                                <span id="captcha"><img id="refresh" src="{{ captcha_src('default') }}" alt="captcha" class="captcha-img" data-refresh-config="default"></span>
                            </div>
                            <div class="capchtainpyt">
                                <div class="d-flex align-items-center">
                                    <input id="captcha" type="text" class="mx-1 form-control{{ $errors->has('captcha') ? ' is-invalid' : '' }}" name="captcha" placeholder="captcha" autocomplete="off" />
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
                    <button type="button" class="btn btn-primary btn-lg btn-block mb-3" id="subBtn">{{ _('Submit') }}</button>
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
