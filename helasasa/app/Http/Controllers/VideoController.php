<?php
namespace App\Http\Controllers;
use App\Models\{Video,ViewSession,FraudLog,WalletTransaction};
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Illuminate\Support\Str;
class VideoController extends Controller {
 public function show(Video $video,Request $r){
  abort_unless($video->status==='active',404);
  if(!$this->locationAllowed($video,$r)) { $this->fraud($r,'blocked_location',40); abort(403,'This campaign is not available in your location.'); }
  $session=ViewSession::firstOrCreate(['user_id'=>$r->user()->id,'video_id'=>$video->id,'status'=>'in_progress'],['round_number'=>0,'question_attempts'=>0,'ip_address'=>$r->ip(),'device_hash'=>$this->device($r)]);
  return view('videos.watch',compact('video','session'));
 }
 public function startRound(Video $video,Request $r){
  $s=$this->owned($video,$r); abort_if($s->status!=='in_progress',409);
  if($s->round_number>0 && (!$s->next_round_at || now()->lt($s->next_round_at))) return response()->json(['message'=>'Wait period has not ended.','unlock_at'=>$s->next_round_at],423);
  abort_if($s->round_number>=3,409);
  $s->update(['round_number'=>$s->round_number+1,'round_started_at'=>now(),'round_completed_at'=>null,'ip_address'=>$r->ip(),'device_hash'=>$this->device($r)]);
  return response()->json(['round'=>$s->round_number,'started_at'=>$s->round_started_at]);
 }
 public function completeRound(Video $video,Request $r){
  $r->validate(['watched_seconds'=>'required|integer|min:1']);
  $s=$this->owned($video,$r); abort_if($s->round_number<1||$s->round_started_at===null,409);
  $elapsed=now()->diffInSeconds($s->round_started_at);
  $minimum=max(1,(int)floor($video->duration_seconds*0.90));
  abort_if($elapsed<$minimum||$r->integer('watched_seconds')<$minimum,422,'Playback duration was insufficient.');
  $next=$s->round_number<3?now()->addSeconds(config('helasasa.gap_seconds')):null;
  $s->update(['round_completed_at'=>now(),'next_round_at'=>$next]);
  return response()->json(['completed'=>true,'next_round_at'=>$next,'questions_ready'=>$s->round_number===3]);
 }
 public function questions(Video $video,Request $r){$s=$this->owned($video,$r);abort_if($s->round_number!==3||!$s->round_completed_at,403);return response()->json($video->questions()->get(['id','question','options']));}
 public function submitAnswers(Video $video,Request $r){
  $r->validate(['answers'=>'required|array|min:3','answers.*'=>'required|integer']);
  $s=$this->owned($video,$r); abort_if($s->round_number!==3||!$s->round_completed_at||$s->next_round_at&&now()->lt($s->next_round_at),403);
  abort_if($s->question_attempts>=config('helasasa.question_attempts'),429,'Maximum attempts reached.');
  $questions=$video->questions()->get(); abort_if($questions->count()!==3,422,'This video is not configured with exactly three questions.');
  $correct=0; foreach($questions as $q){if((int)($r->input('answers')[$q->id]??-1)===(int)$q->correct_option)$correct++;}
  $s->increment('question_attempts');
  if($correct!==3){$s->update(['status'=>'failed']);$this->fraud($r,'failed_video_quiz',10);return response()->json(['passed'=>false,'correct'=>$correct],422);}
  DB::transaction(function()use($s,$video,$r){
   $s->update(['status'=>'completed','completed_at'=>now(),'verification_passed'=>true]);
   $wallet=$r->user()->wallet()->lockForUpdate()->firstOrCreate([],['balance'=>0]);
   $amount=(int)$video->reward_amount;
   $wallet->increment('balance',$amount);
   WalletTransaction::create(['wallet_id'=>$wallet->id,'user_id'=>$r->user()->id,'type'=>'earning','amount'=>$amount,'reference'=>'VID-'.$s->id,'description'=>'Completed video: '.$video->title,'status'=>'completed']);
  });
  return response()->json(['passed'=>true,'credited'=>true,'amount'=>$video->reward_amount,'message'=>'Reward credited. Complete the verification challenge before starting another video.']);
 }
 private function owned(Video $v,Request $r){return ViewSession::where('user_id',$r->user()->id)->where('video_id',$v->id)->where('status','in_progress')->latest()->firstOrFail();}
 private function device(Request $r){return hash('sha256',(string)$r->userAgent());}
 private function fraud(Request $r,string $event,int $score){FraudLog::create(['user_id'=>$r->user()?->id,'ip_address'=>$r->ip(),'device_hash'=>$this->device($r),'event'=>$event,'risk_score'=>$score,'details'=>[]]);}
 private function locationAllowed(Video $v,Request $r):bool{$allowed=$v->allowed_locations??[];if(!$allowed)return true;$label=strtolower((string)$r->input('location_label',''));foreach($allowed as $area){if($label!==''&&str_contains($label,strtolower($area)))return true;}return false;}
}
