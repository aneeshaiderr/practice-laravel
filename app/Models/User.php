<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    // public function roles(){
    //     return $this->belongsToMany(Role::class,'user_role');
    // }
    public function company(){
        return $this->hasOne(Company::class);
    }
    public function phoneNumber(){
        return $this->hasOnethrough(Phone_number::class, Company::class);
    }
}
