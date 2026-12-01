<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\Video; use App\Models\ViewSession; use App\Models\WalletTransaction; use App\Models\Withdrawal; use App\Models\User;
class DashboardController extends Controller {
 public function admin(){return view('dashboard.admin',['users'=>User::count(),'videos'=>Video::count(),'sessions'=>ViewSession::count(),'withdrawals'=>Withdrawal::where('status','pending')->count()]);}
 public function viewer(Request $r){$wallet=$r->user()->wallet; $videos=Video::where('status','active')->latest()->paginate(12); return view('dashboard.viewer',compact('wallet','videos'));}
 public function client(Request $r){$videos=Video::where('client_id',$r->user()->id)->withCount('questions')->latest()->get();return view('dashboard.client',compact('videos'));}
}
