<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable=['sm_id','sms_id','user_id','country_id','quantity','description','link','per_perform','total_token','token_distributed','unite_price','total_price'];

    public function country(){
        return $this->belongsTo(Countrie::class,'country_id');
    }
    public function social(){
        return $this->belongsTo(SocialMedia::class,'sm_id');
    }
    public function engagement(){
        return $this->belongsTo(SocialMediaService::class,'sms_id');
    }
    public function creator(){
        return $this->belongsTo(User::class,'user_id');
    }
}
