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
                        @if (\Illuminate\Support\Facades\Session::has('unAuthorization'))
                            <strong class="text-danger">{{ \Illuminate\Support\Facades\Session::get('unAuthorization') }}</strong>
                        @endif
                        <form action="{{ route('reset.password.post') }}" method="POST">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="form-group row">
                                <label for="email_address" class="text-md-right">E-Mail Addresiniz</label><br>
                                <input type="text" id="email_address" class="form-control" name="email" required
                                       autofocus>
                                @if ($errors->has('email'))
                                    <small class="text-danger">{{ $errors->first('email') }}</small>
                                @endif
                            </div>

                            <div class="form-group row">
                                <label for="password" class=" text-md-right">Şifre</label><br>
                                <input type="password" id="password" class="form-control" name="password"
                                       required autofocus>
                                @if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <div class="form-group row">
                                <label for="password-confirm" class="col-form-label text-md-right">Şifre Onayı</label>
                                <input type="password" id="password-confirm" class="form-control"
                                       name="password_confirmation" required autofocus>
                                @if ($errors->has('password_confirmation'))
                                    <span
                                        class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-dark">
                                Şifremi Sıfırla
                            </button>
                        </form>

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



