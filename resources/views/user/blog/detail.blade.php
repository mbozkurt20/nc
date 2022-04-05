@extends('Backend/User/layouts/contentLayoutMaster')
@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Paylaşım Detayı</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('user.home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">{{$blog->title}}
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-detached content-left">
            <div class="content-body">
                <!-- Blog Detail -->
                <div class="blog-detail-wrapper">
                    <div class="row">
                        <!-- Blog -->
                        <div class="col-12">
                            @livewire('show-blog', ['blog' => $blog,'color' => $color])
                        </div>
                        <!--/ Blog -->
                    </div>
                </div>
                <!--/ Blog Detail -->
                <div style="padding: 5%"></div>
                <div class="col-md-12">
                    <h4>Yorum Yap</h4>
                    <div class="card card-body">
                        <form id="comment" onsubmit="save();return false" class="form">
                            <div class="row">
                                <div class="col-12">
                                    <textarea name="comment" class="form-control mb-2" rows="4" placeholder="İçerik"></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Yorumla</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-detached sidebar-right">
            <div class="sidebar">
                <div class="blog-sidebar my-2 my-lg-0">
                    <!-- Search bar -->
                    <!--div class="blog-search">
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" placeholder="Search here" />
                            <div class="input-group-append">
                                    <span class="input-group-text cursor-pointer">
                                        <i data-feather="search"></i>
                                    </span>
                            </div>
                        </div>
                    </div-->
                    <!--/ Search bar -->

                    <!-- Recent Posts -->
                    <div class="blog-recent-posts mt-3">
                        <h6 class="section-label">Yazılımcının Diğer Paylaşımları</h6>
                        <div class="mt-75">
                            @forelse($fourBlogs as $row)
                                <div class="media mb-2">
                                    <a href="{{route('blog.detail',$row->slug)}}" class="mr-2">
                                        <img class="rounded" src="{{asset('storage/blog/'.$row->image)}}" width="100" height="70" alt="" />
                                    </a>

                                    <div class="media-body">
                                        <h6 class="blog-recent-post-title">
                                            <a href="{{route('blog.detail',$row->slug)}}" class="text-body-heading">{{$row->title}}</a>
                                        </h6>
                                        <div class="text-muted mb-0">{{\App\Helpers\systemHelper::timeConvert($row->created_at)}}</div>
                                    </div>
                                </div>
                            @empty
                                <p>Paylaşım Bulunmuyor...</p>
                            @endforelse
                        </div>
                    </div>
                    <!--/ Recent Posts -->

                    <!-- Categories -->
                    <div class="blog-categories mt-3">
                        <h6 class="section-label">Kategoriler</h6>
                        <div class="mt-1">
                            @forelse($categories as $category)
                                <div class="d-flex justify-content-start align-items-center mb-75">
                                    <a href="javascript:void(0);" class="mr-75">
                                        <div class="avatar bg-light-primary rounded">
                                            <div class="avatar-content">
                                                <i class="fa fa-{{$category->icon != null ? $category->icon : 'exchange'}} avatar-icon font-medium-1"></i>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="{{route('category-list',['category', str_replace(" ","-",$category->name)])}}">
                                        <div class="blog-category-title text-body">{{$category->name}}</div>
                                    </a>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    <!--/ Categories -->

                </div>

            </div>
        </div>
        <script>
            function save(){
                axios({
                    method : 'post',
                    url : '{{route('blog.comment',$blog->id)}}',
                    data : $('#comment').serialize()
                }).then(res=>{
                    toastr.success('Yorumunuz Başarıyla Kaydedildi');
                    Livewire.emit('comment', {{$blog->id}})
                    console.log(res)
                }).catch(err=>{
                    console.log({error : err});
                })
            }

            function commentReply() {
                axios({
                    method: 'post',
                    url: '{{route('blog.commentReply')}}',
                    data: $('#reply-form').serialize()
                }).then(res => {
                    toastr.success('Cevabınız Başarıyla Kaydedildi');
                    document.getElementById('reply-form').reset()
                    console.log(res)
                }).catch(err => {
                    console.log({error: err});
                })
            }
        </script>
    </div>
@endsection
