@auth()
    @include('admin_layout.navbars.navs.auth')
@endauth

@guest()
    @include('admin_layout.navbars.navs.guest')
@endguest
