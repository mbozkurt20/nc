<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAdultInformation extends Model
{
    use HasFactory;

   public function skill(){
       $a = $this->belongsTo(UserAdultInformation::class,'user_id');
      return json_decode($a->skills);
    }
}
