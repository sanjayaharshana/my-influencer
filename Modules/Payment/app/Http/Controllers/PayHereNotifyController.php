<?php

declare(strict_types=1);

namespace Modules\Payment\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Payment\Repositories\PaymentGatewayRepository;
use Modules\Payment\Services\QuotationPaymentService;

class PayHereNotifyController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayRepository $gateways,
        private readonly QuotationPaymentService $quotationPayments,
    ) {}

    public function __invoke(Request $request): Response
    {
        $gateway = $this->gateways->gateway('payhere');
        $result = $gateway->verifyNotification($request->all());

        if ($result === null) {
            return response('Invalid notification', 400);
        }

        $this->quotationPayments->completeFromPayHereNotification($result);

        return response('OK', 200);
    }
}
