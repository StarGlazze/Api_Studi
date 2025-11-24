<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\WhatsappController;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Http;


Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware('auth');

Route::get('/send-welcome-email', function () {
    $user = [
        'name' => 'John Doe',
        'email' => 'test@example.com'
    ];
    Mail::to($user['email'])->send(new WelcomeMail($user));
    return 'Welcome email sent!';
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route untuk queue
Route::get('/send-email', [QueueController::class, 'sendSingle']);
Route::get('/send-email-10', [QueueController::class, 'sendTen']);

// WhatsApp routes
Route::get('/whatsapp/form', [WhatsappController::class, 'showForm']);
Route::post('/whatsapp/send', [WhatsappController::class, 'send']);
Route::get('/whatsapp/test', [WhatsappController::class, 'sendSingle']);

// Broadcast routes
Route::get('/whatsapp/broadcast', [WhatsappController::class, 'showBroadcastForm']);
Route::post('/whatsapp/broadcast/send', [WhatsappController::class, 'sendBroadcast']);
Route::get('/whatsapp/broadcast/test', [WhatsappController::class, 'broadcast']);

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
