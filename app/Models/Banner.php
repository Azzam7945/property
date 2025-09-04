<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $with = ['user'];
    use HasFactory;
    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'attachment',
        'is_active',
        'expire_date',
        'user_id'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }

    protected $appends = ['can_accept'];

    public function getCanAcceptAttribure(){
        $user = User::find($this->user_id);
        return  $user->role == 'admin' ?   false :  true;

    }

}
