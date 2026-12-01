@extends('layouts.app') @section('title','Verify email') @section('content')
<div class="auth-card"><h2>Verify your email</h2><p class="text-secondary">Check your inbox for the verification link before accessing your dashboard or requesting a withdrawal.</p><form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-orange w-100">Resend verification email</button></form></div>
@endsection
