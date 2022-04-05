<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use App\Models\User\Blog\Blog;
use App\Models\User\Blog\BlogTags;
use Livewire\Component;
use Livewire\WithPagination;

class AdultBlog extends Component
{

    public $content = "";
    public $type;
    public $slug;

    use WithPagination;
    protected  $paginationTheme = 'bootstrap';

    public function render()
    {
        $blog = Blog::where('active',true)->where('status',1);

        switch ($this->type){

            case 'tag' :
                $blogs = BlogTags::where('tag',str_replace("-", " ",$this->slug))->pluck('blog_id');
                $blogs = $blog->whereIn('id',$blogs)->paginate(8);
                break;
            case 'blogger' :
                $user = User::where('username',$this->slug)->where('status',true)->first();
                $blogs = Blog::where('active',true)->where('status',1)->where('user_id',$user->id)->paginate(8);
                break;
            default :
                $blogs = Blog::where('active',1)->where('status',1)->orderByDesc('created_at')->limit(1)->paginate(4);
        }

        $results = Blog::where('title','LIKE',"%$this->content%")->where('active',1)->where('status',1)->paginate(8);
        $recentPosts = Blog::orderByDesc('created_at')->where('active',1)->where('status',1)->limit(4)->get();

        $color = ['danger','warning','success','primary','info'];

        return view('livewire.user.adult-blog', compact('blogs','color','recentPosts','results'));
    }

}
