<?php
namespace App\Http\Controllers;
use App\Models\{Student,Teacher,Transaction};
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
class FinanceController extends Controller {
 public function dashboard(){
  $year=(int)request('year',now()->year);
  $students=Student::withSum(['transactions as recorded_paid'=>fn($q)=>$q->where('type','income')],'amount')->latest()->get();
  $income=Transaction::whereYear('transaction_date',$year)->where('type','income')->sum('amount');
  $salary=Transaction::whereYear('transaction_date',$year)->where('type','expense')->whereNotNull('teacher_id')->sum('amount');
  $expenses=Transaction::whereYear('transaction_date',$year)->where('type','expense')->whereNull('teacher_id')->sum('amount');
  return view('dashboard',['students'=>$students,'teachers'=>Teacher::withSum(['transactions as salary_paid'=>fn($q)=>$q->where('type','expense')],'amount')->latest()->get(),'payments'=>Transaction::with('student')->where('type','income')->latest('transaction_date')->get(),'salaryPayments'=>Transaction::with('teacher')->where('type','expense')->whereNotNull('teacher_id')->latest('transaction_date')->get(),'expenseItems'=>Transaction::where('type','expense')->whereNull('teacher_id')->latest('transaction_date')->get(),'fees'=>Student::sum('annual_fee'),'collected'=>Student::sum('paid_amount'),'due'=>max(0,Student::sum('annual_fee')-Student::sum('paid_amount')),'year'=>$year,'income'=>$income,'salary'=>$salary,'expenses'=>$expenses,'balance'=>$income-$salary-$expenses,'recent'=>Transaction::with(['student','teacher'])->latest('transaction_date')->take(7)->get()]);
 }
 public function index(){return redirect('/#students');}
 public function store(Request $r){
  if($r->route()->getName()==='students.store'){$d=$r->validate(['name'=>'required|string|max:150','student_number'=>'required|string|max:60|unique:students,student_number','grade'=>'required|string|max:60','phone'=>'nullable|string|max:30','annual_fee'=>'required|numeric|min:0','paid_amount'=>'nullable|numeric|min:0']);Student::create($d);return redirect('/#students')->with('success','تمت إضافة الطالب بنجاح.');}
  if($r->route()->getName()==='teachers.store'){$d=$r->validate(['name'=>'required|string|max:150','subject'=>'nullable|string|max:100','phone'=>'nullable|string|max:30','monthly_salary'=>'required|numeric|min:0']);Teacher::create($d);return redirect('/#teachers')->with('success','تمت إضافة المدرس بنجاح.');}
  $d=$r->validate(['type'=>'required|in:income,expense','category'=>'required|string|max:100','description'=>'nullable|string|max:255','amount'=>'required|numeric|min:0.01','transaction_date'=>'required|date','teacher_id'=>'nullable|exists:teachers,id','student_id'=>'nullable|exists:students,id','payment_method'=>'nullable|string|max:60']);
  if($d['type']==='income'&&empty($d['student_id']))return back()->withErrors(['student_id'=>'اختر الطالب لتسجيل الدفعة.'])->withInput();
  if($d['type']==='income'){$student=Student::findOrFail($d['student_id']);if((float)$d['amount']>(float)$student->remaining+0.001)return back()->withErrors(['amount'=>'قيمة الدفعة أكبر من المبلغ المتبقي على الطالب.'])->withInput();}
  if($d['type']==='expense'&&$d['category']==='راتب'&&empty($d['teacher_id']))return back()->withErrors(['teacher_id'=>'اختر المدرس لتسجيل دفعة الراتب.'])->withInput();
  $d['receipt_code']=strtoupper($d['type']==='income'?'REC-':'SAL-').Str::upper(Str::random(7));$t=Transaction::create($d);
  if($d['type']==='income')Student::whereKey($d['student_id'])->increment('paid_amount',$d['amount']);
  $page=$d['type']==='income'?'payments':($d['teacher_id']?'teachers':'expenses');
  return redirect('/#'.$page)->with('success','تم تسجيل الحركة المالية بنجاح.');
 }
 public function update(Request $r,$id){$student=Student::findOrFail($id);$d=$r->validate(['name'=>'required|string|max:150','student_number'=>'required|string|max:60|unique:students,student_number,'.$student->id,'grade'=>'required|string|max:60','phone'=>'nullable|string|max:30','annual_fee'=>'required|numeric|min:0']);$student->update($d);return redirect('/#students')->with('success','تم تحديث بيانات الطالب.');}
 public function destroy(Request $r,$id){$name=$r->route()->getName();if(str_starts_with($name,'students.')){$s=Student::findOrFail($id);$s->delete();$page='students';}elseif(str_starts_with($name,'teachers.')){$t=Teacher::findOrFail($id);if($t->transactions()->exists())return redirect('/#teachers')->with('error','لا يمكن حذف مدرس لديه دفعات مسجلة.');$t->delete();$page='teachers';}else{$t=Transaction::findOrFail($id);if($t->type==='income'&&$t->student_id)Student::whereKey($t->student_id)->decrement('paid_amount',$t->amount);$t->delete();$page=$t->type==='income'?'payments':'expenses';}return redirect('/#'.$page)->with('success','تم الحذف بنجاح.');}
}
