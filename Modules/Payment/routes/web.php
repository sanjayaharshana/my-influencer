<?php

use Illuminate\Support\Facades\Route;
use Modules\Payment\Http\Controllers\PayHereNotifyController;
use Modules\Payment\Http\Controllers\PaymentHistoryController;
use Modules\Payment\Http\Controllers\QuotationPaymentController;

Route::post('/portal/payments/payhere/notify', PayHereNotifyController::class)
    ->name('payment.payhere.notify');

Route::middleware(['auth'])->group(function (): void {
    Route::post('/portal/quotations/{quotation:uuid}/checkout', [QuotationPaymentController::class, 'checkout'])
        ->name('portal.quotations.checkout');
    Route::get('/portal/quotations/{quotation:uuid}/payment/return', [QuotationPaymentController::class, 'return'])
        ->name('portal.quotations.payment.return');
    Route::get('/portal/quotations/{quotation:uuid}/payment/cancel', [QuotationPaymentController::class, 'cancel'])
        ->name('portal.quotations.payment.cancel');
    Route::post('/portal/quotations/{quotation:uuid}/pay', [QuotationPaymentController::class, 'store'])
        ->name('portal.quotations.pay');

    Route::get('/portal/payments', [PaymentHistoryController::class, 'index'])
        ->name('portal.payments.index');
});
