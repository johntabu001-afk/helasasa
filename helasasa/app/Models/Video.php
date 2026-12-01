<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Video extends Model {
 protected $fillable=['client_id','title','description','video_path','thumbnail_path','reward_amount','duration_seconds','status','allowed_locations'];
 protected $casts=['allowed_locations'=>'array','reward_amount'=>'integer'];
 public function questions(){return $this->hasMany(VideoQuestion::class);}
 public function client(){return $this->belongsTo(User::class,'client_id');}
}
