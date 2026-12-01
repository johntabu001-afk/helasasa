<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\VideoController;
Route::middleware(['web','auth','verified','role:viewer'])->prefix('videos/{video}')->group(function(){
 Route::post('/start-round',[VideoController::class,'startRound'])->middleware('throttle:10,1');
 Route::post('/complete-round',[VideoController::class,'completeRound'])->middleware('throttle:10,1');
 Route::get('/questions',[VideoController::class,'questions']);
 Route::post('/answers',[VideoController::class,'submitAnswers'])->middleware('throttle:5,5');
});
