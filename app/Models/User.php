<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable=['name','email','password','role','approval_status','approved_at'];
    protected $hidden=['password','remember_token'];
    protected function casts():array{return ['email_verified_at'=>'datetime','approved_at'=>'datetime','password'=>'hashed'];}
}