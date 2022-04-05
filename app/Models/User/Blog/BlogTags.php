<?php

namespace App\Models\User\Blog;

use App\Models\Tags;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogTags extends Model
{
    use HasFactory,SoftDeletes;

    public function blog(){
        return $this->belongsTo(Blog::class);
    }

}
