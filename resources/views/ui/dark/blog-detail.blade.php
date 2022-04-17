@extends('ui.dark.layouts.app')
@section('content')

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center">
                <h2>Blog Detay</h2>
                <ol>
                    <li><a href="index.html">Anasayfa</a></li>
                    <li><a href="index.html#blog">Blog</a></li>
                    <li>Blog Detay</li>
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
                            @foreach(json_decode($blog->images) as $image)
                                <div class="swiper-slide">
                                    <img src="{{asset('storage/blog/'.$image)}}" alt="">
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="portfolio-info">
                        <h3>{{\Date\formatDate($blog->created_at)}}</h3>
                        <ul>
                            <li>Etiketler</li>
                           @forelse($blog->tags as $tag)
                                <li>- {{$tag->tag}}</li>
                            @empty
                            @endforelse

                        </ul>
                    </div>
                    <div class="portfolio-description">
                        <h2>{{$blog->title}}</h2>
                        <p>{!! $blog->description !!}</p>
                    </div>
                </div>
                <div class="col-lg-12">
                    <form id="comment-form" onsubmit="comment();return false" class="email-form">
                        <input hidden value="{{$blog->id}}" name="blog_id" type="text">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input value="{{auth()->check() ? auth()->user()->full_name : ''}}" type="text" name="name" class="form-control" id="name" placeholder="İsminiz" required="">
                                </div>
                                <div class="form-group">
                                    <input value="{{auth()->check() ? auth()->user()->email : ''}}" class="form-control" id="contact-email" type="email" name="email" placeholder="Email" required="">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Konu" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Mesajınız" required=""></textarea>
                                </div>
                            </div>
                            <div class="text-center"><button type="submit">Mesajı Gönder</button></div>
                        </div>
                    </form>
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
    <script>
        function comment(){
            axios({
                method : 'post',
                'url' : '{{route('blog.comment')}}',
                data : $('#comment-form').serialize()
            }).then(res => {
                console.log(res)
                document.getElementById('comment-form').reset()
                toastr.success('Mesajınız Gönderildi');
            }).catch((err) => {
                console.log({error : err});
                if (err.response.status == 400){
                    toastr.warning();
                }
                if (err.response.status == 500){
                    toastr.danger('Sistemsel Bir Hata Meydana Geldi');
                }

            })
        }
    </script>
@endsection
