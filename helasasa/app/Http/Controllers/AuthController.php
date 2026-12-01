<?php
namespace App\Http\Controllers;
use App\Models\User; use App\Models\Wallet; use App\Models\FraudLog; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function showRegister(){return view('auth.register');}
 public function register(Request $r){
  $data=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190|unique:users','phone'=>'required|string|max:20|unique:users','password'=>['required','confirmed',Password::min(10)->mixedCase()->numbers()->symbols()]]);
  $ip=$r->ip(); $count=User::where('last_ip',$ip)->count();
  if(config('helasasa.ip_strict') && $count>=config('helasasa.ip_account_limit')) return back()->withErrors(['email'=>'Registration limit reached for this network. Contact support if this is a shared connection.'])->withInput();
  $device=hash('sha256',(string)$r->userAgent());
  $u=User::create($data+['role'=>'viewer','status'=>'active','last_ip'=>$ip,'last_device_hash'=>$device]);
  Wallet::create(['user_id'=>$u->id,'balance'=>0]); Auth::login($u); $r->session()->regenerate();
  return redirect()->route('viewer.dashboard')->with('success','Account created. Verify your email before withdrawals.');
 }
 public function showLogin(){return view('auth.login');}
 public function login(Request $r){
  $credentials=$r->validate(['email'=>'required|email','password'=>'required|string']);
  $u=User::where('email',$credentials['email'])->first();
  if(!$u || !Hash::check($credentials['password'],$u->password) || !$u->isActive()){
   FraudLog::create(['user_id'=>$u?->id,'ip_address'=>$r->ip(),'device_hash'=>hash('sha256',(string)$r->userAgent()),'event'=>'failed_login','risk_score'=>20,'details'=>['email'=>$credentials['email']]]);
   return back()->withErrors(['email'=>'Invalid credentials or inactive account.']);
  }
  Auth::login($u,$r->boolean('remember')); $r->session()->regenerate();
  $u->update(['last_ip'=>$r->ip(),'last_device_hash'=>hash('sha256',(string)$r->userAgent())]);
  return redirect()->route($u->role.'.dashboard');
 }
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
