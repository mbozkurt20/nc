@extends('ui.dark.layouts.app')
@section('content')
    <!-- ======= Hero Section ======= -->
    {{--<script>
        $(document).ready(function(){
            let datas = '{{$skills}}'
            var e=!!/Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent),t=$("#preloader");e?t.remove():(setTimeout(function(){t.addClass("preloaded")},800),setTimeout(function(){t.remove()},2e3)),$(".typed").typed({strings: datas,stringsElement:null,typeSpeed:20,backSpeed:3,backDelay:500,loop:!0,showCursor:!0,cursorChar:"|",attr:null,contentType:"html",callback:function(){},preStringTyped:function(){},onStringTyped:function(){},resetCallback:function(){}}),(new WOW).init()}),function(){"use strict";const e=(e,t=!1)=>(e=e.trim(),t?[...document.querySelectorAll(e)]:document.querySelector(e)),t=(t,o,i,a=!1)=>{let l=e(o,a);l&&(a?l.forEach(e=>e.addEventListener(t,i)):l.addEventListener(t,i))},o=(e,t)=>{e.addEventListener("scroll",t)};let i=e("#navbar .scrollto",!0);const a=()=>{let t=window.scrollY+200;i.forEach(o=>{if(!o.hash)return;let i=e(o.hash);i&&(t>=i.offsetTop&&t<=i.offsetTop+i.offsetHeight?o.classList.add("active"):o.classList.remove("active"))})};window.addEventListener("load",a),o(document,a);const l=t=>{let o=e(t).offsetTop;window.scrollTo({top:o,behavior:"smooth"})};let s=e("#header");if(s){const e=()=>{window.scrollY>100?s.classList.add("header-scrolled"):s.classList.remove("header-scrolled")};window.addEventListener("load",e),o(document,e)}let n=e(".back-to-top");if(n){const e=()=>{window.scrollY>100?n.classList.add("active"):n.classList.remove("active")};window.addEventListener("load",e),o(document,e)}t("click",".mobile-nav-toggle",function(t){e("#navbar").classList.toggle("navbar-mobile"),this.classList.toggle("fa-bars"),this.classList.toggle("fa-times")}),t("click",".navbar .dropdown > a",function(t){e("#navbar").classList.contains("navbar-mobile")&&(t.preventDefault(),this.nextElementSibling.classList.toggle("dropdown-active"))},!0),t("click",".scrollto",function(t){if(e(this.hash)){t.preventDefault();let o=e("#navbar");if(o.classList.contains("navbar-mobile")){o.classList.remove("navbar-mobile");let t=e(".mobile-nav-toggle");t.classList.toggle("fa-bars"),t.classList.toggle("fa-times")}l(this.hash)}},!0),window.addEventListener("load",()=>{window.location.hash&&e(window.location.hash)&&l(window.location.hash)});let r=e(".skills-content");r&&new Waypoint({element:r,offset:"80%",handler:function(t){e(".progress .progress-bar",!0).forEach(e=>{e.style.width=e.getAttribute("aria-valuenow")+"%"})}}),new Swiper(".testimonials-slider",{speed:600,loop:!0,autoplay:{delay:5e3,disableOnInteraction:!1},slidesPerView:"auto",pagination:{el:".swiper-pagination",type:"bullets",clickable:!0}}),window.addEventListener("load",()=>{let o=e(".portfolio-container");if(o){let i=new Isotope(o,{itemSelector:".portfolio-item"}),a=e("#portfolio-flters li",!0);t("click","#portfolio-flters li",function(e){e.preventDefault(),a.forEach(function(e){e.classList.remove("filter-active")}),this.classList.add("filter-active"),i.arrange({filter:this.getAttribute("data-filter")})},!0)}});GLightbox({selector:".portfolio-lightbox"});new Swiper(".portfolio-details-slider",{speed:400,loop:!0,autoplay:{delay:5e3,disableOnInteraction:!1},pagination:{el:".swiper-pagination",type:"bullets",clickable:!0}})
        }();
    </script> --}}
    <section id="hero" class="pt-30">
        <div class="container">
            <span class="background"></span>
            <div class="row">
                @isset($user->adult->background)
                    <div class="col-12 wow bounceInUp" data-wow-duration="3s">
                        <div class="hero-img">
                            <img src="{{asset('storage/adultInformation/'.$user->adult->background)}}" alt="">
                        </div>
                    </div>
                @endisset
                <div class="col-12 wow bounceInDown" data-wow-duration="3s">
                    <div class="hero-box">
                        <h1>{{$user->full_name}}</h1>
                        <h2>Ben <span class="typed"></span></h2>
                        <a href="#about" class="btn-scroll scrollto" title="Scroll Down"><i class="fas fa-angle-down"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Hero -->
    <!-- ======= About Me Section ======= -->
    <section id="about" class="about">
        <div class="container wow fadeInLeftBig animated" data-wow-duration="1.5s">
            <div class="section-title wow fadeInDown animated" data-wow-duration="2s">
                <span>Hakkımda</span>
                <h2>Hakkımda</h2>
                <p>{{isset($user->about) ?  $user->about->about : ''}}</p>
            </div>
            <div class="row">
                <div
                    class="col-xl-4 col-md-12 d-flex align-items-stretch justify-content-center justify-content-lg-start wow rollIn"
                    data-wow-duration="2s">
                    <div class="about-img">
                        <div class="image" style="background-image: url('{{isset($user->about) ? asset('storage/about/'.$user->about->image ) : ''}}')">
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-md-12 d-flex flex-column align-items-stretch">
                    <div class="content ps-lg-4 d-flex flex-column justify-content-center">
                        <div class="row wow fadeInLeft animated" data-wow-duration="2s">
                            <div class="col-sm-6">
                                <ul>
                                    <li><i class="fas fa-arrow-right"></i><strong>İsim:</strong> <span>{{$user->full_name}}</span>
                                    </li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Website: </strong>
                                        <a target="_blank" href="{{isset($user->about) ? $user->about->web : ''}}"><span>{{isset($user->about) ? $user->about->web : ''}}</span></a>
                                    </li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Telefon:</strong> <a href="tel:{{$user->phone}}"><span>{{$user->phone}}</span></a>
                                    </li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Şehir:</strong> <span>{{isset($user->about) ? ($user->about->city != null ? $user->about->city : 'Turkey') : ''}}</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-sm-6">
                                <ul>
                                    <li><i class="fas fa-arrow-right"></i><strong>Yaş:</strong> <span>-</span></li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Seviye:</strong> <span>{{isset($user->about) ? $user->about->level : ''}}</span></li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Email:</strong>
                                        <a href="mailto:{{$user->email}}"><span>{{$user->email}}</span></a>
                                    </li>
                                    <li><i class="fas fa-arrow-right"></i><strong>Freelance:</strong> <span>{{isset($user->about) ? ($user->about->freelance == 1 ? 'Mevcut' : 'Mevcut Değil') : ''}}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row wow bounceInRight" data-wow-duration="2s">
                            <div class="col-md-6 d-md-flex align-items-md-stretch">
                                <div class="count-box">
                                    <i class="fas fa-smile" style="color: #20b38e;"></i>
                                    <span data-purecounter-start="0" data-purecounter-end="{{isset($user->about) ? $user->about->reference : ''}}" data-purecounter-duration="1"
                                          class="purecounter"></span>
                                    <p><strong>Referanslar,</strong> destekleyen veya yapılan işlerden mutlu dönüş alınan müşteri sayısı
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 d-md-flex align-items-md-stretch">
                                <div class="count-box">
                                    <i class="fas fa-folder-open" style="color:#8a1ac2;"></i>
                                    <span data-purecounter-start="0" data-purecounter-end="{{isset($user->about) ? $user->about->project : ''}}" data-purecounter-duration="1"
                                          class="purecounter"></span>
                                    <p><strong>Projeler,</strong> Ortaya çıkarılan veya gerçekleştirilen proje sayısı
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 d-md-flex align-items-md-stretch">
                                <div class="count-box">
                                    <i class="fas fa-clock" style="color: #2cbdee;"></i>
                                    <span data-purecounter-start="0" data-purecounter-end="{{isset($user->about) ? $user->about->year : ''}}" data-purecounter-duration="1"
                                          class="purecounter"></span>
                                    <p><strong>Deneyim,</strong> Alanında geçirdiği yıl bazında toplam deneyim süresi
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 d-md-flex align-items-md-stretch">
                                <div class="count-box">
                                    <i class="fas fa-award" style="color: #ffb459;"></i>
                                    <span data-purecounter-start="0" data-purecounter-end="{{isset($user->about) ? $user->about->awards : ''}}" data-purecounter-duration="1"
                                          class="purecounter"></span>
                                    <p><strong>Ödüller, </strong> Projelerden veya katılınan seminerlerden alınan ödüller sayısı
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div><!-- End .content-->
                    @isset($user->about->skills)
                        <div class="row">
                            <div class="skills-content ps-lg-4">
                                <div class="col-12">
                                    <div class="row">
                                        @forelse(json_decode($user->about->skills) as $skill)
                                            <div class="col-md-6">
                                                <div class="progress">
                                                    <span class="skill">{{$skill->alan}} <i class="val">{{$skill->range}}%</i></span>
                                                    <div class="progress-bar-wrap">
                                                        <div class="progress-bar  progress-bar-striped progress-bar-animated" role="progressbar"
                                                             aria-valuenow="{{$skill->range}}" aria-valuemin="1" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endisset
                </div>
            </div>
            <div class="resume wow fadeInRightBig animated" data-wow-duration="1.5s">
                <div class="section-title wow fadeInDown animated" data-wow-duration="2s">
                    <span>Özgeçmiş</span>
                    <h2>Özgeçmiş</h2>
                    <p>{{$user->adult != null ? $user->adult->resume : ''}}</p>
                </div>
                <div class="row">
                    <div class="col-lg-6 wow bounceInLeft animated" data-wow-duration="2s">
                        <h3 class="resume-title">Özet</h3>
                        <div class="resume-item pb-0">
                            <h4>{{$user->full_name}}</h4>
                            <p><em style="color: #888888!important;"> {!! $user->resume != null ? $user->resume->resume : '' !!}</em></p>
                            <ul>
                                <li>{{$user->location}}</li>
                                <li>{{$user->phone}}</li>
                                <li>{{$user->email}}</li>
                            </ul>
                        </div>
                        <h3 class="resume-title">Eğitim</h3>
                        @if($user->resume != null)
                            @forelse(json_decode($user->resume->education) as $education)
                                <div class="resume-item">
                                    <h4>{{$education->education}}</h4>
                                    <h5>{{$education->edutime}}</h5>
                                    <p><em>{{$education->educity}}</em></p>
                                    <p>{{$education->edudetail}}</p>
                                </div>
                            @empty
                                <div class="resume-item">
                                    <h4>Eğitim Bilgisi Bulunmamaktadır.</h4>
                                </div>
                            @endforelse
                        @else
                            <div class="resume-item">
                                <h4>Eğitim Bilgisi Bulunmamaktadır.</h4>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-6 wow fadeInLeft animated" data-wow-duration="2s">
                        <h3 class="resume-title">Profesyonel Deneyim</h3>
                      @if($user->resume != null)
                            @forelse(json_decode($user->resume->work_experience) as $work)
                                <div class="resume-item">
                                    <h4>{{$work->workposition}}</h4>
                                    <h5>{{$work->worktime}}</h5>
                                    <p><em>{{$work->workcompany}} </em></p>
                                    <p>{{$work->workdetail}}</p>
                                </div>
                            @empty
                                <div class="resume-item">
                                    <h4>Profesyonel Deneyim Bulunmamaktadır.</h4>
                                </div>
                            @endforelse
                        @else
                            <div class="resume-item">
                                <h4>Profesyonel Deneyim Bulunmamaktadır.</h4>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section><!-- End About Me Section -->

    <!-- ======= My Services Section ======= -->
    <section id="services" class="services">
        <div class="container wow rollIn animated" data-wow-duration="1.5s">

            <div class="section-title wow bounceIn animated" data-wow-duration="3s">
                <span>Yeteneklerim</span>
                <h2>Yeteneklerim</h2>
                <p>{{$user->adult != null ? $user->adult->service : ''}}</p>
            </div>

            <div class="row">
               @if($user->service != null)
                    @forelse(json_decode($user->service->services) as $service)
                        <div class="col-md-6 col-xl-3 mt-2 d-flex align-items-stretch  mb-lg-0 wow swing animated"
                             data-wow-duration="3s">
                            <div class="icon-box">
                                <div class="icon"><i class="fas {{$service->icon}}"></i></div>
                                <h4 class="title"><a href="#">{{$service->title}}</a></h4>
                                <p class="description">{{$service->content}}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">Yetenekler Bulunmamaktadır.</p>
                    @endforelse
                @else
                @endif
            </div>
        </div>
    </section><!-- End My Services Section -->

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials">
        <div class="container position-relative testimonials wow fadeIn" data-wow-duration="5s">
            <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                            <h3>Saul Goodman</h3>
                            <h4>Ceo &amp; Founder</h4>
                            <p>
                                <i class="fas fa-quote-left"></i>
                                Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus.
                                Accusantium
                                quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.
                                <i class="fas fa-quote-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->
                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                            <h3>Sara Wilsson</h3>
                            <h4>Designer</h4>
                            <p>
                                <i class="fas fa-quote-left"></i>
                                Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis
                                quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.
                                <i class="fas fa-quote-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= My Portfolio Section ======= -->
    <section id="portfolio" class="portfolio">
        <div class="container wow fadeInUp" data-wow-duration="1.5s">

            <div class="section-title wow fadeInDown" data-wow-duration="2s">
                <span>Projeler</span>
                <h2>Projeler</h2>
                <p>{{$user->adult != null ? $user->adult->portfolio : ''}}</p>
            </div>

            <ul id="portfolio-flters" class="d-flex justify-content-center wow flipInX animated" data-wow-duration="2s">
                <li data-filter="*" class="filter-active">Tümü</li>
                <li data-filter=".filter-app">App</li>
                <li data-filter=".filter-web">Web</li>
                <li data-filter=".filter-desktop">Desktop</li>
                <li data-filter=".filter-other">Diğer</li>

            </ul>

            <div class="row portfolio-container">
                @forelse($user->projects as $project)
                    <div class="col-lg-4 col-sm-6 portfolio-item filter-{{$project->domain}}">
                        <div class="portfolio-img wow bounceInRight" data-wow-duration="2.5s"><img
                                src="{{asset('storage/projects/'.$project->image)}}" class="img-fluid" alt=""></div>

                        <div class="portfolio-info">
                            <h4>{{$project->category}}</h4>
                            <a href="{{asset('storage/projects/'.$project->image)}}" data-gallery="portfolioGallery"
                               class="portfolio-lightbox preview-link" title="{{$project->category}}"><i class="fas fa-plus"></i></a>
                            <a href="{{route('project.detail',$project->slug)}}" class="details-link" title="{{$project->category}}"><i
                                    class="fas fa-paperclip"></i></a>
                        </div>
                    </div>
                @empty
                    <h6 class="text-center">Proje Bulunmamaktadır...</h6>
                @endforelse

            </div>
        </div>
    </section><!-- End My Portfolio Section -->

    <!-- ======= Pricing Section ======= -->
    <!--section-- id="pricing" class="pricing">
        <div class="container wow bounceInUp animated" data-wow-duration="1.5s">
            <div class="section-title wow fadeInDown animated" data-wow-duration="2s">
                <span>Pricing</span>
                <h2>Pricing</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </div>

            <div class="row">

                <div class="col-lg-3 col-sm-6 wow rollIn animated" data-wow-duration="2s">
                    <div class="box">
                        <h3>Free</h3>
                        <h4><sup>$</sup>0<span> / month</span></h4>
                        <ul>
                            <li>Lorem, ipsum.</li>
                            <li>Lorem, ipsum dolor.</li>
                            <li class="na">Lorem ipsum dolor sit.</li>
                            <li class="na">Lorem, ipsum.</li>
                            <li class="na">Lorem, ipsum.</li>
                        </ul>
                        <div class="btn-wrap">
                            <a href="#" class="btn-buy">Buy Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow rollIn animated" data-wow-duration="3s">
                    <div class="box featured">
                        <h3>Business</h3>
                        <h4><sup>$</sup>19<span> / month</span></h4>
                        <ul>
                            <li>Lorem, ipsum.</li>
                            <li>Lorem, ipsum dolor.</li>
                            <li>Lorem ipsum dolor sit.</li>
                            <li class="na">Lorem, ipsum.</li>
                            <li class="na">Lorem, ipsum.</li>
                        </ul>
                        <div class="btn-wrap">
                            <a href="#" class="btn-buy">Buy Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6  wow rollIn animated" data-wow-duration="4s">
                    <div class="box">
                        <h3>Developer</h3>
                        <h4><sup>$</sup>29<span> / month</span></h4>
                        <ul>
                            <li>Lorem, ipsum.</li>
                            <li>Lorem, ipsum dolor.</li>
                            <li>Lorem ipsum dolor sit.</li>
                            <li>Lorem, ipsum.</li>
                            <li class="na">Lorem, ipsum.</li>
                        </ul>
                        <div class="btn-wrap">
                            <a href="#" class="btn-buy">Buy Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow rollIn animated" data-wow-duration="5s">
                    <div class="box">
                        <span class="advanced">Advanced</span>
                        <h3>Ultimate</h3>
                        <h4><sup>$</sup>49<span> / month</span></h4>
                        <ul>
                            <li>Lorem, ipsum.</li>
                            <li>Lorem, ipsum dolor.</li>
                            <li>Lorem ipsum dolor sit.</li>
                            <li>Lorem, ipsum.</li>
                            <li>Lorem, ipsum.</li>
                        </ul>
                        <div class="btn-wrap">
                            <a href="#" class="btn-buy">Buy Now</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section--><!-- End Pricing Section -->
    <!-- ======= My Blog Section ======= -->
    <section id="blog" class="blog">
        <div class="container">
            <div class="section-title wow fadeInDown animated" data-wow-duration="2s">
                <span>Blog</span>
                <h2>Blog</h2>
                <p>{{$user->adult != null ? $user->adult->blog : ''}}</p>
            </div>

               @livewire('ui.blog',['userId' => $user->id])

        </div>
    </section>
    <!-- End My Blog Section -->

    <!-- ======= Contact Me Section ======= -->
    <section id="contact" class="contact">
        <div class="container wow fadeInLeftBig animated" data-wow-duration="1.5s">
            <div class="section-title wow fadeInDownBig animated" data-wow-duration="2s">
                <span>İletişim</span>
                <h2>İletişim</h2>
                <p>{{$user->adult != null ? $user->adult->contact : ''}}</p>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-12 wow bounceInDown animated" data-wow-duration="2s">
                            <div class="info-box m-0">
                                <i class="fas fa-share-alt"></i>
                                <h3>Sosyal Medya</h3>
                                <div class="social-links">
                                    <a target="_blank" href="{{$user->userDetail->twitter}}" class="twitter"><i class="fab fa-twitter"></i></a>
                                    <a target="_blank" href="{{$user->userDetail->github}}" class="btn-github"><i class="fab fa-github"></i></a>
                                    <a target="_blank" href="{{$user->userDetail->facebook}}" class="facebook"><i class="fab fa-facebook"></i></a>
                                    <a target="_blank" href="{{$user->userDetail->instagram}}" class="instagram"><i class="fab fa-instagram"></i></a>
                                    <a target="_blank" href="{{$user->userDetail->linkedin}}" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 wow bounceInLeft animated" data-wow-duration="2s">
                            <div class="info-box">
                                <i class="fas fa-envelope"></i>
                                <h3>Email</h3>
                                <p>{{$user->email}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 wow bounceInRight animated" data-wow-duration="2s">
                            <div class="info-box">
                                <i class="fas fa-phone-alt"></i>
                                <h3>Telefon</h3>
                                <p>{{$user->phone}}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow bounceIn animated" data-wow-duration="2s">
                    <form id="user-contact-form" onsubmit="send();return false" class="email-form">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="text" name="name" class="form-control" placeholder="İsminiz" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <input class="form-control"  type="email" name="email" placeholder="Email"
                                       required="">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="subject"  placeholder="Konu">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" name="message" rows="6" placeholder="Mesajınız" required></textarea>
                        </div>
                        <div class="text-center"><button type="submit">Gönder</button></div>
                    </form>
                </div>
            </div>
        </div>
    </section><!-- End Contact Me Section -->

    <section>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="map">
                        <iframe src="{{$user->adult != null ? $user->adult->map : ''}}"
                            style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="container wow flipInX animated" data-wow-duration="2s">
            <h3>{{$user->full_name}}</h3>
            <p>{{$user->adult != null ? $user->adult->me : ''}}</p>
            <div class="social-links">
                <a target="_blank" href="{{$user->userDetail->twitter}}" class="twitter"><i class="fab fa-twitter"></i></a>
                <a target="_blank" href="{{$user->userDetail->facebook}}" class="facebook"><i class="fab fa-facebook-f"></i></a>
                <a target="_blank" href="{{$user->userDetail->instagram}}" class="instagram"><i class="fab fa-instagram"></i></a>
                <a target="_blank" href="{{$user->userDetail->skype}}" class="google-plus"><i class="fab fa-skype"></i></a>
                <a target="_blank" href="{{$user->userDetail->linkedin}}" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="copyright">
                Copyright© &nbsp;<script>
                    document.write(new Date().getFullYear())
                </script><a> benkimmiyim </a>&nbsp;&nbsp;<i class="fa fa-heart wow pulse" data-wow-iteration="infinite"
                                                               data-wow-duration="500ms"></i>&nbsp;&nbsp; Tüm Haklara Sahiptir
            </div>
        </div>
    </footer><!-- End Footer -->

    </main><!-- End main -->

    <script>
        function send(){
            axios({
                method : 'post',
                url : '{{route('ui.contact.send')}}',
                data : $('#user-contact-form').serialize()
            }).then(res=>{
                toastr.success('Mesajınız Başarıyla Gönderildi')
                document.getElementById('user-contact-form').reset()
                console.log(res)
            }).catch(err=>{
                if (err.response.status == 500){
                    toastr.error('Sistemsel bir hata meydana geldi')
                }
                if (err.response.status == 400){
                    toastr.warning(err.response.data)
                }
            })
        }
    </script>
@endsection

