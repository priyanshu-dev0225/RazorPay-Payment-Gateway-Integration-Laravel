<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RazorPayController;

Route::get('/', function () {
    return view('index');
});
Route::post('/razorpay/payment',[RazorPayController::class,'PayAmountUsingRazorpay'] )->name('payment');
Route::get('/razorpay/callback',[RazorpayController::class,'PaymentVerification'])->name('razorpay.callback');