<?php

namespace App\Models\User\Blog;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    public function comments(){
        return $this->hasMany(BlogComment::class,'blog_id');
    }


    public function tags(){
        return $this->hasMany(BlogTags::class,'blog_id');
    }

    public function getCommentsCountAttribute(){
        return $this->comments()->count();
    }

    public function userData(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function getTagNames(){
        return $this->tags()->pluck('tag');
    }

     public function keywords($blogId){
        $blog = Blog::find($blogId);
        $keywords = "";
        foreach ($blog->tags as $row){
            $keywords .=  $row->tag.',';
        }
        return $keywords;
    }
}
