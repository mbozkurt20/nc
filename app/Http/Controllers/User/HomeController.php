<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use App\Models\Blog\Blog;
use App\Models\User\UserAbout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        return view('user/home');
    }

    public function example(){
        return view('user/portfolio/example');
    }

    public function adultInformation(){
        return view('user.portfolio.adultInformation');
    }


    public function resume(){
        return view('user/portfolio/resume');
    }

    public function about(){
        return view('user.portfolio.about');
    }

    public function aboutSave(Request $request){

        $validator = Validator::make($request->all(),[
            'about' => 'required',
            'gender' => 'required',
            'birth_date' => 'required',
            'freelance' => 'required',
            'level' => 'required',
        ]);

        if ($validator->fails()){
            return response()->json($validator->errors(),400);
        }

        $authId = Auth::id();

        if (! UserAbout::where('user_id',$authId)->exists()){
            $about = new UserAbout();
        }else{
            $about = UserAbout::where('user_id', $authId)->first();
        }

        $about->user_id = $authId;
        $about->about = $request->about;
        $about->gender = $request->gender;
        $about->birth_date = $request->birth_date;
        $about->web = $request->web;
        $about->city = $request->city;
        $about->freelance = $request->freelance;
        $about->level = $request->level;
        $about->skills = json_encode($request->skills);

        if (! UserAbout::where('user_id',$authId)->exists()){
            if ($request->hasFile('image')){
                $image = $request->file('image');
                $fileName = rand(1111,9999).''.time().'-'.rand(1000,9999).'.'.$image->extension();
                $image->move(storage_path('app/public/about'),$fileName);
                $about->image = $fileName;
            }else{
                return response()->json('Hakkımda görseli boş geçilemez',400);
            }
        }else{
            if ($request->hasFile('image')){
                $image = $request->file('image');
                $fileName = rand(1111,9999).''.time().'-'.rand(1000,9999).'.'.$image->extension();
                $image->move(storage_path('app/public/about'),$fileName);
                $about->image = $fileName;
            }
        }

        if (! UserAbout::where('user_id',$authId)->exists()){
            $about->save();
        }else{
            $about->update();
        }


       return response()->json($about,201);
    }


    public function mySkills(){
        return view('user.portfolio.mySkills');
    }

    public function userService(Request $request){
        dd($request->all());
    }

    public function resumeSave(Request $request){
        dd($request->all());
    }
}
