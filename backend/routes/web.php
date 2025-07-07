<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\Mail;
use App\Mail\LoginVerifyMail;

// Route::get('/send-test-mail', function () {
//     Mail::to('noman.2863p@gmail.com')->send(new LoginVerifyMail());
//     return 'Test email sent to noman.2863p@gmail.com!';
// });
