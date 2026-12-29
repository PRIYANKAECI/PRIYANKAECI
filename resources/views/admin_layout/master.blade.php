<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>India A-Web Centre </title>
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ URL::asset('favicon.ico') }}" />
        <!-- Fonts -->
        <link href="{{ URL::asset('assets/css/backend/css/css.css') }}" rel="stylesheet" />
        <link href="{{ URL::asset('assets/css/backend/css/all.css')}}" rel="stylesheet">
        <!-- Icons -->
        <link href="{{ URL::asset('assets/css/backend/nucleo-icons.css') }}" rel="stylesheet" />
        <link href="{{ URL::asset('assets/css/backend/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{ URL::asset('assets/css/backend/jquery-ui.min.css') }}" rel="stylesheet" />
        <link href="{{ URL::asset('assets/css/backend/white-dashboard.css?v=1.0.0') }}" rel="stylesheet" />
        <link href="{{ URL::asset('assets/css/backend/animate.css') }}" rel="stylesheet">
        <link href="{{ URL::asset('assets/css/backend/theme.css') }}" rel="stylesheet" />
        <link href="{{ URL::asset('assets/css/backend/sumoselect.min.css') }}" rel="stylesheet" />
        @stack('css')
        <script src="{{ URL::asset('assets/js/backend/jquery.min.js') }}"></script>
    </head>
    <body class="white-content {{ $class ?? '' }}">
        @auth()
            <div class="wrapper">
                    @include('admin_layout.navbars.sidebar')
                <div class="main-panel">
                    @include('admin_layout.navbars.navbar')

                    <div class="content">
                        @yield('content')
                    </div>

                    @include('admin_layout.footer')
                </div>
            </div>
            <form id="logout-form" action="{{ url('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            @include('admin_layout.navbars.navbar')
            <div class="wrapper wrapper-full-page">
                <div class="full-page {{ $contentClass ?? '' }}">
                    <div class="content">
                        <div class="container">
                            @yield('content')
                        </div>
                    </div>
                    @include('admin_layout.footer')
                </div>
            </div>
        @endauth

        <script src="{{ URL::asset('assets/js/backend/bootstrap.min.js') }}" type="text/JavaScript"></script>
        <script src="{{ URL::asset('assets/js/backend/moment.min.js') }}" type="text/JavaScript"></script>
        <script src="{{ URL::asset('assets/js/backend/jquery-ui.min.js') }}" type="text/javascript"></script>
        <script src="{{ URL::asset('assets/js/backend/popper.min.js') }}" type="text/JavaScript"></script>
        <script src="{{ URL::asset('assets/js/backend/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
        <script src="{{ URL::asset('assets/js/backend/jquery-validation/jquery.validate.min.js') }}"></script>
        <script src="{{ URL::asset('assets/js/backend/sumoselect.min.js') }}" type="text/javascript"></script>
        <script src="{{ URL::asset('assets/js/backend/plugins/bootstrap-notify.js') }}" type="text/JavaScript"></script>
        <script src="{{ URL::asset('assets/js/backend/white-dashboard.js?v=1.0.0') }}" type="text/JavaScript"></script>
        <script src="{{ URL::asset('assets/js/backend/theme.js') }}" type="text/JavaScript"></script>
        @stack('js')
    </body>
</html>
