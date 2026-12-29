<nav class="navbar navbar-expand-lg navbar-absolute navbar-transparent">
    <div class="container-fluid">
        <div class="navbar-wrapper">
            <div class="navbar-toggle d-inline">
                <button type="button" class="navbar-toggler">
                    <span class="navbar-toggler-bar bar1"></span>
                    <span class="navbar-toggler-bar bar2"></span>
                    <span class="navbar-toggler-bar bar3"></span>
                </button>
            </div>
            <a class="navbar-brand" href="#">{{ $page ?? __('') }}</a>
        </div>
        <a href="#" class="simple-text logo-normal"><img src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" style="max-width: 100%;height: 50px;margin-left: 12px;" class="img-fluid mob"></a>
        <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ml-auto">
                <li class="dropdown nav-item">
                    <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <div class="photo">
                            <img src="{{ URL::asset('assets/images/default-avatar.png') }}" alt="{{ __('Profile Photo') }}">
                        </div>&nbsp;&nbsp;India A-Web Admin&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <b class="caret d-none d-lg-block d-xl-block" style="margin-left: 12px !important;"></b>
                        <p class="d-lg-none">{{ __('Log out') }}</p>
                    </a>
                    <ul class="dropdown-menu dropdown-navbar" style="left: 27px !important;">
                        <li class="nav-link">
                            <a href="{{ url('admin/users/profile') }}" class="nav-item dropdown-item">{{ __('Profile') }}</a>
                        </li>
                        <li class="dropdown-divider"></li>
                        <li class="nav-link">
                            <a href="{{ url('logout') }}" class="nav-item dropdown-item" onclick="event.preventDefault();  document.getElementById('logout-form').submit();">{{ __('Log out') }}</a>
                        </li>
                    </ul>
                </li>
                <li class="separator d-lg-none"></li>
            </ul>
        </div>
    </div>
</nav>
