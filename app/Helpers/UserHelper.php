<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserHelper
{
    public static function profileImage($id = null)
    {
        $image = Auth::user()->photo != null ? asset('storage/'.Auth::user()->photo) : asset('user/images/avatars/avatar15.jpg');
        return $image;

    }

    public static function profileImage2($id = null)
    {
        $user = User::find($id);
        if ($id == null){
            $image = asset('/assets/img/me.jpg');
        }else{
            $image = $user->photo != null ? asset('storage/'.$user->photo) : asset('user/images/avatars/image001170.png');
        }

        return $image;

    }

    public static function profilePhoto($id)
    {
        $image = User::find($id)->photo;

        if (Storage::disk('public')->exists($image)) {
            return Storage::url($image);
        } else {
            return asset('media/avatars/avatar15.jpg');
        }
    }

    public static function city(){
       $city = ["Adana","Adiyaman","Afyon","Agri","Aksaray","Amasya","Ankara","Antalya","Ardahan","Artvin","Aydin","Balikesir","Bartin","Batman","Bayburt","Bilecik","Bingol","Bitlis","Bolu","Burdur","Bursa","Canakkale","Cankiri","Corum","Denizli","Diyarbakir","Duzce","Edirne","Elazig","Erzincan","Erzurum","Eskisehir","Gaziantep","Giresun","Gumushane","Hakkari","Hatay","Igdir","Isparta","Istanbul","Izmir","Kahramanmaras","Karabuk","Karaman","Kars","Kastamonu","Kayseri","Kilis","Kirikkale","Kirklareli","Kirsehir","Kocaeli","Konya","Kutahya","Malatya","Manisa","Mardin","Mersin","Mugla","Mus","Nevsehir","Nigde","Ordu","Osmaniye","Rize","Sakarya","Samsun","Sanliurfa","Siirt","Sinop","Sirnak","Sivas","Tekirdag","Tokat","Trabzon","Tunceli","Usak","Van","Yalova","Yozgat","Zonguldak"];
        return $city;
    }

    public static function GetIP(){
        if(getenv("HTTP_CLIENT_IP")) {
            $ip = getenv("HTTP_CLIENT_IP");
        } elseif(getenv("HTTP_X_FORWARDED_FOR")) {
            $ip = getenv("HTTP_X_FORWARDED_FOR");
            if (strstr($ip, ',')) {
                $tmp = explode (',', $ip);
                $ip = trim($tmp[0]);
            }
        } else {
            $ip = getenv("REMOTE_ADDR");
        }
        return $ip;
    }
}
