@extends('ui.layouts.app')
@section('content')
    <div class="main-wrapper">
        <!-- Portfolio area Start -->

        <div id="demo" class="home-demo-area bg_color--1 ptb--120">
            <div class="wrapper plr--120">

                @livewire('ui.portfolios')

            </div>
        </div>

        <!-- Portfolio Area End -->

        <!-- Feature Pages Starts -->
        <div id="feature" class="service-area bg_color--1 pb--120">
            <div class="wrapper plr--120">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center pb--30"><span class="subtitle">Herşeyden önce sen kendini tanıyor musun?</span>
                            <h2 class="title">Bunları Hiç Düşündün mü?</h2>
                        </div>
                    </div>
                </div>
                <div class="row service-main-wrapper">

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="smartphone"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Yeteneklerin</a></h4>
                                    <p class="description">Ne gibi beceri ve yeteneklerin var hangi alanlara hitap ediyosun.</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="code"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Güçlü ve Zayıf Yönlerin</a></h4>
                                    <p class="description">
                                        Kendi swot analizini yaparak farklılıklarını öğrenmelisin.</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="terminal"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Hobilerin</a></h4>
                                    <p class="description">Bazı şirketler için kişilerin hobileri büyük önem arz ediyor. Sende ana dalın dışında neler yapmayı seversin, nelere ilgi duyarsın.</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div data-aos-delay="800"
                         class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="activity"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Eğitim ve Seminerler</a></h4>
                                    <p class="description">Eğitimler ve seminerler senin katılımcı ruhunu ortaya çıkarır.
                                    </p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="repeat"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Yabancı Dil</a></h4>
                                    <p class="description">Hangi yabancı dillerde hangi seviyelerdeyim diye bir düşünmelisin.</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="pen-tool"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">İlgi Alanları </a></h4>
                                    <p class="description">Dikkatini çeken alanlar neler ve bu alanlar sana fayda sağlıyor mu?</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="user"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">Referanslar</a></h4>
                                    <p class="description">Seni onaylayan insanlar veya şirketler var mı?</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->

                    <!-- Start Single Service -->
                    <div data-aos-delay="800"
                         class="col-lg-4 col-xl-3 col-md-6 col-sm-12 col-12 mt--50 mt_lg--30 mt_md--30 mt_sm--30">
                        <div class="rn-service">
                            <div class="inner">
                                <div class="icon">
                                    <i data-feather="activity"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="#">İş Tecrübeleri </a></h4>
                                    <p class="description">Ne gibi işler yaptın, bir şirkette çalışma imkanı bulabildin mi?</p>
                                    <a class="read-more-button" href="#"><i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                            <a class="over-link" href="#"></a>
                        </div>
                    </div>
                    <!-- End SIngle Service -->
                </div>
            </div>
        </div>
        <!-- Feature Pages End -->

        <!-- Accordion Area Start -->
        <div id="faq" class="pv-feaq-area bg_color--1 pb--120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <div class="section-title text-left pb--30"><span class="subtitle theme-gradient">YARDIMCI OLUP OLMADIĞIMIZI GÖRMEK İÇİN SSS BÖLÜMÜMÜZE BAKIN.</span>
                            <h2 class="title mb_sm--0">Herhangi bir sorun var mı?</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <div class="faq-area">
                            <div class="accodion-style--1 mt--20 mt_sm--0" id="accordion">

                                <!-- Start Single Card  -->
                                <div class="accordion__item">
                                    <div class="accordion__heading" id="headingOne">
                                        <a href="#" class="accordion__button" data-toggle="collapse"
                                           data-target="#collapseOne" aria-expanded="true"
                                           aria-controls="collapseOne">Ben kim miyim nedir?
                                        </a>
                                    </div>
                                    <div id="collapseOne" class="collapse show accordion__panel"
                                         aria-labelledby="headingOne" data-parent="#accordion">
                                        <div class="rn-card-body">
                                            Ben kim miyim, portföyünüzü oluşturarak kendinizi tanıtabileceğiniz bir platformdur.
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Card  -->


                                <!-- Start Single Card  -->
                                <div class="accordion__item">
                                    <div class="accordion__heading" id="headingThree">
                                        <a href="#" class="accordion__button" data-toggle="collapse"
                                           data-target="#collapseThree" aria-expanded="false"
                                           aria-controls="collapseThree">Portföyüm neden gösterilmiyor?
                                        </a>
                                    </div>
                                    <div id="collapseThree" class="collapse  accordion__panel"
                                         aria-labelledby="headingThree" data-parent="#accordion">
                                        <div class="rn-card-body">
                                            Portföyünüz bilgilerinizin eksik olmasından dolayı yayınlanmamaktadır. <br>
                                            İsim soyisim, profil görseliniz ve özgeçmiş bilgilerinizi düzenledikten sonra portföyünüz yayınlanmış olacaktır.
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Card  -->

                                <!-- Start Single Card  -->
                                <div class="accordion__item">
                                    <div class="accordion__heading" id="headingFour">
                                        <a href="#" class="accordion__button" data-toggle="collapse"
                                           data-target="#collapseFour" aria-expanded="false"
                                           aria-controls="collapseFour">Hesabımı dondurabilir miyim?
                                        </a>
                                    </div>
                                    <div id="collapseFour" class="collapse  accordion__panel"
                                         aria-labelledby="headingFour" data-parent="#accordion">
                                        <div class="rn-card-body">
                                            Hesabınızı dilediğiniz zaman dondurabilir ve aktifleştirebilirsiniz.
                                            Hesabınızı dondurduğunuz süre zarfında portföyünüz yayınlanmayacaktır.
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Card  -->

                                <!-- Start Single Card  -->
                                <div class="accordion__item">
                                    <div class="accordion__heading" id="headingFive">
                                        <a href="#" class="accordion__button" data-toggle="collapse"
                                           data-target="#collapseFive" aria-expanded="false"
                                           aria-controls="collapseFive">Size nasıl ulaşabilirim?
                                        </a>
                                    </div>
                                    <div id="collapseFive" class="collapse  accordion__panel"
                                         aria-labelledby="headingFive" data-parent="#accordion">
                                        <div class="rn-card-body">
                                            <a href="mailto:info@benkimmiyim.com"> info@benkimmiyim.com </a>email adresimize şikayet veya önerilerinizi iletebilirsiniz.
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Card  -->
                                <!-- Start Single Card  -->
                                <!--div-- class="accordion__item">
                                    <div class="accordion__heading" id="headingSix">
                                        <a href="#" class="accordion__button" data-toggle="collapse"
                                           data-target="#collapseSix" aria-expanded="false"
                                           aria-controls="collapseSix">Can I build a complete project with this
                                            template?
                                        </a>
                                    </div>
                                    <div id="collapseSix" class="collapse  accordion__panel"
                                         aria-labelledby="headingSix" data-parent="#accordion">
                                        <div class="rn-card-body">
                                            Yes, Why not. You can build a project and complete website as you are
                                            like.More component are available include in this templete. And you can
                                            be use it following documentation.
                                        </div>
                                    </div>
                                </div-->
                                <!-- End Single Card  -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Accordion Area End -->

        <!-- Start Footer Area -->

        <footer class="pv-callto-action call-to-action-wrapper text-white-wrapper call-to-action ptb--120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        @if(! \Illuminate\Support\Facades\Auth::check())
                            <div class="inner text-center">
                                <span>Portföyünü oluşturarak kendini tanıtmaya ne dersin?</span>
                                <h2 class="mt--20 theme-gradient font-700">Haydi Sende Katıl
                                </h2>
                                <div class="footer-btn mt--35">
                                    <a class="rn-btn" target="_blank"
                                       href="{{url('login')}}">
                                        <span>Kaydol</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div style="float: left" class="ready-player-1">
                    <audio autoplay crossorigin preload="none">
                        <source src="{{asset('music/audio/'.rand(1,2).'.mp3')}}" type="audio/mpeg">
                    </audio>
                </div>
                <img  style="height: 17vh;width: auto;float: right;margin-right: 4%" src="{{asset('assets/img/google-play-store-icon-2.jpg')}}" alt="">
            </div>
        </footer>
    </div>
@endsection
