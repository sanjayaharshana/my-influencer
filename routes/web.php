<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExploreInfluencerController;
use App\Http\Controllers\InfluencerProfileController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/portal', [PortalController::class, 'dashboard'])
    ->middleware('auth')
    ->name('portal');

Route::get('/portal/influencer-profile', [InfluencerProfileController::class, 'show'])
    ->middleware('auth')
    ->name('portal.influencer-profile.show');

Route::post('/portal/influencer-profile', [InfluencerProfileController::class, 'update'])
    ->middleware('auth')
    ->name('portal.influencer-profile.update');

Route::post('/portal/influencer-profile/photos', [InfluencerProfileController::class, 'updatePhotos'])
    ->middleware('auth')
    ->name('portal.influencer-profile.photos');

Route::patch('/portal/influencer-niches', [InfluencerProfileController::class, 'updateNiches'])
    ->middleware('auth')
    ->name('portal.influencer-niches.update');

Route::get('/meetings', [PortalController::class, 'meetings'])->middleware('auth');

Route::middleware(['auth', 'customer'])->prefix('portal')->group(function (): void {
    Route::get('/explore-influencers', [ExploreInfluencerController::class, 'index'])
        ->name('portal.explore-influencers.index');
    Route::get('/explore-influencers/{influencer}', [ExploreInfluencerController::class, 'show'])
        ->name('portal.explore-influencers.show');
});
