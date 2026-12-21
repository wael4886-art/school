<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Throwable;
class SetupController extends Controller {
 private function installed():bool { return Schema::hasTable('users') && User::where('role','admin')->exists(); }
 public function show(){if($this->installed())abort(404);return view('auth.setup-admin');}
 public function install(Request $request){
  if($this->installed())abort(404);
  $expected=(string)env('ADMIN_SETUP_KEY','');$given=(string)$request->input('setup_key','');
  if(strlen($expected)<32||!hash_equals($expected,$given))return back()->withErrors(['setup_key'=>'رمز الإعداد غير صحيح.']);
  $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255','password'=>'required|string|min:8|confirmed']);
  try { Artisan::call('migrate',['--force'=>true]); if(User::where('role','admin')->exists())abort(404);User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>'admin','approval_status'=>'approved','approved_at'=>now()]); }
  catch(Throwable $e){report($e);return back()->withErrors(['setup_key'=>'تعذر تجهيز قاعدة البيانات. راجع إعداد الاتصال بقاعدة MySQL.']);}
  return redirect()->route('login')->with('status','تم تجهيز حساب المدير. سجل الدخول بالبريد وكلمة المرور اللذين أدخلتهما.');
 }
}