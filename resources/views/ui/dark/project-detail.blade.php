@extends('ui.dark.layouts.app')
@section('content')
    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center">
                <h2>Proje Detayı</h2>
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
                           @forelse(json_decode($project->images) as $image)
                                <div class="swiper-slide">
                                    <img src="{{asset('storage/projects/'.$image)}}" alt="">
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="portfolio-info">
                        <h3>Proje Bilgileri</h3>
                        <ul>
                            <li><strong>Kategori / Proje İsmi</strong>: {{$project->category}}</li>
                            <li><strong>Proje Sahipliği</strong>: {{$project->client}}</li>
                            <li><strong>Proje Tarihi</strong>: {{date('d-m-Y H:i',strtotime($project->created_at))}}</li>
                            <li><strong>Proje URL</strong>: <a target="_blank" href="{{$project->url}}"><small>{{$project->url ? $project->url : 'Bulunmuyor'}}</small></a></li>
                        </ul>
                    </div>
                    <div class="portfolio-description">
                        <h2>{{$project->category}}</h2>
                        <p>
                            {{$project->description}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Portfolio Details Section -->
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
@endsection
