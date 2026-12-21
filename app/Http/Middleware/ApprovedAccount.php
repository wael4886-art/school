<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class ApprovedAccount { public function handle(Request $request,Closure $next):Response { if(!$request->user()||$request->user()->approval_status!=='approved') return redirect()->route('login')->withErrors(['email'=>'حسابك بانتظار موافقة مدير النظام.']); return $next($request); } }