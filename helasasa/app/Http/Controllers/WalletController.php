<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\Withdrawal; use App\Models\WalletTransaction; use Illuminate\Support\Facades\DB;
class WalletController extends Controller {
 public function index(Request $r){$wallet=$r->user()->wallet; $transactions=WalletTransaction::where('user_id',$r->user()->id)->latest()->paginate(20);$withdrawals=Withdrawal::where('user_id',$r->user()->id)->latest()->get();return view('wallet.index',compact('wallet','transactions','withdrawals'));}
 public function withdraw(Request $r){
  abort_unless($r->user()->hasVerifiedEmail(),403,'Verify your email before withdrawing.');
  $d=$r->validate(['amount'=>'required|integer|min:100','phone'=>'required|regex:/^254[17][0-9]{8}$/']);
  DB::transaction(function()use($r,$d){$w=$r->user()->wallet()->lockForUpdate()->firstOrFail();abort_if($w->balance<$d['amount'],422,'Insufficient balance.');$w->decrement('balance',$d['amount']);Withdrawal::create(['user_id'=>$r->user()->id,'amount'=>$d['amount'],'phone'=>$d['phone'],'status'=>'pending']);WalletTransaction::create(['wallet_id'=>$w->id,'user_id'=>$r->user()->id,'type'=>'withdrawal_hold','amount'=>-$d['amount'],'reference'=>'WD-'.str()->uuid(),'description'=>'Withdrawal request','status'=>'pending']);});
  return back()->with('success','Withdrawal request submitted for admin review.');
 }
}
