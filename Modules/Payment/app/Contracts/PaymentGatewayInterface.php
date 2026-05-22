<?php

declare(strict_types=1);

namespace Modules\Payment\Contracts;

use Modules\Payment\Data\CheckoutSession;
use Modules\Payment\Data\PaymentNotificationResult;
use Modules\Payment\Models\Payment;

interface PaymentGatewayInterface
{
    public function driver(): string;

    public function isConfigured(): bool;

    /**
     * Build a hosted checkout session for an existing pending payment record.
     */
    public function initiateCheckout(Payment $payment): CheckoutSession;

    /**
     * Verify and parse a gateway server notification (webhook).
     */
    public function verifyNotification(array $payload): ?PaymentNotificationResult;
}
