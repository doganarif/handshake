<?php

use App\Http\Controllers\BetController;
use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;

Route::get('/', [BetController::class, 'index'])->name('home');

// Auth routes (Breeze style)
Route::middleware('guest')->group(function () {
    Route::get('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
    Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [BetController::class, 'dashboard'])->name('dashboard');
    Route::get('/bets/create', [BetController::class, 'create'])->name('bets.create');
    Route::post('/bets', [BetController::class, 'store'])->name('bets.store');
    Route::post('/bets/{bet}/accept', [BetController::class, 'accept'])->name('bets.accept');
    Route::post('/bets/{bet}/decline', [BetController::class, 'decline'])->name('bets.decline');
    Route::post('/bets/{bet}/call', [BetController::class, 'call'])->name('bets.call');
    Route::post('/bets/{bet}/settle', [BetController::class, 'settle'])->name('bets.settle');

    // Telegram link
    Route::get('/profile/telegram-link', function () {
        $user = Auth::user();
        $token = Str::random(32);
        $user->update(['telegram_token' => $token]);
        $botUsername = config('telegram.bots.mybot.username', 'handshake_bets_bot');
        $url = "https://t.me/{$botUsername}?start={$token}";
        return redirect($url);
    })->name('profile.telegram-link');
});

// Public routes
Route::get('/bets/{bet}', [BetController::class, 'show'])->name('bets.show');
Route::get('/bets/invite/{token}', [BetController::class, 'acceptInvite'])->name('bets.invite');

// Telegram webhook
Route::post('/telegram/webhook', [TelegramController::class, 'webhook']);
