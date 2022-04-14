<div class="row row--30 mt_dec--80">

@foreach($users as $user)
    <!-- Start Single Demo  -->
        <div class="col-xl-4 col-md-6 col-12">
            <div class="single-demo">
                <div class="thumbnail">
                    <div class="card" style="height: 55vh">
                        <div style="background-size: cover ;border: none;height: 25vh;background-image: url('{{$user->adult != null ?  asset('storage/adultInformation/'.$user->adult->background) : 'https://images.pexels.com/photos/208494/pexels-photo-208494.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940'}}')">
                            <h6 style="margin-left: 5vw;margin-top: 5vh">{{$user->full_name}}</h6>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <img style="background-size: cover;height: 18vh;margin-left: 2vw;margin-top: 3vh" src="{{$user->about->image != null ? asset('storage/about/'.$user->about->image) : ''}}" alt="">
                            </div>
                            <div class="col-md-2"></div>
                            <div class="col-md-6">
                                <br>
                                <p style="color: black;font-size: small"><strong>Hakkımda</strong></p>
                                <p style="font-size: x-small">{{($user->resume != null ? $user->resume->resume : '')}}</p>
                            </div>
                        </div>

                    </div>

                    <a target="_blank"
                       href="{{route('portfolio',$user->username)}}"
                       class="preview-btn">
                        <span class="rn-btn">Görüntüle</span>
                    </a>
                </div>
                <div class="content">
                    <h3 class="title">
                        <a href="{{route('portfolio',$user->username)}}">{{$user->job}} <i class="feather-arrow-up-right"></i></a>
                    </h3>
                </div>
            </div>
        </div>
        <!-- End Single Demo  -->
    @endforeach

    {{$users->links()}}
</div>
