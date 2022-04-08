@extends('ui.dark.layouts.app')
@section('content')
    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center">
                <h2>Proje İçeriği</h2>
                <ol>
                    <li><a href="{{url('/')}}">Anasayfa</a></li>
                    <li><a href="index.html#portfolio">Portföy</a></li>
                    <li>Proje Detay</li>
                </ol>
            </div>

        </div>
    </section><!-- Breadcrumbs Section -->

    <!-- ======= Portfolio Details Section ======= -->
    <section id="portfolio-details" class="portfolio-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="portfolio-details-slider swiper">
                        <div class="swiper-wrapper align-items-center">
                            <div class="swiper-slide">
                                <img src="assets/img/portfolio/portfolio-details-1.jpg" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/img/portfolio/portfolio-details-2.jpg" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/img/portfolio/portfolio-details-3.jpg" alt="">
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="portfolio-info">
                        <h3>Project information</h3>
                        <ul>
                            <li><strong>Category</strong>: Web design</li>
                            <li><strong>Client</strong>: ASU Company</li>
                            <li><strong>Project date</strong>: 01 March, 2020</li>
                            <li><strong>Project URL</strong>: <a href="#">www.example.com</a></li>
                        </ul>
                    </div>
                    <div class="portfolio-description">
                        <h2>This is an example of portfolio detail</h2>
                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta incidunt laudantium dolore totam ad repudiandae recusandae velit numquam, provident sit iusto quidem eius distinctio ex debitis quasi temporibus cum beatae.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Portfolio Details Section -->
    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="container">
            <h3>Alex Smith</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi soluta perferendis maiores ullam beatae
                inventore!</p>
            <div class="social-links">
                <a href="javascript:void(0)" class="twitter"><i class="fab fa-twitter"></i></a>
                <a href="javascript:void(0)" class="facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="javascript:void(0)" class="instagram"><i class="fab fa-instagram"></i></a>
                <a href="javascript:void(0)" class="google-plus"><i class="fab fa-skype"></i></a>
                <a href="javascript:void(0)" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="copyright">
                Copyright© &nbsp;<script>
                    document.write(new Date().getFullYear())
                </script><a> Avs Technolabs </a>&nbsp;&nbsp;<i class="fa fa-heart wow pulse" data-wow-iteration="infinite"
                                                               data-wow-duration="500ms"></i>&nbsp;&nbsp;All
                rigths reserved
            </div>
        </div>
    </footer><!-- End Footer -->
@endsection
