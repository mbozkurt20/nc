<?php

namespace BlogState;



use App\Models\Blog\BlogLike;
use App\Models\Blog\BlogSave;
use App\Models\Blog\BlogUnlike;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

function like($blogId)
{
    $userId = Auth::id();
    $output = BlogLike::where('user_id',$userId)->where('blog_id',$blogId)->exists() ? 'fa fa-thumbs-up' : 'fa fa-thumbs-o-up';
    return $output;
}

function unLike($blogId)
{
    $userId = Auth::id();
    $output = BlogUnlike::where('user_id',$userId)->where('blog_id',$blogId)->exists() ? 'fa fa-thumbs-down' : 'fa fa-thumbs-o-down';
    return $output;
}

function saved($blogId)
{
    $userId = Auth::id();
    $output = BlogSave::where('user_id',$userId)->where('blog_id',$blogId)->exists() ? 'fa fa-bookmark' : 'fa fa-bookmark-o';
    return $output;
}

function popularizm($user){
    $user =  User::find($user);
    if (count($user->blogs) < 5){
        $string = 'Yeni Başlamış';
        $class = 'background-color: #FF6F00;padding: 1%; border-radius: 20%;color:white;font-size: smaller';
        return ['string' => $string,'class' => $class];
    }
    if (count($user->blogs) >= 5 && count($user->blogs) <= 15){
        $string = 'Gelişmekte';
        $class = 'background-color: #FFB74D;padding: 1%; border-radius: 20%;color:white;font-size: smaller';
        return ['string' => $string,'class' => $class];
    }
    if (count($user->blogs) > 14 && count($user->blogs) < 15){
        $string = 'Orta Seviye';
        $class = 'background-color: #C5CAE9;padding: 1%; border-radius: 20%;color:white;font-size: smaller';
        return ['string' => $string,'class' => $class];
    }
    if (count($user->blogs) > 15){
        $string = 'İleri Seviye';
        $class = 'background-color: #A5D6A7;padding: 1%; border-radius: 20%;color:white;font-size: smaller';
        return ['string' => $string,'class' => $class];
    }
}

function img($user){
    $user = User::find($user);
    $imgPath = $user->photo != null ? asset('storage/'.$user->photo) : asset('frontend/assets/images/avatar15.jpg');
    $img = '<img style="margin-right:2px;border-radius:100%" height="25" width="25" src="'.$imgPath.'" alt="">';
    return $img;
}

function contactImg($user){
    $user = User::find($user);
    $imgPath = $user->photo != null ? asset('storage/'.$user->photo) : asset('frontend/assets/images/avatar15.jpg');
    $img = '<img style="margin-right:2px;border-radius:100%" height="50" width="50" src="'.$imgPath.'" alt="">';
    return $img;
}

function headerImg($user){
    $user = User::find($user);
    $imgPath = $user->photo != null ? asset('storage/'.$user->photo) : asset('frontend/assets/images/avatar15.jpg');
    $img = '
    <div class="row">
    <div class="col-6">
    <img style="margin-right:2px;border-radius:100%" height="50" width="50" src="'.$imgPath.'" alt="">
</div>
 <div class="col-6"><small style="color: #f48840">'.

        $user->degree.'</small></div>
</div>
    ';
    return $img;
}
