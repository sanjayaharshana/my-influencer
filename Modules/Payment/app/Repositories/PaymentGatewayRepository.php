<?php

declare(strict_types=1);

namespace Modules\Payment\Repositories;

use InvalidArgumentException;
use Modules\Payment\Contracts\PaymentGatewayInterface;

/**
 * Resolves the active payment gateway implementation (repository) by driver name.
 */
class PaymentGatewayRepository
{
    public function __construct(
        private readonly PayHerePaymentGatewayRepository $payHere,
        private readonly BankTransferPaymentGatewayRepository $bankTransfer,
    ) {}

    public function driver(): string
    {
        return (string) config('payment.default_gateway', 'payhere');
    }

    public function gateway(?string $driver = null): PaymentGatewayInterface
    {
        $driver ??= $this->driver();

        return match ($driver) {
            'payhere' => $this->payHere,
            'bank_transfer' => $this->bankTransfer,
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$driver}]."),
        };
    }

    public function default(): PaymentGatewayInterface
    {
        return $this->gateway();
    }
}
