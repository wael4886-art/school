<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model { protected $fillable=['type','category','description','amount','transaction_date','teacher_id','student_id','payment_method','receipt_code']; protected $casts=['amount'=>'decimal:2','transaction_date'=>'date']; public function teacher(){return $this->belongsTo(Teacher::class);} public function student(){return $this->belongsTo(Student::class);} }
