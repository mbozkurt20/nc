<?php

namespace App\Models;


use App\Models\User\Blog\Blog;
use App\Models\User\UserAbout;
use App\Models\User\UserAdultInformation;
use App\Models\User\UserDetail;
use App\Models\User\UserProject;
use App\Models\User\UserResume;
use App\Models\User\UserService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'job',
        'email_verification_token',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function about()
    {
        return $this->hasOne(UserAbout::class,'user_id');
    }

    public function resume()
    {
        return $this->hasOne(UserResume::class,'user_id');
    }

    public function service()
    {
        return $this->hasOne(UserService::class,'user_id');
    }

    public function adult()
    {
        return $this->hasOne(UserAdultInformation::class,'user_id');
    }

    public function projects()
    {
        return $this->hasOne(UserProject::class,'user_id');
    }

    public function userDetail()
    {
        return $this->hasOne(UserDetail::class,'user_id');
    }

    public function blogs(){
        return $this->hasMany(Blog::class,'user_id');
    }
}
