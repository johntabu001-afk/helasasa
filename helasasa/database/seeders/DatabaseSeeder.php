<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\User;use App\Models\Wallet;use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {public function run():void{
$email=env('HELASSA_ADMIN_EMAIL');
if($email && !User::where('email',$email)->exists()){$u=User::create(['name'=>'HELASASA Administrator','email'=>$email,'phone'=>env('HELASSA_ADMIN_PHONE','254700000000'),'password'=>Hash::make(env('HELASSA_ADMIN_PASSWORD',bin2hex(random_bytes(16)))),'role'=>'admin','status'=>'active','email_verified_at'=>now()]);Wallet::create(['user_id'=>$u->id,'balance'=>0]);}
}}
