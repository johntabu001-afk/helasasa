<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
class MpesaService {
 // Future integration: configure credentials in .env; never expose secrets to the browser.
 public function accessToken(): string {
  $url=config('services.mpesa.oauth_url') ?: env('MPESA_OAUTH_URL');
  $response=Http::withBasicAuth(env('MPESA_CONSUMER_KEY'),env('MPESA_CONSUMER_SECRET'))->get($url)->throw();
  return $response->json('access_token');
 }
 public function stkPush(string $phone,int $amount,string $accountReference,string $description): array {
  if(!env('MPESA_CONSUMER_KEY')||!env('MPESA_CONSUMER_SECRET')||!env('MPESA_SHORTCODE')||!env('MPESA_PASSKEY')) throw new \RuntimeException('M-Pesa credentials are not configured.');
  $timestamp=now()->format('YmdHis');$password=base64_encode(env('MPESA_SHORTCODE').env('MPESA_PASSKEY').$timestamp);
  $payload=['BusinessShortCode'=>env('MPESA_SHORTCODE'),'Password'=>$password,'Timestamp'=>$timestamp,'TransactionType'=>'CustomerPayBillOnline','Amount'=>$amount,'PartyA'=>$phone,'PartyB'=>env('MPESA_SHORTCODE'),'PhoneNumber'=>$phone,'CallBackURL'=>env('MPESA_CALLBACK_URL'),'AccountReference'=>$accountReference,'TransactionDesc'=>$description];
  return Http::withToken($this->accessToken())->post(env('MPESA_STK_URL'),$payload)->throw()->json();
 }
}
