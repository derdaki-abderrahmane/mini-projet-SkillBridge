<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// ---- Visiteurs ----
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

// ---- Utilisateurs connectés ----
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('skills', SkillController::class)->parameters(['skills' => 'userSkill'])->except('show');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

    Route::get('/students/{student}/exchange', [ExchangeController::class, 'create'])->name('exchanges.create');
    Route::post('/students/{student}/exchange', [ExchangeController::class, 'store'])->name('exchanges.store');
    Route::get('/exchanges/received', [ExchangeController::class, 'index'])->defaults('mode', 'received')->name('exchanges.received');
    Route::get('/exchanges/sent', [ExchangeController::class, 'index'])->defaults('mode', 'sent')->name('exchanges.sent');
    Route::get('/exchanges/accepted', [ExchangeController::class, 'index'])->defaults('mode', 'accepted')->name('exchanges.accepted');
    Route::post('/exchanges/{exchange}/accept', [ExchangeController::class, 'accept'])->name('exchanges.accept');
    Route::post('/exchanges/{exchange}/decline', [ExchangeController::class, 'decline'])->name('exchanges.decline');

    Route::get('/messages', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/messages/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/messages/{conversation}', [ConversationController::class, 'store'])->name('conversations.store');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::delete('/settings/account', [SettingsController::class, 'destroy'])->name('settings.destroy');
});

// ---- Administration (rôle admin obligatoire) ----
Route::middleware(['auth', EnsureUserIsActive::class, AdminMiddleware::class])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
        Route::patch('/users/{user}/active', [Admin\UserController::class, 'toggleActive'])->name('users.active');
        Route::patch('/users/{user}/role', [Admin\UserController::class, 'toggleRole'])->name('users.role');
        Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/skills', [Admin\SkillController::class, 'index'])->name('skills');
        Route::post('/skills', [Admin\SkillController::class, 'store'])->name('skills.store');
        Route::delete('/skills/{skill}', [Admin\SkillController::class, 'destroy'])->name('skills.destroy');
        Route::get('/exchanges', [Admin\ExchangeController::class, 'index'])->name('exchanges');
        Route::delete('/exchanges/{exchange}', [Admin\ExchangeController::class, 'destroy'])->name('exchanges.destroy');
    });
