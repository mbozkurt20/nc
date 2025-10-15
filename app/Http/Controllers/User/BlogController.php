<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\User\Blog\Blog;
use App\Models\User\Blog\BlogComment;
use App\Models\User\Blog\BlogTags;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{

    public function index()
    {
        return view('user.blog.index');
    }

    public function create()
    {

        return view('user.blog.create');
    }

    public function store(Request $request)
    {

        if ($request->tags == null){
            return response()->json('En az bir etiket seçmelisiniz',400);
        }

        $blog = new Blog();
        $blog['user_id'] = Auth::id();
        $blog['title'] = $request->title;
        $blog['slug'] = Str::slug($request->title);
        $blog['status'] = $request->status;
        $blog['description'] = isset($request->description) ? $request->description : ' ';

        if ($request->hasFile('images')){
            $data = [];
            foreach ($request->images as $k => $image){

                $imageName = time().rand(10000,99999).'.'.$image->extension();
                $image->move(storage_path('app/public/blog/'),$imageName);
                array_push($data,$imageName);

                if ($k == 0){
                    $blog['image'] = $imageName;
                }
            }

            $blog['images'] = json_encode($data);

        }else{
          return response()->json('Bloğunuzun ön görseli boş geçilemez!',400);
        }
        $blog->save();

        foreach ($request->tags as $tag){
            $blogTag = new BlogTags();
            $blogTag['blog_id'] = $blog->id;
            $blogTag['tag'] = $tag;
            $blogTag->save();
        }

        return response()->json(__('locale.thanks, post success share'),200);
    }


    public function show($slug)
    {

        $blog = Blog::where('slug',$slug)->where('status',true)->first();
        $fourBlogs = Blog::where('slug','!=',$slug)->where('user_id',Auth::id())->orderByDesc('created_at')->limit(4)->get();
        $comments = BlogComment::where('blog_id',$blog->id)->where('confirm',true)->get();
        $color = ['danger','warning','success','primary','info'];
        $date1 = date('Y-m-d',strtotime($blog->created_at));
        $date2 = date('Y-m-d',strtotime(Carbon::now()));

        $data['diff'] =  $this->dateDiff($date1,$date2);

        $blog->read_count++;
        $blog->update();

        return view('user.blog.show',compact('blog','color','fourBlogs','data','comments'));
    }


    public function edit($id)
    {

        if (Blog::where('user_id',Auth::id())->where('id',$id)->exists()){
            $blog = Blog::find($id);
            $tagTo = BlogTags::where('blog_id',$id)->pluck('tag');
            return view('user.blog.edit',compact('blog','tagTo'));
        }else{
            return back();
        }

    }

    public function update(Request $request,$blogId)
    {

        if ($request->tags == null){
            return response()->json('En az bir etiket seçmelisiniz',400);
        }
        $blog = Blog::find($blogId);
        $blog['user_id'] = Auth::id();
        $blog['title'] = $request->title;
        $blog['slug'] = Str::slug($request->title);
        $blog['status'] = $request->status;
        $blog['description'] = $request->description;

        if ($request->hasFile('image')){
            $image = $request->file('image');
            $name = time().rand(10,15).'.'.$image->extension();
            $image->move(storage_path('app/public/blog/'),$name);
            $blog['image'] = $name;
        }

        $blog->update();

        foreach ( BlogTags::where('blog_id',$blogId)->get() as $t){
            $t->delete();
        }
        foreach ($request->tags as $tag){
            $blogTag =   new BlogTags();
            $blogTag['blog_id'] = $blog->id;
            $blogTag['tag'] = $tag;
            $blogTag->save();
        }

        return response()->json(__('locale.thanks, post success share'),200);
    }

    public function destroy(Blog $blog)
    {
        //
    }

    public function comment(Request $request,$id){
        $user = Auth::user();;
        $data = new BlogComment();
        $data['blog_id'] = $id;
        $data['name'] = $user->full_name;
        $data['email'] = $user->email;
        $data['message'] = $request->comment;
        $data->save();
        return response()->json($data);
    }

    public function commentReply(Request $request){

        $data = new BlogComment();
        $data['blog_id'] = $request->blog_id;
        $data['top_comment_id'] = $request->post_id;
        $data['user_id'] = Auth::id();
        $data['comment'] = $request->message;
        $data->save();
        return response()->json($data);
    }

    //-----------------------------------------
    public function detail($id)
    {
        $blog = Blog::where('id',$id)->first();
        $userID = User::first()->id;
        $fourBlogs = Blog::where('id','!=',$id)->where('user_id',$userID)->orderByDesc('created_at')->limit(4)->get();
        $comments = BlogComment::where('blog_id',$blog->id)->where('confirm',true)->get();
        $color = ['danger','warning','success','primary','info'];
        $date1 = date('Y-m-d',strtotime($blog->created_at));
        $date2 = date('Y-m-d',strtotime(Carbon::now()));

        $data['diff'] =  $this->dateDiff($date1,$date2);

        $blog->read_count++;
        $blog->update();

        return view('user.blog.detail',compact('blog','color','fourBlogs','data','comments'));
    }

    function dateDiff($date1, $date2)
    {
        $date1_ts = strtotime($date1);
        $date2_ts = strtotime($date2);
        $diff = $date2_ts - $date1_ts;
        return round($diff / 86400);
    }

    //önerilenler
    public function recommended(){
        return view('user.blog.list');
    }

    public function download($filename){
        $path = storage_path('app\\public').'\\blog\\'.$filename;
        return response()->download($path);
    }

    public function recorded(){
        return view('user.blog.recorded');
    }



}
