<?php

namespace App\Http\Livewire\User;

use App\Models\Blog\Blog;
use App\Models\Blog\BlogLike;
use App\Models\Blog\BlogSave;
use App\Models\Blog\BlogUnlike;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Recorded extends Component
{
    public string $content = "";

    use WithPagination;
    protected string $paginationTheme = 'bootstrap';

    public function saved($blogId){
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
        $favorites = BlogSave::where('user_id',auth()->id())->pluck('blog_id');
        $results = Blog::where('title','LIKE',"%$this->content%")->where('active',1)->whereIn('id',$favorites)->where('status',1)->paginate(6);

        $color = ['danger','warning','success','primary','info'];
        $blogs = Blog::where('active',1)->where('status',1)->whereIn('id',$favorites)->orderByDesc('created_at')->limit(1)->paginate(6);
        return view('livewire.recorded',compact('results','blogs','color'));
    }
}
