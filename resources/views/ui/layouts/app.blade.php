<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from rainbowit.net/splash/html/inbio/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 02 Apr 2022 15:02:42 GMT -->
@include('ui.layouts.head')

<body class="template-color-1 spybody" data-spy="scroll" data-target=".navbar-example2" data-offset="150">
<div class="active-dark">

    <!-- Start Header -->
@include('ui.layouts.header')
<!-- End Header Area -->

    <!-- Start Popup Mobile Menu  -->
    <div class="popup-mobile-menu">
        <div class="inner">
            <div class="menu-top">
                <div class="menu-header">
                    <a class="logo" href="https://rainbowit.net/html/inbio/">
                        <img height="150" width="150" src="{{asset('ui/assets/images/logo/uilogo.png')}}" alt="Personal Portfolio">
                    </a>
                    <div class="close-button">
                        <button class="close-menu-activation close"><i data-feather="x"></i></button>
                    </div>
                </div>
                <p class="discription">Portföyünü oluşturarak kendini tanıtmaya ne dersin?</p>
            </div>
            <div class="content">

                <ul class="primary-menu nav nav-pills">
                  @if(auth()->check())
                        <li class="nav-item">
                            {{auth()->user()->full_name}}
                        </li>
                        <li class="nav-item"><a href="">Profilim</a></li>
                        <li class="nav-item">
                            <a href="">Çıkış Yap</a>
                        </li>

                    @else
                        <li class="nav-item"><a class="nav-link smoth-animation" target="_blank"
                                                href="{{route('loginPage')}}">GİRİŞ YAP</a></li>
                        <li class="nav-item"><a class="nav-link smoth-animation"
                                                href="{{route('loginPage')}}">KAYDOL</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <!-- End Popup Mobile Menu  -->

    <!-- Pv Slider Area Start -->
    <div class="pv-slider-area slider-wrapper bg_image bg_image--1 bg-fixed" data-black-overlay="7">
        <div class="slider-activation">
            <div class="slide slide-style-1 slider-fixed--height d-flex align-items-center">
                <div class="container position-relative">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="inner-content">
                                <h1 class="title theme-gradient">Ben <br /> Kim Miyim? <br />
                                    <span class="header-caption" id="page-top">
                                            <!-- type headline start-->
                                            <span class="cd-headline clip is-full-width">
                                                <!-- ROTATING TEXT -->
                                                <span class="cd-words-wrapper" style="width: 178px;">
                                                    @foreach($jobs as $k =>$job)
                                                        @if($k == 0)
                                                            <b class="is-visible">{{$job->name}}.</b>
                                                        @else
                                                            <b class="is-hidden">{{$job->name}}.</b>
                                                        @endif
                                                    @endforeach

                                                </span>
                                            </span>
                                        <!-- type headline end -->
                                        </span>
                                </h1>
                            </div>
                        </div>
                    </div>
                    <div class="service-wrapper service-white">
                        <div class="row row--25">
                            <!-- Start Single Service -->
                            <div
                                class="col-lg-6 col-xl-4 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                                <div class="rn-service">
                                    <div class="inner">
                                        <div class="icon">
                                            <i data-feather="activity"></i>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="#">Yetenekleriniz</a></h4>
                                            <p class="description">Becerileriniz, daha önce verilen hizmet veya projeler gibi bilgiler kendi alanınıza ait kitlelerin dikkatini çekecektir. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End SIngle Service -->

                            <!-- Start Single Service -->
                            <div
                                class="col-lg-6 col-xl-4 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                                <div class="rn-service">
                                    <div class="inner">
                                        <div class="icon">
                                            <i data-feather="file-text"></i>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="#">Eğtim Bilgileriniz</a></h4>
                                            <p class="description">Aldığınız diploma, sertifikalar, kurslar ve katıldığınız programlar gibi bilgiler herzaman etkileyici olmuştur.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End SIngle Service -->

                            <!-- Start Single Service -->
                            <div
                                class="col-lg-6 col-xl-4 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                                <div class="rn-service">
                                    <div class="inner">
                                        <div class="icon">
                                            <i data-feather="headphones"></i>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="#">Yaşam Tarzınız</a></h4>
                                            <p class="description">Hobileriniz ve sosyal beğenilerinizi anlatmak kendinizi ifade etmek için önemlidir.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End SIngle Service -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pv Slider Area End -->

    @yield('content')

    <div class="backto-top">
        <div>
            <i data-feather="chevron-up"></i>
        </div>
    </div>

</div>
<!-- js
======================================-->
@include('ui.layouts.scripts')
@livewireScripts
</body>


<!-- Mirrored from rainbowit.net/splash/html/inbio/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 02 Apr 2022 15:02:54 GMT -->
</html>
