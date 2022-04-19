<?php

namespace App\Http\Controllers\Auth;

use App\CustomClass\MyResponseClass;
use App\Mail\Auth\VerificationEmail;
use App\Models\Category;
use App\Models\User;
use App\Models\User\UserDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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

        if (User::where('username',$request->username)->where('active',false)->exists()){
            return response()->json('Hesabınız Doğrulanmamış Görünüyor!',400);
        }

        if (Auth::attempt($credentials)){
            return response()->json('Giriş Yapma Başarılı',200);
        }else{
            return response()->json('Giriş bilgilerinizi hatalı girdiniz!',400);
        }
    }

    public function register(Request $request){

        $rules = [
            'email' => 'email|required|unique:users',
            'username' => 'required|unique:users',
            'password' => 'required|string|confirmed',
            'password_confirmation' => "required",
        ];

        $messages = [
            'email.required' => 'E-posta boş bırakılamaz.',
            'email.email' => 'E-postanızı doğru formatta girmelisiniz',
            'email.unique' => 'Bu e-posta sistemde zaten mevcut',
            'username.unique' => 'Bu kullanıcı adı sistemde zaten mevcut',
            'username.required' => 'Kullanıcı adı boş bırakılamaz',
            'password.required' => 'Şifre boş bırakılamaz',
            'password.confirmed' => 'Şifre tekrarı ile eşleşmiyor',
            'password_confirmation' => 'Şifre tekrarı boş bırakılamaz'
        ];

        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()) {
            $messages = $validator->messages();
            $errors = $messages->all();
            return response()->json($errors, 400);
        }

        $result = preg_replace("/[^a-zA-Z0-9]+/", "", $request->username);
        if (strlen($result) != strlen($request->username)){
            return response()->json('Kullanıcı adı için özel karakter giremezsiniz!',400);
        }

        if (strlen($request->username) < 6 || strlen($request->username) > 50){
            return response()->json('maxLength','Kullanıcı adı minimum 6 ve maximum 50 karakter olmalıdır',400);
        }



        $user = User::create([
            'email' => $request->email,
            'email_verification_token' => Str::random(32),
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);


        $url = 'http://ip-api.com/json/'.MyResponseClass::GetIP();
        $content = file_get_contents($url);
        $json = json_decode($content,true);

        UserDetail::create([
            'user_id' => $user->id,
            'country' => strtolower($json['country']),
            'countryCode' => $json['countryCode'],
            'region' =>$json['region'],
            'regionName' =>$json['regionName'],
            'zip' =>$json['zip'],
            'ip_address' =>$json['query']
        ]);

        Mail::send(new VerificationEmail($user));

        return response()->json('Kayıt Başarıyla Gerçekleşti',201);
    }

    public function logout(){
        Auth::logout();
        return redirect()->to('/');
    }
}
