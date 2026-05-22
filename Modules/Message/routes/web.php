<?php

use Illuminate\Support\Facades\Route;
use Modules\Message\Http\Controllers\MessageController;
use Modules\Message\Http\Controllers\QuotationController;
use Modules\Message\Http\Middleware\EnsureMessageParticipant;

Route::middleware(['auth'])->group(function (): void {
    Route::get('/portal/quotations/{quotation:uuid}', [QuotationController::class, 'show'])
        ->name('portal.quotations.show');
    Route::get('/portal/quotations/{quotation:uuid}/print', [QuotationController::class, 'print'])
        ->name('portal.quotations.print');
});

Route::middleware(['auth'])
    ->prefix('portal/messages')
    ->name('portal.messages.')
    ->group(function (): void {
        Route::middleware('message.inbox')->group(function (): void {
            Route::get('/', [MessageController::class, 'index'])->name('index');
        });

        Route::middleware('customer')->group(function (): void {
            Route::get('/panel/{influencer}', [MessageController::class, 'panelForInfluencer'])
                ->name('panel');
            Route::get('/with/{influencer}', [MessageController::class, 'startWithInfluencer'])
                ->name('start');
        });

        Route::middleware(EnsureMessageParticipant::class)->group(function (): void {
            Route::get('/{conversation}', [MessageController::class, 'show'])->name('show');
            Route::post('/{conversation}', [MessageController::class, 'store'])->name('store');
            Route::post('/{conversation}/quotations', [QuotationController::class, 'store'])
                ->name('quotations.store');
        });
    });
