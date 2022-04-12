<div class="row justify-content-center">
    @forelse($blogs as $blog)
        <div class="col-xl-4 col-sm-6">
            <div class="blog-post">
                <div class="blog-thumb">
                    <a href="{{route('blog.detail',$blog->slug)}}"><img style="height: 35vh;width: auto" src="{{asset('storage/blog/'.$blog->image)}}" alt=""></a>
                </div>
                <div class="down-content">
                    <!--span>Nature</span-->
                    <a href="{{route('blog.detail',$blog->slug)}}">
                        <h4>{{$blog->title}}</h4>
                    </a>
                    <ul class="post-info">
                        <li><i class="fa fa-tags"></i> {{$blog->keywords($blog->id)}} </li>
                        <li><a href="{{route('blog.detail',$blog->slug)}}">{{$blog->userData->full_name}}</a></li>
                        <li><a href="{{route('blog.detail',$blog->slug)}}">{{\Date\formatDate($blog->created_at)}}</a></li>
                    </ul>
                    {{substr($blog->description,0,120)}}
                </div>
            </div>
        </div>
    @empty
        <h6 class="text-center">Blog Bulunmamaktadır...</h6>
    @endforelse
    <div class="col-lg-12">
        <ul class="page-numbers" style="">
            {{isset($blogs) ? $blogs->links() : ' '}}
        </ul>
    </div>
        <style>
            .page-item.active .page-link {
                width: 30px;
                padding: 2%;
                height: 30px;
                display: inline-block;
                text-align: center;
                line-height: 30px;
                font-size: 15px;
                color: white;
                border: 1px solid #ff651c;
                font-weight: 500;
                transition: all .3s;
                border-radius: 5px;
                background-color: #ff651c !important;
            }

            button.page-link{
                background: transparent;
                padding: 2%;
                text-decoration: none;
                width: 30px;
                height: 30px;
                display: inline-block;
                text-align: center;
                line-height: 30px;
                font-size: 15px;
                color: #888;
                border: 1px solid #ff651c;
                font-weight: 500;
                transition: all .3s;
                border-radius: 5px;
            }
            li span.page-link{
                background: transparent !important;
                padding: 2%;
                text-decoration: none;
                width: 30px;
                height: 30px;
                display: inline-block;
                text-align: center;
                line-height: 30px;
                font-size: 15px;
                color: #888;
                border: 1px solid #ff651c !important;
                font-weight: 500;
                transition: all .3s;
                border-radius: 5px;
            }

        </style>
</div>
