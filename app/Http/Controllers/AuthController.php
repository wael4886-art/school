<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;
class AuthController extends Controller {
 public function show(){return Auth::check()?redirect()->route('dashboard'):view('auth.login');}
 public function registerForm(){return view('auth.register');}
 public function register(Request $request){
  $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8|confirmed']);
  $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>'user','approval_status'=>'pending']);
  $sent=false;
  if(env('MAIL_USERNAME') && env('MAIL_PASSWORD') && env('MAIL_FROM_ADDRESS')) { try { Mail::raw("وصل طلب إنشاء حساب جديد في منظومة المدرسة.\nالاسم: {$user->name}\nالبريد: {$user->email}\nراجع الطلبات للموافقة: ".url('/admin/registrations'),function($message){$message->to(env('ADMIN_EMAIL'))->subject('طلب حساب جديد - منظومة المدرسة');}); $sent=true; } catch(Throwable $e) { report($e); } }
  return redirect()->route('login')->with('status',$sent?'تم إرسال طلبك للمدير بالبريد. حسابك ينتظر الموافقة قبل تسجيل الدخول.':'وصل طلبك وهو بانتظار موافقة المدير. تعذر إرسال إشعار البريد حالياً، ويمكن للمدير مراجعته من صفحة الطلبات.');
 }
 public function login(Request $request){
  $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
  $user=User::where('email',$data['email'])->first();
  if(!$user||!Hash::check($data['password'],$user->password)){return back()->withErrors(['email'=>'البريد الإلكتروني أو كلمة المرور غير صحيحة.'])->onlyInput('email');}
  if($user->approval_status!=='approved'){return back()->withErrors(['email'=>$user->approval_status==='rejected'?'تم رفض طلب الحساب. تواصل مع مدير النظام.':'حسابك بانتظار موافقة مدير النظام.'])->onlyInput('email');}
  Auth::login($user,$request->boolean('remember'));$request->session()->regenerate();return redirect()->intended(route('dashboard'));
 }
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');}
}