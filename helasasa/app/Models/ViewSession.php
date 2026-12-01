<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ViewSession extends Model {
 protected $fillable=['user_id','video_id','status','round_number','round_started_at','round_completed_at','next_round_at','question_attempts','ip_address','device_hash','latitude','longitude','location_label','verification_passed','completed_at'];
 protected $casts=['round_started_at'=>'datetime','round_completed_at'=>'datetime','next_round_at'=>'datetime','completed_at'=>'datetime','verification_passed'=>'boolean'];
 public function video(){return $this->belongsTo(Video::class);}
 public function user(){return $this->belongsTo(User::class);}
}
