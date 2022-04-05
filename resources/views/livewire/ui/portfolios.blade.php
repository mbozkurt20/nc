<div class="row row--30 mt_dec--80">

@foreach($users as $user)
    <!-- Start Single Demo  -->
        <div class="col-xl-4 col-md-6 col-12">
            <div class="single-demo">
                <div class="thumbnail">
                    <img class="w-100"
                         src="ui/assets/images/preview/fitness-instructor-white-version.png"
                         alt="Personal Portfolio Images">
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
