<header class="rn-header haeder-default black-logo-version header--fixed header--sticky">
    <div class="header-wrapper rn-popup-mobile-menu m--0 row align-items-center">
        <!-- Start Header Left -->
        <div class="col-lg-2 col-6">
            <div class="header-left">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img style="height: 20vh;width: auto" src="{{asset('ui/assets/images/logo/unnamedLogo.png')}}" alt="logo">
                    </a>
                </div>
            </div>
        </div>
        <!-- End Header Left -->
        <!-- Start Header Center -->
        <div class="col-lg-10 col-6">
            <div class="header-center">
                <nav id="sideNav" class="mb-5 mainmenu-nav navbar-example2 d-none d-xl-block">
                    <ul class="primary-menu nav nav-pills">
                        @if(auth()->check())
                            <li class="nav-item">
                                <a data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample" class="nav-link" href="{{route('loginPage')}}">{{auth()->user()->full_name != null ? auth()->user()->full_name : 'Hesabınızı Düzenleyiniz'}}</a>
                            </li>
                            <div class="collapse" id="collapseExample">
                                <ul>
                                    <li><a target="_blank" style="text-decoration: none" href="{{route('home')}}">Profilim</a></li>
                                    <li><a style="text-decoration: none" href="{{route('logout')}}">Çıkış Yap</a></li>
                                </ul>
                            </div>
                        @else
                            <li class="nav-item"><a target="_blank" class="nav-link" href="{{route('loginPage')}}">GİRİŞ YAP</a></li>
                            <li class="nav-item">
                                <a target="_blank" class="nav-link" href="{{route('loginPage')}}">Kaydol</a>
                            </li>
                        @endif
                    </ul>
                </nav>
                <!-- Start Header Right  -->
                <div class="header-right">
                    <div class="hamberger-menu d-block d-xl-none">
                        <i id="menuBtn" class="feather-menu humberger-menu"></i>
                    </div>
                    <div class="close-menu d-block">
                                <span class="closeTrigger">
                                    <i data-feather="x"></i>
                                </span>
                    </div>
                </div>
                <!-- End Header Right  -->

            </div>
        </div>
        <!-- End Header Center -->
    </div>
</header>
