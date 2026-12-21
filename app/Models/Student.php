<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Student extends Model { protected $fillable=['name','student_number','grade','phone','annual_fee','paid_amount']; protected $casts=['annual_fee'=>'decimal:2','paid_amount'=>'decimal:2']; public function transactions(){return $this->hasMany(Transaction::class);} public function getRemainingAttribute(){return max(0,$this->annual_fee-$this->paid_amount);} }
