<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Throwable;
class RegistrationApprovalController extends Controller {
 public function index(){ $requests=User::where('role','user')->where('approval_status','pending')->orderBy('created_at')->get(); return view('admin.registrations',compact('requests')); }
 public function approve(Request $request,User $user){ if($user->role==='admin') abort(403);$user->update(['approval_status'=>'approved','approved_at'=>now()]);try{Mail::raw('تمت الموافقة على حسابك في منظومة المدرسة. يمكنك تسجيل الدخول الآن: '.url('/login'),fn($message)=>$message->to($user->email)->subject('تمت الموافقة على حسابك'));}catch(Throwable $e){report($e);}return back()->with('status','تمت الموافقة على الحساب.'); }
 public function reject(User $user){if($user->role==='admin')abort(403);$user->update(['approval_status'=>'rejected','approved_at'=>null]);return back()->with('status','تم رفض طلب الحساب.');}
}