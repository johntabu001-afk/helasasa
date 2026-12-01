<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable implements MustVerifyEmail {
 use HasFactory, Notifiable;
 protected $fillable=['name','email','phone','password','role','status','last_ip','last_device_hash','email_verified_at'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['email_verified_at'=>'datetime','password'=>'hashed'];}
 public function wallet(){return $this->hasOne(Wallet::class);}
 public function isActive(): bool {return $this->status==='active';}
}
