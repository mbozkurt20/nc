@extends('Backend/User/layouts/contentLayoutMaster')
@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">İçerik Detayı</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('user.home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">Detay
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

                        <!-- Blog Comment -->
                        <div class="col-12 mt-1" id="blogComment">
                            <h6 class="section-label mt-25">İçerik Verileri</h6>
                            <div class="card">
                                <div class="card-header d-flex justify-content-between pb-0">
                                    <div class="dropdown chart-dropdown">
                                        <button
                                            class="btn btn-sm border-0 dropdown-toggle p-50"
                                            type="button"
                                            id="dropdownItem4"
                                            data-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false">
                                            <p class="alert-success">Yayın Tarihi <br> {{date('d-m-Y H:i:s',strtotime($blog->created_at))}}  </p>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-10 col-12 d-flex justify-content-center">
                                            <div id="support-tracker-chart"></div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <div class="text-center">
                                            <i data-feather="eye"></i>
                                            <p class="card-text mb-50">Görüntüleme</p>
                                            <span class="font-large-1 font-weight-bold">{{$blog->read_count}}</span>
                                        </div>
                                        <div class="text-center">
                                            <i data-feather="file-plus"></i>
                                            <p class="card-text mb-50">Kaydetme</p>
                                            <span class="font-large-1 font-weight-bold">{{$blog->save_count}}</span>
                                        </div>
                                        <div class="text-center">
                                            <i data-feather="message-square"></i>
                                            <p class="card-text mb-50">Yorum Sayısı</p>
                                            <span class="font-large-1 font-weight-bold">{{$blog->comment_count}}</span>
                                        </div>
                                        <div class="text-center">
                                            <i data-feather="code"></i>
                                            <p class="card-text mb-50">Paylaşım Süresi</p>
                                            <span
                                                class="font-large-1 font-weight-bold">{!! $data['diff'] == 0 ? $data['diff'].' Gün'.'<br><small class="alert-warning">Yazınız bugün yayınlanmış.</small>' : $data['diff'].' Gün' !!}</span>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                            </div>
                        </div>
                        <!--/ Blog Comment -->

                        <!-- Leave a Blog Comment -->
                        <div class="col-12 mt-1">
                            <h6 class="section-label mt-25">Yorum Cevapla</h6>
                            <div style="height: 500px;overflow-y: scroll">
                                @forelse($blog->comments as $commentData)
                                    <div class="card card-body">
                                        <h6><img style="height: 5vh;width: auto"
                                                 src="{{$commentData->userData->image != null ? asset('storage/users/'.$commentData->userData->image) : 'https://thumbs.dreamstime.com/b/default-avatar-profile-image-vector-social-media-user-icon-potrait-182347582.jpg'}}"
                                                 alt=""> {{$commentData->userData->full_name}} <span
                                                style="float: right!important;"> No: {{$commentData->id}}</span></h6>
                                        <p>{{$commentData->comment}}</p>
                                    </div>
                                @empty
                                    <p>Yorum Bulunmuyor...</p>
                                @endforelse
                            </div>
                        </div>
                        <!--/ Leave a Blog Comment -->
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
                                    <textarea name="comment" class="form-control mb-2" rows="4"
                                              placeholder="İçerik"></textarea>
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
                    <div class="blog-recent-posts mt-3">
                        <h6 class="section-label">Son 4 Paylaşımınız</h6>
                        <div class="mt-75">
                            @forelse($fourBlogs as $row)
                                <div class="media mb-2">
                                    <a href="{{route('blog.detail',$row->slug)}}" class="mr-2">
                                        <img class="rounded" src="{{asset('storage/blog/'.$row->image)}}" width="100"
                                             height="70" alt="Recent Post Pic"/>
                                    </a>
                                    <div class="media-body">
                                        <h6 class="blog-recent-post-title">
                                            <a href="{{route('blog.detail',$row->slug)}}" class="text-body-heading">{{$row->title}}</a>
                                        </h6>
                                        <div
                                            class="text-muted mb-0">{{\App\Helpers\systemHelper::timeConvert($row->created_at)}}</div>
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
            function save() {
                axios({
                    method: 'post',
                    url: '{{route('comment.post',$blog->id)}}',
                    data: $('#comment').serialize()
                }).then(res => {
                    toastr.success('Yorumunuz Başarıyla Kaydedildi');
                    Livewire.emit('comment', {{$blog->id}})
                    console.log(res)
                }).catch(err => {
                    console.log({error: err});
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
