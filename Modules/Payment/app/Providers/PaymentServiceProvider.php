<?php

namespace Modules\Payment\Providers;

use Illuminate\Contracts\Foundation\Application;
use Modules\Payment\Contracts\PaymentGatewayInterface;
use Modules\Payment\Repositories\BankTransferPaymentGatewayRepository;
use Modules\Payment\Repositories\PayHerePaymentGatewayRepository;
use Modules\Payment\Repositories\PaymentGatewayRepository;
use Nwidart\Modules\Support\ModuleServiceProvider;

class PaymentServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Payment';

    protected string $nameLower = 'payment';

    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function register(): void
    {
        parent::register();

        $this->app->singleton(PayHerePaymentGatewayRepository::class);
        $this->app->singleton(BankTransferPaymentGatewayRepository::class);
        $this->app->singleton(PaymentGatewayRepository::class);

        $this->app->bind(PaymentGatewayInterface::class, function (Application $app): PaymentGatewayInterface {
            return $app->make(PaymentGatewayRepository::class)->default();
        });
    }
}
