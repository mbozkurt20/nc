<?php

namespace App\Http\Controllers\Auth;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function loginPage(){
        if (! Auth::check()){
            return view('auth.login');
        }else{
            return redirect()->to('/');
        }

    }

    public function registerPage(){
        if (! Auth::check()){
            return view('auth.register');
        }else{
            return redirect()->to('/');
        }

    }

    public function login(Request $request){

        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)){
            return response()->json('Giriş Yapma Başarılı',200);
        }else{
            return response()->json('Giriş bilgilerinizi hatalı girdiniz!',400);
        }
    }

    public function register(Request $request){

        $rules = [
            'fullName' => 'required',
            'email' => 'email|required|unique:users',
            'username' => 'required|unique:users',
            'password' => 'required|string|confirmed',
            'password_confirmation' => "required"
        ];

        $messages = [
            'fullName.required' => 'Ad soyad boş geçilemez.',
            'email.required' => 'E-posta alanı boş geçilemez.',
            'email.email' => 'E-postanızı doğru formatta girmelisiniz',
            'email.unique' => 'Bu e-posta sistemde zaten mevcut',
            'username.unique' => 'Bu kullanıcı adı sistemde zaten mevcut',
            'username.required' => 'Kullanıcı adı alanı boş geçilemez',
            'password.required' => 'Şifren alanını boş geçilemez',
            'password.confirmed' => 'Şifre tekrarı ile eşleşmiyor',
            'password_confirmation' => 'Şifre tekrarı boş geçilemez'
        ];

        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()) {

            session()->flash('errors',$validator->errors());
            return back();
        }

        $data = [
            'full_name' => $request->fullName,
            'email' => $request->email,
            'username' => $request->username,
            'category_id' => $request->category_id,
            'password' => Hash::make($request->password),
        ];

        User::create($data);

        return response()->json('Kayıt Başarıyla Gerçekleşti',201);
    }

    public function logout(){
        Auth::logout();
        return redirect()->to('/');
    }


}
