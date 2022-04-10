<div xmlns:wire="http://www.w3.org/1999/xhtml">
    <div class="content-detached content-left">
        <div class="content-body">
            <!-- Blog List -->
            <div class="blog-list-wrapper">
                <div class="row">
                    @if(isset($content) && $content != "")
                        @foreach($results as $result)
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <a target="_blank" href="{{route('blog.detail',$result->id)}}">
                                        <img class="card-img-top img-fluid"
                                             src="{{asset('storage/blog/'.$result->image)}}" alt="Blog Post pic"/>
                                    </a>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a target="_blank" href="{{route('blog.detail',$result->id)}}"
                                               class="blog-title-truncate text-body-heading">{{$result->title}}</a>
                                        </h4>
                                        <div class="media">
                                            <div class="avatar mr-50">
                                                <img src="{{\App\Helpers\UserHelper::profileImage()}}" alt="Avatar"
                                                     width="24" height="24"/>
                                            </div>
                                            <div class="media-body">
                                                <small class="text-muted mr-25"></small>
                                                <small><a href="javascript:void(0);"
                                                          class="text-body">{{$result->userData->full_name}}</a></small>
                                                <span class="text-muted ml-50 mr-25">|</span>
                                                <small
                                                    class="text-muted">{{\App\Helpers\systemHelper::timeConvert($result->created_at)}}</small>
                                            </div>
                                        </div>
                                        <div class="my-1 py-25">
                                            @forelse($result->tags as $tag)
                                                <a href="javascript:void(0);">
                                                    <div
                                                        class="badge badge-pill badge-light-{{$color[rand(0,4)]}} mr-50">{{$tag->tag}}</div>
                                                </a>
                                            @empty
                                            @endforelse
                                        </div>
                                        <hr/>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="page-blog-detail.html#blogComment">
                                                <div class="d-flex align-items-center">
                                                    <i data-feather="message-square"
                                                       class="font-medium-1 text-body mr-50"></i>
                                                    <span class="text-body font-weight-bold">{{$result->comments->count()}} Yorum</span>
                                                </div>
                                            </a>
                                            <a target="_blank" href="{{route('blog.detail',$result->id)}}"
                                               class="font-weight-bold">Daha Fazlası</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @forelse($blogs as $blog)
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <a target="_blank" href="{{route('blog.detail',$blog->id)}}">
                                        <img class="card-img-top img-fluid"
                                             src="{{asset('storage/blog/'.$blog->image)}}" alt="Blog Post pic"/>
                                    </a>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a target="_blank" href="{{route('blog.detail',$blog->id)}}"
                                               class="blog-title-truncate text-body-heading">{{$blog->title}}</a>
                                        </h4>
                                        <div class="media">
                                            <div class="avatar mr-50">
                                                <img src="{{\App\Helpers\UserHelper::profileImage()}}" alt="Avatar"
                                                     width="24" height="24"/>
                                            </div>
                                            <div class="media-body">
                                                <small class="text-muted mr-25"></small>
                                                <small><a href="javascript:void(0);"
                                                          class="text-body">{{$blog->userData->full_name}}</a></small>
                                                <span class="text-muted ml-50 mr-25">|</span>
                                                <small
                                                    class="text-muted">{{\App\Helpers\systemHelper::timeConvert($blog->created_at)}}</small>
                                            </div>
                                        </div>
                                        <div class="my-1 py-25">
                                            @forelse($blog->tags as $tag)
                                                <a href="javascript:void(0);">
                                                    <div
                                                        class="badge badge-pill badge-light-{{$color[rand(0,4)]}} mr-50">{{$tag->tag}}</div>
                                                </a>
                                            @empty
                                            @endforelse
                                        </div>
                                        <hr/>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" wire:click="like({{$blog->id}})" class="mr-50">
                                                    <i class="{{BlogState\like($blog->id )}} font-medium-5 text-body align-middle"></i>
                                                </a>
                                                <a href="javascript:void(0);" wire:click="like({{$blog->id}})">
                                                    <div class="text-body align-middle">{{$blog->like_count}}</div>
                                                </a>
                                            </div>

                                            <div class="mx-2 d-flex align-items-center">
                                                <a href="javascript:void(0);" class="mr-50" wire:click="unLike({{$blog->id}})">
                                                    <i class="{{BlogState\unLike($blog->id )}} font-medium-5 text-body align-middle"></i>
                                                </a>
                                                <a href="javascript:void(0);" wire:click="unLike({{$blog->id}})">
                                                    <div class="text-body align-middle">{{$blog->unlike_count}}</div>
                                                </a>
                                            </div>

                                            <div class="d-flex align-items-center mr-1">
                                                <a href="javascript:void(0);" class="mr-50">
                                                    <i class="fa fa-comments-o font-medium-5 text-body align-middle"></i>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <div class="text-body align-middle">{{$blog->comment_count}}</div>
                                                </a>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="mr-50" wire:click="saved({{$blog->id}})">
                                                    <i class="{{BlogState\saved($blog->id )}} font-medium-5 text-body align-middle"></i>
                                                </a>
                                                <a href="javascript:void(0);" wire:click="saved({{$blog->id}})">
                                                    <div class="text-body align-middle">{{$blog->save_count}}</div>
                                                </a>
                                            </div>
                                            <br>
                                            <div class="d-flex align-items-center">
                                            <a target="_blank" href="{{route('blog.detail',$blog->id)}}"
                                               class="font-weight-bold">Daha Fazlası</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="card card-body">
                                <h4 class="text-center">Kaydedilen Blog Bulunmuyor...</h4>
                            </div>
                        @endforelse
                            @endif
                </div>
                <!-- Pagination -->
                <div class="row">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            {{ isset($blogs) ? $blogs->links() : $results->links() }}
                        </nav>
                    </div>
                </div>
                <!--/ Pagination -->
            </div>
            <!--/ Blog List -->

        </div>
    </div>
    <div class="sidebar-detached sidebar-right">
        <div class="sidebar">
            <div class="blog-sidebar my-2 my-lg-0">
                <!-- Search bar -->
                <form method="get">
                    <div class="blog-search">
                        <div class="input-group input-group-merge">
                            <input type="text" wire:model="content" class="form-control" placeholder="Burada Ara"/>
                            <div class="input-group-append">
                               <span class="input-group-text cursor-pointer">
                                    <i data-feather="search"></i>
                               </span>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="mt-2" wire:loading>Blog Aranıyor...</div>
                <div wire:loading.remove></div>

            </div>
        </div>
    </div>
    <script type="text/javascript"> window.paceOptions = { ajax: { trackMethods: ['GET', 'POST', 'DELETE', 'PUT', 'PATCH'], ignoreURLs: ['{{route('blog.recommended')}}'] } } </script>

</div>
