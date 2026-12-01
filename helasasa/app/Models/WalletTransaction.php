<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WalletTransaction extends Model {protected $fillable=['wallet_id','user_id','type','amount','reference','description','status','metadata']; protected $casts=['amount'=>'integer','metadata'=>'array'];}
