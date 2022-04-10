<?php

namespace App\Models\User\Blog;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogComment extends Model
{
    use HasFactory,SoftDeletes;

    public function blog(){
        return $this->belongsTo(Blog::class);
    }

    public function subComment(){
        return $this->hasMany(BlogComment::class,'top_comment_id');
    }

    public function userData($email){
        $user = User::where('email',$email)->where('status',1)->first();
        return $user;
    }
}
