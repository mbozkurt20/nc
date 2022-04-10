<?php

namespace App\Http\Livewire\User;


use App\Models\User\Blog\Blog;
use App\Models\User\Blog\BlogComment;
use App\Models\User\Blog\BlogSave;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Livewire\Component;

class ShowBlog extends Component
{
    public $blog;
    public $color;
    public $comments;

    protected $listeners = ['comments' => 'comments'];

    public function comments($blogId){
        $this->comments = BlogComment::where('blog_id',$blogId)->where('confirm',1)->orderBy('created_at','asc')->get();
    }

    public function saved($blogId){
        if (!Auth::check()){
            return Redirect::to('/login');
        }
        $authId = Auth::id();
        if (BlogSave::where('blog_id',$blogId)->where('user_id',$authId)->exists()){
            $data =  BlogSave::where('blog_id',$blogId)->where('user_id',$authId)->first();
            $data->delete();

            $blog = Blog::find($blogId);
            $blog->save_count--;
            $blog->update();
        }else{
            $blogLike = new BlogSave();
            $blogLike['user_id'] = $authId;
            $blogLike['blog_id'] = $blogId;
            $blogLike->save();

            $blog = Blog::find($blogId);
            $blog->save_count++;
            $blog->update();
        }
    }

    public function render()
    {
        return view('livewire.user.show-blog');
    }
}
