<?php

namespace App\Http\Controllers\Ui;

use App\Models\User;
use App\Models\User\Blog\BlogComment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UiController extends Controller
{

    public function index()
    {
        $user = User::find(1);

        $result = $user && $user->adult ? json_decode($user->adult->skills) : [];

        $skills = $user && $user->adult ? $result : [];

        return view('ui.index',compact('skills','user'));
    }
    public function projects()
    {
        $user = User::find(1);

        $result = $user->adult ? json_decode($user->adult->skills) : [];

        $skills = $user->adult ? $result : [];

        return view('ui.projects',compact('skills','user'));
    }
    public function about()
    {
        $user = User::find(1);

        $result = $user->adult ? json_decode($user->adult->skills) : [];

        $skills = $user->adult ? $result : [];

        return view('ui.about',compact('skills','user'));
    }

    public function contactForm(Request $request){

        $validator = Validator::make($request->all(),[
           'name' => 'required',
           'email' => 'required',
           'message' => 'required',
        ]);

        if ($validator->fails()){
            $messages = $validator->messages();
            $errors = $messages->all();
            return response()->json($errors,400);
        }

        $data = new User\UserContact();
        $data->name = $request->name;
        $data->subject = $request->subject;
        $data->email = $request->email;
        $data->content = $request->message;
        $data->save();

        return response()->json($data);
    }

    public function blogDetail($slug)
    {
        if (! User\Blog\Blog::where('status',true)->where('active',true)->exists()){
            return back();
        }

        $blog = User\Blog\Blog::where('slug',$slug)->first();
        $user = $blog->userData;

        return view('ui.dark.blog-detail',compact('blog','user'));
    }

    public function blogComment(Request $request){

        $validator = Validator::make($request->all(),[
           'blog_id'  => 'required',
           'name'  => 'required',
           'email'  => 'required',
           'message'  => 'required',
        ]);

        if ($validator->fails()){
            return response()->json($validator->errors()->messages(),400);
        }

        $blogComment = new BlogComment();
        $blogComment->blog_id = $request->blog_id;
        $blogComment->name = $request->name;
        $blogComment->email = $request->email;
        $blogComment->subject = $request->subject;
        $blogComment->message = $request->message;
        $blogComment->save();
    }

    public function portfolio($username)
    {
        $user = User::where('username',$username)->first();

        $result = $user->adult ? json_decode($user->adult->skills) : [];

        $skills = $user->adult ? $result : [];
        return view('ui.dark.index',compact('user','skills'));
    }

    public function projectDetail($slug){
        $project = User\UserProject::where('slug',$slug)->first();

        $user = $project->userData;

        return view('ui.dark.project-detail',compact('project','user'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
