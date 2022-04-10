<div>
    <div class="card">
        <div class="card-body">
            <img style="height: auto;width: 100%" src="{{asset('storage/blog/'.$blog->image)}}" alt="">
            <br>
            <br>
            <h4 class="card-title">{{$blog->title}}</h4>
            <div class="media">
                <div class="avatar mr-50">
                    <img src="{{\App\Helpers\UserHelper::profileImage()}}" alt="Avatar" width="24" height="24" />
                </div>
                <div class="media-body">
                    <small class="text-muted mr-25"></small>
                    <small><a href="javascript:void(0);" class="text-body">{{auth()->user()->full_name}}</a></small>
                    <span class="text-muted ml-50 mr-25">|</span>
                    <small class="text-muted">{{\Date\format($blog->created_at)}}</small>
                </div>
            </div>
            <div class="my-1 py-25">
                @forelse($blog->tags as $tag)
                    <a href="javascript:void(0);">
                        <div class="badge badge-pill badge-light-{{$color[rand(0,4)]}} mr-50">{{$tag->tag}}</div>
                    </a>
                @empty
                    <a href="javascript:void(0);">
                        <div class="badge badge-pill badge-light-danger mr-50">Etiket Bulunmuyor...</div>
                    </a>
                @endforelse
            </div>
            <p class="card-text mb-2">
                {!! $blog->description !!}
            </p>


            <hr class="my-2" />
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">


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
                            <i class="{{BlogState\saved($blog->id )}} font-medium-5 text-body align-middle"></i>
                        </a>
                    </div>

                </div>
                <div class="dropdown blog-detail-share">
                    <i data-feather="share-2" class="font-medium-5 text-body cursor-pointer" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="javascript:void(0);" class="dropdown-item py-50 px-1">
                            <i data-feather="github" class="font-medium-3"></i> Github
                        </a>
                        <a href="javascript:void(0);" class="dropdown-item py-50 px-1">
                            <i data-feather="facebook" class="font-medium-3"></i> Facebook
                        </a>
                        <a href="javascript:void(0);" class="dropdown-item py-50 px-1">
                            <i data-feather="twitter" class="font-medium-3"></i> Twitter
                        </a>
                        <a href="javascript:void(0);" class="dropdown-item py-50 px-1">
                            <i data-feather="linkedin" class="font-medium-3"></i> Linkedn
                        </a>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <h3 class="section-label mt-25 card card-body">Yorumlar</h3>

    @if(empty($comments))
        <div style="height: 500px;overflow-y: scroll">
            @forelse($comments as $commentData)
                <div class="card card-body">
                    <h6>
                        <img style="height: 5vh;width: auto" src="https://thumbs.dreamstime.com/b/default-avatar-profile-image-vector-social-media-user-icon-potrait-182347582.jpg" alt="">
                        {{$commentData->userData($commentData->email)->full_name}}
                    </h6>
                    <p class="mx-2">{{$commentData->message}}</p>
                </div>
            @empty
                <p>Yorum Bulunmuyor...</p>
            @endforelse
        </div>
    @else
        <p class="text-center">Yorum Bulunmuyor...</p>
    @endif
</div>
