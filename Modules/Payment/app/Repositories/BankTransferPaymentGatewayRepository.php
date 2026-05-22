<?php

declare(strict_types=1);

namespace Modules\Payment\Repositories;

use Modules\Payment\Contracts\PaymentGatewayInterface;
use Modules\Payment\Data\CheckoutSession;
use Modules\Payment\Data\PaymentNotificationResult;
use Modules\Payment\Models\Payment;

/**
 * Manual bank transfer does not use a hosted checkout; confirmation is done in-app.
 */
class BankTransferPaymentGatewayRepository implements PaymentGatewayInterface
{
    public function driver(): string
    {
        return 'bank_transfer';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function initiateCheckout(Payment $payment): CheckoutSession
    {
        abort(422, 'Bank transfer does not support hosted checkout.');
    }

    public function verifyNotification(array $payload): ?PaymentNotificationResult
    {
        return null;
    }
}
