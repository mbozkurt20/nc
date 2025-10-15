<?php

namespace App\Http\Controllers\User;

use App\CustomClass\MyResponseClass;
use App\Helpers\UserHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ProfileController extends Controller
{

    public function index()
    {
        $pageConfigs = ['pageHeader' => false];
        return view('user/profile/index', compact('pageConfigs'));
    }

    public function create(){
        $user = \auth()->user();
        if ($user->theme == 1){
            $user->theme = 0;
        }else{
            $user->theme = 1;
        }
        $user->update();
    }

    public function editPage(){

        $pageConfigs = ['pageHeader' => false];
        return view('user/profile/edit',compact('pageConfigs'));
    }


    public function update(Request $request, $id)
    {
        $type = $request->reqType;
        $user = User::find($id);
        $data = [];
        $message = "";
        $returnParameters = [];
        switch ($type) {
            case 'profile-image-update' :
                if ($request->hasFile('photo')) {
                    $image = $request->file('photo');
                    $fileName = Str::slug(Auth::user()->full_name) . '-' . time() . '.' . $image->getClientOriginalExtension();
                    $img = Image::make($image);
                    $img->fit(600, 600);
                    $img->stream('jpg', 80);

                    $data['photo'] = 'Users/' . $fileName;
                    $message = "Profil Resmi Güncellendi";
                    $returnParameters = ["profileImage" => Storage::url('Users/' . $fileName)];
                    $saveImage = Storage::disk('public')->put('Users/' . $fileName, $img, 'public');

                    if ($saveImage) {
                        $data['photo'] = 'Users/' . $fileName;
                        $message = "Profil Resmi Güncellendi";
                        $returnParameters = ["profileImage" => Storage::url('Users/' . $fileName)];
                        $user['photo'] =   $data['photo'];
                    }
                }
                break;

            case 'profile-image-reset' :
                $user->image = null;
                $user->save();
                $returnParameters = ["profileImage" => UserHelper::profileImage(0)];

                break;

            case 'account-update' :

                $request->validate([
                    'full_name' => ['required'],
                    'phone' => ['required']
                ]);

                $data = [
                    "location" => $request->location,
                    "job" => $request->job,
                    "full_name" => $request->full_name,
                    "phone" => $request->phone,
                ];


                $user->full_name = $request->full_name;
                $user->phone = $request->phone;
                $user->location = $request->location;
                $user->job = $request->job;
                $user->update();

                $message = "Bilgiler Güncellendi.";
                $returnParameters = ["profileImage" => UserHelper::profileImage()];
                break;

            case 'personel-data-update' :

                $validator = Validator::make($request->all(),[
                    'birth_date' => 'string'
                ]);

                if ($validator->fails()){
                    return MyResponseClass::error($validator->errors());
                }

                $data = [
                    "birth_date" => $request->birth_date,
                    "gender" => $request->gender,
                ];

                $message = "Bilgiler Güncellendi.";
                break;

            case 'personel-data-sosyal' :

                $userDetail = $user->userDetail;
                $userDetail->instagram = $request->instagram;
                $userDetail->facebook = $request->facebook;
                $userDetail->linkedin = $request->linkedin;
                $userDetail->twitter = $request->twitter;
                $userDetail->medium = $request->medium;
                $userDetail->github = $request->github;
                $userDetail->update();
                break;

            case 'personel-data-about' :

                $userDetail = $user->userDetail;
                $userDetail->about = $request->about;
                $userDetail->update();
                break;

            case 'password-update' :
                $request->validate([
                    'password' => ['required'],
                    'new-password' => ['required', 'confirmed'],
                    'new-password_confirmation' => ['required'],
                ]);

                if (!Hash::check($request->input('password'), $user->password)) {
                    return MyResponseClass::error('Şu anki şifreniz yanlış!');
                } else {
                    $data = [
                        "password" => Hash::make($request->input('new-password'))
                    ];
                    $message = "Şifre Güncellendi.";

                }
                break;
        }

        $update = $user->update($data);

        if ($update) {
            return MyResponseClass::success(__($message), $returnParameters);
        }
        return MyResponseClass::error([__("Beklenmeyen bir hatayla karşılaşıldı! Lütfen tekrar deneyiniz.")]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
