<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use App\Models\User\UserAbout;
use App\Models\User\UserAdultInformation;
use App\Models\User\UserProject;
use App\Models\User\UserResume;
use App\Models\User\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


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

    public function avatar()
    {
        return view('user/avatar');
    }

    public function example()
    {
        return view('user/portfolio/example');
    }

    public function project()
    {
        return view('user/portfolio/projects');
    }

    public function projectSave(Request $request)
    {

        $authId = Auth::id();

        if (!UserProject::where('user_id', $authId)->exists()) {
            $userProject = new UserProject();
        } else {
            $userProject = UserProject::where('user_id', $authId)->first();
        }

        $userProject->user_id = $authId;
        $projects = $request->projects;

        $data = [];
        if ($projects != null){
            foreach ($projects as $project) {
                if (!UserProject::where('user_id', $authId)->exists()) {
                    if (isset($project['image']) && $project['image'] != null) {
                        $image = $project['image'];
                        $imageName = substr(Str::slug($image), 0, 4) . '-' . time() . '.' . $image->extension();
                        $image->move(storage_path('app/public/projects'), $imageName);
                    } else {
                        return response()->json('Ana görsel boş geçilemez', 400);
                    }
                } else {
                    if ($request->image != null){
                        if (isset($project['image']) && $project['image'] != null) {
                            $image = $project['image'];
                            $imageName = substr(Str::slug($image), 0, 4) . '-' . time() . '.' . $image->extension();
                            $image->move(storage_path('app/public/projects'), $imageName);
                        }
                    }else{
                        $imageName = 2;
                    }
                }

                if (!UserProject::where('user_id', $authId)->exists()) {
                    if (isset($project['images']) && $project['images'] != null) {
                        $images = [];
                        foreach ($project['images'] as $img) {
                            $imgName = substr(Str::slug($img->getClientOriginalName()), 0, 4) . '-' . time() . '.' . $img->extension();
                            $img->move(storage_path('app/public/projects'), $imgName);
                            array_push($images, $imgName);
                        }
                    } else {
                        return response()->json('Ana görsel boş geçilemez', 400);
                    }
                } else {
                    if (isset($project['images']) && $project['images'] != null) {
                        $images = [];
                        foreach ($project['images'] as $img) {
                            $imgName = substr(Str::slug($img->getClientOriginalName()), 0, 4) . '-' . time() . '.' . $img->extension();
                            $img->move(storage_path('app/public/projects'), $imgName);
                            array_push($images, $imgName);
                        }
                    }
                }

                $item = [
                    'category' => $project['category'],
                    'domain' => $project['domain'],
                    'date' => $project['date'],
                    'client' => $project['client'],
                    'url' => $project['url'],
                    'description' => $project['description'],
                    'image' => $imageName,
                    'images' => json_encode($images),
                ];

                array_push($data, $item);
            }
        }else{
            if (UserProject::where('user_id',$authId)->exists()){
                UserProject::where('user_id',$authId)->first()->delete();
            }else{
                return response()->json('Kaydedlecek bir değişiklik bulunmuyor',400);
            }

        }

        $userProject->projects = json_encode($data);

        if (!UserProject::where('user_id', $authId)->exists()) {
            $userProject->save();
        } else {
            $userProject->update();
        }

        return response()->json($userProject, 201);
    }

    public function adultInformation()
    {
        return view('user.portfolio.adultInformation');
    }

    public function adultSave(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'me' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $authId = Auth::id();

        if (!UserAdultInformation::where('user_id', $authId)->exists()) {
            $adult = new UserAdultInformation();
        } else {
            $adult = UserAdultInformation::where('user_id', $authId)->first();
        }

        $adult->user_id = $authId;
        $adult->me = $request->me;
        $adult->about = $request->about;
        $adult->resume = $request->resume;
        $adult->blog = $request->blog;
        $adult->portfolio = $request->portfolio;
        $adult->contact = $request->contact;
        $adult->service = $request->service;
        $adult->map = $request->map;
        $adult->skills = json_encode($request->skills);

        if (!UserAdultInformation::where('user_id', $authId)->exists()) {
            if ($request->hasFile('background')) {
                $image = $request->file('background');
                $fileName = rand(1111, 9999) . '' . time() . '-' . rand(1000, 9999) . '.' . $image->extension();
                $image->move(storage_path('app/public/adultInformation'), $fileName);
                $adult->background = $fileName;
            } else {
                return response()->json('Karşılama görseli boş geçilemez', 400);
            }
        } else {
            if ($request->hasFile('background')) {
                $image = $request->file('background');
                $fileName = rand(1111, 9999) . '' . time() . '-' . rand(1000, 9999) . '.' . $image->extension();
                $image->move(storage_path('app/public/adultInformation'), $fileName);
                $adult->background = $fileName;
            }
        }

        if (!UserAdultInformation::where('user_id', $authId)->exists()) {
            $adult->save();
        } else {
            $adult->update();
        }


        return response()->json($adult, 201);
    }

    public function about()
    {
        return view('user.portfolio.about');
    }

    public function aboutSave(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'gender' => 'required',
            'birth_date' => 'required',
            'freelance' => 'required',
            'level' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $authId = Auth::id();

        if (!UserAbout::where('user_id', $authId)->exists()) {
            $about = new UserAbout();
        } else {
            $about = UserAbout::where('user_id', $authId)->first();
        }

        $about->user_id = $authId;
        $about->gender = $request->gender;
        $about->birth_date = $request->birth_date;
        $about->web = $request->web;
        $about->city = $request->city;
        $about->freelance = $request->freelance;
        $about->level = $request->level;
        $about->skills = json_encode($request->skills);

        if (!UserAbout::where('user_id', $authId)->exists()) {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $fileName = rand(1111, 9999) . '' . time() . '-' . rand(1000, 9999) . '.' . $image->extension();
                $image->move(storage_path('app/public/about'), $fileName);
                $about->image = $fileName;
            } else {
                return response()->json('Hakkımda görseli boş geçilemez', 400);
            }
        } else {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $fileName = rand(1111, 9999) . '' . time() . '-' . rand(1000, 9999) . '.' . $image->extension();
                $image->move(storage_path('app/public/about'), $fileName);
                $about->image = $fileName;
            }
        }

        if (!UserAbout::where('user_id', $authId)->exists()) {
            $about->save();
        } else {
            $about->update();
        }


        return response()->json($about, 201);
    }


    public function mySkills()
    {
        return view('user.portfolio.mySkills');
    }

    public function userService(Request $request)
    {

        $authId = Auth::id();

        if (!UserService::where('user_id', $authId)->exists()) {
            $service = new UserService();
        } else {
            $service = UserService::where('user_id', $authId)->first();
        }

        $service->user_id = $authId;
        $service->services = json_encode($request->services);

        if (!UserService::where('user_id', $authId)->exists()) {
            $service->save();
        } else {
            $service->update();
        }

        return response()->json($service, 201);
    }


    public function resume()
    {
        return view('user/portfolio/resume');
    }

    public function resumeSave(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'resume' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $authId = Auth::id();

        if (!UserResume::where('user_id', $authId)->exists()) {
            $resume = new UserResume();
        } else {
            $resume = UserResume::where('user_id', $authId)->first();
        }

        $resume->user_id = $authId;
        $resume->resume = $request->resume;
        $resume->education = json_encode($request->education);
        $resume->work_experience = json_encode($request->workexperience);

        if (!UserResume::where('user_id', $authId)->exists()) {
            $resume->save();
        } else {
            $resume->update();
        }

        return response()->json($resume, 201);

    }
}
