<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('admin');
});

Route::get('download', function () {
    return view('download');
});

Route::view('subscription-expired', 'subscription_expire')->name('expiry')->middleware('expired');


Route::get('demo', function () {
    return redirect('admin/login?email=demo@gmail.com&password=12345678');
});
