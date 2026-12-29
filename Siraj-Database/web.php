<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::pattern('entry', '[0-9]+');
Route::pattern('parent', '[0-9]+');

// Read-only public navigation. Individual records still pass the visibility policy.
Route::get('/', [CommunityController::class, 'home'])->name('home');
Route::get('/browse/{kind}', [CommunityController::class, 'browse'])->name('browse');
Route::get('/entry/{entry}', [CommunityController::class, 'show'])->name('entry');
Route::get('/entry/{entry}/photo', [CommunityController::class, 'media'])->name('photo');

Route::middleware('guest')->controller(AccountController::class)->group(function () {
    foreach (['login', 'register', 'forgot-password'] as $mode) {
        Route::get('/'.$mode, 'form')->defaults('mode', $mode)
            ->name($mode === 'forgot-password' ? 'password.request' : $mode);
    }
    Route::get('/reset-password/{token}', 'resetForm')->name('password.reset');
    Route::post('/login', 'login')->middleware('throttle:12,1');
    Route::post('/register', 'register')->middleware('throttle:10,1');
    Route::post('/forgot-password', 'forgot')->middleware('throttle:5,1');
    Route::post('/reset-password', 'reset')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class,'form'])->defaults('mode','account');
    Route::post('/account', [AccountController::class,'update']);
    Route::post('/account/shop', [AccountController::class,'enableShop']);
    Route::post('/logout', [AccountController::class,'logout']);

    Route::controller(CommunityController::class)->group(function () {
        Route::get('/create/{kind}/{parent?}', 'editor')->name('editor');
        Route::post('/create/{kind}/{parent?}', 'create')->name('create');
        Route::get('/edit/{entry}', 'edit');
        Route::post('/edit/{entry}', 'update');
        Route::post('/entry/{entry}/action', 'action')->name('action');
        Route::get('/inbox', 'inbox');
        Route::get('/saved', 'saved');
        Route::get('/my-activity', 'activity');
        Route::get('/my-shops', 'myShops');
        Route::get('/moderation', 'moderation');
    });
});

if (config('community.demo')) {
    Route::post('/demo/{alias}', [DemoController::class, 'switchUser'])->middleware('throttle:40,1');
}
