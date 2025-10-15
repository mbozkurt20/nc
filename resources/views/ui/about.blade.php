@extends('ui.layouts.app')
@section('content')
    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img">
                        <img class="img-fluid" src="/ui/asset/img/about-1.jpg" alt="">
                        <img class="img-fluid" src="/ui/asset/img/about-2.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h4 class="section-title">Hakkımda</h4>
                    <p>
                        {!! ($user->resume != null ? $user->resume->resume : '') !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Feature Start -->
    @if($user->resume != null)
        <div class="container-xxl py-5 mt-5">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <h4 class="section-title mb-4">Eğitimler</h4>
                        <div class="row g-4">
                            @foreach(json_decode($user->resume->education) as $education)
                                <div class="col-12">
                                    <div class="d-flex align-items-start">
                                        <img class="flex-shrink-0" src="/ui/asset/img/icons/icon-2.png" alt="Icon">
                                        <div class="ms-4">
                                            <h3>{{$education->education}}</h3>
                                            <p class="mb-0">
                                                {{$education->edudetail}}
                                            </p>
                                            <p>{{$education->edutime}} - {{$education->educity}}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach


                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="feature-img">
                            <img class="img-fluid" src="/ui/asset/img/about-2.jpg" alt="">
                            <img class="img-fluid" src="/ui/asset/img/about-1.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="resume-item">
            <h4>Eğitim Bilgisi Bulunmamaktadır.</h4>
        </div>
    @endif
@endsection
