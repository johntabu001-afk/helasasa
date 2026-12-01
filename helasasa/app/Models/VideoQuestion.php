<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VideoQuestion extends Model {
 protected $fillable=['video_id','question','options','correct_option'];
 protected $casts=['options'=>'array'];
}
