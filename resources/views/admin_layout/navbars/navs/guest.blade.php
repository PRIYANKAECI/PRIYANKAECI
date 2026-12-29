<nav class="navbar navbar-expand-lg navbar-absolute navbar-transparent fixed-top">
    <div class="container-fluid">
        <div class="navbar-wrapper">
            <div class="navbar-toggle d-inline">
                <button type="button" class="navbar-toggler">
                    <span class="navbar-toggler-bar bar1"></span>
                    <span class="navbar-toggler-bar bar2"></span>
                    <span class="navbar-toggler-bar bar3"></span>
                </button>
            </div>
            <div class="col-md-2 justify-content-center align-self-center logo-size">
                <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" class="img-fluid mob"></a>
            </div>
        </div>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link text-primary" href="{{ url('/') }}">
                        {{ _('Home') }}
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="{{ url('/about/team-a-web') }}" class="nav-link">
                        {{ _('About') }}
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="{{ url('/contact') }}" class="nav-link">
                        {{ _('Contact Us') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
