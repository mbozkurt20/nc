<div xmlns:wire="http://www.w3.org/1999/xhtml">
    <div class="content-detached content-left">
        <div class="content-body">
            <!-- Blog List -->
            <div class="blog-list-wrapper">
                <div class="row">
                    @if($content != "")
                        @forelse($results as $result)
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <a target="_blank" href="{{route('blog.detail',$result->slug)}}">
                                        <img class="card-img-top img-fluid"
                                             src="{{asset('storage/blog/'.$result->image)}}" alt="Blog Post pic"/>
                                    </a>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a target="_blank" href="{{route('blog.detail',$result->slug)}}"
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
                                                          class="text-body">{{$result->userData->full_name}}</a></small><br>
                                                <span class="text-muted ml-50 mr-25"> {{\App\Helpers\systemHelper::timeConvert($result->created_at)}}</span>
                                                <small class="text-muted"></small>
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
                                        <div class="d-flex align-items-center mr-1">
                                            <a href="javascript:void(0);" class="mr-50">
                                                <i class="fa fa-comments-o font-medium-5 text-body align-middle"></i>
                                            </a>
                                            <a href="javascript:void(0);">
                                                <div class="text-body align-middle">{{$result->comment_count}}</div>
                                            </a>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <a title="Kaydet" href="javascript:void(0);" class="mr-50" wire:click="saved({{$result->id}})">
                                                <i class="{{BlogState\saved($result->id )}} font-medium-5 text-body align-middle"></i>
                                            </a>
                                        </div>
                                        <hr/>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="card-body">
                                <h4 class="text-center"><strong> {{$content}}</strong> ait içerik bulunamadı... </h4>
                            </div>
                        @endforelse

                    @else
                        @forelse($blogs as $blog)
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <a target="_blank" href="{{route('blog.detail',$blog->slug)}}">
                                        <img class="card-img-top img-fluid" style="height: 30vh;width: auto"  src="{{asset('storage/blog/'.$blog->image)}}" alt="Blog Post pic"/>
                                    </a>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a target="_blank" href="{{route('blog.detail',$blog->slug)}}"
                                               class="blog-title-truncate text-body-heading">{{$blog->title}}</a>
                                        </h4>
                                        <div class="media">
                                            <div class="avatar mr-50">
                                                <img src="{{\App\Helpers\UserHelper::profileImage()}}" alt="Avatar"
                                                     width="24" height="24"/>
                                            </div>
                                            <div class="media-body">
                                                <small class="text-muted mr-25"></small>
                                                <span><a href="javascript:void(0);" class="text-body">{{$blog->userData->full_name}}</a></span><br>
                                                <span class="text-muted ml-50 mr-25">{{\App\Helpers\systemHelper::timeConvert($blog->created_at)}}</span>
                                            </div>
                                        </div>
                                        <div class="my-1 py-25">
                                            @forelse($blog->tags as $tag)
                                                <a href="javascript:void(0);">
                                                    <div class="badge badge-pill badge-light-{{$color[rand(0,4)]}} mr-50">{{$tag->tag}}</div>
                                                </a>
                                            @empty
                                            @endforelse
                                        </div>
                                       <div class="row">
                                           <div class="d-flex align-items-center mr-1">
                                               <a href="javascript:void(0);" class="mr-50">
                                                   <i class="fa fa-comments-o font-medium-5 text-body align-middle"></i>
                                               </a>
                                               <a href="javascript:void(0);">
                                                   <div class="text-body align-middle">{{$blog->comment_count}}</div>
                                               </a>
                                           </div>
                                           <div class="d-flex align-items-center">
                                               <a title="Kaydet" href="javascript:void(0);" class="mr-50" wire:click="saved({{$blog->id}})">
                                                   <i class="{{\BlogState\saved($blog->id )}} font-medium-5 text-body align-middle"></i>
                                               </a>
                                           </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="card-body">
                                <h4 class="text-center"><strong> {{$slug}}</strong> ait içerik bulunamadı... </h4>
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
                <div class="mt-2" wire:loading>İçerik Aranıyor...</div>
                <div wire:loading.remove>
                    <!--/ Search bar -->
                    <!-- Recent Posts -->
                    <div class="blog-recent-posts mt-3">
                        <h6 class="section-label">Son Paylaşımlar</h6>
                        <div class="mt-75">
                            @forelse($recentPosts as $r)
                                <div class="media mb-2">
                                    <a href="{{route('blog.detail',$r->slug)}}" class="mr-2">
                                        <img class="rounded" src="{{asset('storage/blog/'.$r->image)}}" width="100"
                                             height="70" alt="Recent Post Pic"/>
                                    </a>
                                    <div class="media-body">
                                        <h6 class="blog-recent-post-title">
                                            <a href="{{route('blog.detail',$r->slug)}}"
                                               class="text-body-heading">{{$r->title}}</a>
                                        </h6>
                                        <div class="text-muted mb-0">{{\App\Helpers\systemHelper::timeConvert($r->created_at)}}</div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                    <!--/ Recent Posts -->
                </div>

            </div>
        </div>
    </div>
    <script type="text/javascript"> window.paceOptions = { ajax: { trackMethods: ['GET', 'POST', 'DELETE', 'PUT', 'PATCH'], ignoreURLs: ['{{route('blog.recommended')}}'] } } </script>

</div>
