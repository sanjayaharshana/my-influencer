<?php

declare(strict_types=1);

namespace Modules\Payment\Data;

final readonly class PaymentNotificationResult
{
    public function __construct(
        public string $orderId,
        public string $statusCode,
        public bool $successful,
        public ?string $externalPaymentId = null,
        public ?string $amount = null,
        public ?string $currency = null,
    ) {}
}
