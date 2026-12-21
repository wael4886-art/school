<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Teacher extends Model { protected $fillable=['name','subject','phone','monthly_salary']; protected $casts=['monthly_salary'=>'decimal:2']; public function transactions(){return $this->hasMany(Transaction::class);} }
