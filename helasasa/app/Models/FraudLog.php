<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FraudLog extends Model {protected $fillable=['user_id','ip_address','device_hash','event','risk_score','details']; protected $casts=['details'=>'array'];}
