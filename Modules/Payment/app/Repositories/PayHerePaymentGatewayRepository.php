<?php

declare(strict_types=1);

namespace Modules\Payment\Repositories;

use App\Models\User;
use Modules\Message\Models\Quotation;
use Modules\Payment\Contracts\PaymentGatewayInterface;
use Modules\Payment\Data\CheckoutSession;
use Modules\Payment\Data\PaymentNotificationResult;
use Modules\Payment\Models\Payment;
use Modules\Payment\Support\MoneyAmountParser;

class PayHerePaymentGatewayRepository implements PaymentGatewayInterface
{
    public function driver(): string
    {
        return 'payhere';
    }

    public function isConfigured(): bool
    {
        return filled(config('payment.payhere.merchant_id'))
            && filled(config('payment.payhere.merchant_secret'));
    }

    public function initiateCheckout(Payment $payment): CheckoutSession
    {
        if (! $this->isConfigured()) {
            abort(503, 'PayHere is not configured.');
        }

        $payment->loadMissing(['payer', 'payable']);
        $quotation = $payment->payable;

        if (! $quotation instanceof Quotation) {
            abort(422, 'Invalid payable for PayHere checkout.');
        }

        $payer = $payment->payer;
        assert($payer instanceof User);

        $amount = MoneyAmountParser::toDecimal((string) $payment->amount);
        if ($amount <= 0) {
            abort(422, 'Payment amount is invalid.');
        }

        $currency = (string) $payment->currency;
        $orderId = (string) $payment->external_order_id;
        $formattedAmount = MoneyAmountParser::formatForPayHere($amount);
        $hash = $this->checkoutHash($orderId, $formattedAmount, $currency);

        $nameParts = preg_split('/\s+/', trim($payer->name), 2) ?: [$payer->name, ''];
        $firstName = $nameParts[0] ?? $payer->name;
        $lastName = $nameParts[1] ?? '';

        $fields = [
            'merchant_id' => (string) config('payment.payhere.merchant_id'),
            'return_url' => route('portal.quotations.payment.return', $quotation->uuid),
            'cancel_url' => route('portal.quotations.payment.cancel', $quotation->uuid),
            'notify_url' => route('payment.payhere.notify'),
            'order_id' => $orderId,
            'items' => 'Quotation '.$quotation->reference,
            'amount' => $formattedAmount,
            'currency' => $currency,
            'hash' => $hash,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $payer->email,
            'phone' => (string) config('payment.payhere.default_phone', ''),
            'address' => (string) ($payer->address ?? config('payment.payhere.default_address', '')),
            'city' => (string) ($payer->city ?? config('payment.payhere.default_city', 'Colombo')),
            'country' => (string) config('payment.payhere.default_country', 'Sri Lanka'),
        ];

        return new CheckoutSession(
            actionUrl: $this->checkoutUrl(),
            fields: $fields,
            useJavascriptSdk: (bool) config('payment.payhere.use_javascript_sdk', true),
            sdkScriptUrl: (string) config('payment.payhere.sdk_script_url', 'https://www.payhere.lk/lib/payhere.js'),
        );
    }

    public function verifyNotification(array $payload): ?PaymentNotificationResult
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $merchantId = (string) ($payload['merchant_id'] ?? '');
        $orderId = (string) ($payload['order_id'] ?? '');
        $amount = (string) ($payload['payhere_amount'] ?? '');
        $currency = (string) ($payload['payhere_currency'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $md5sig = strtoupper((string) ($payload['md5sig'] ?? ''));

        if ($merchantId === '' || $orderId === '' || $md5sig === '') {
            return null;
        }

        if ($merchantId !== (string) config('payment.payhere.merchant_id')) {
            return null;
        }

        $expected = $this->notificationHash($orderId, $amount, $currency, $statusCode);

        if (! hash_equals($expected, $md5sig)) {
            return null;
        }

        return new PaymentNotificationResult(
            orderId: $orderId,
            statusCode: $statusCode,
            successful: $statusCode === '2',
            externalPaymentId: isset($payload['payment_id']) ? (string) $payload['payment_id'] : null,
            amount: $amount,
            currency: $currency,
        );
    }

    private function checkoutUrl(): string
    {
        return (bool) config('payment.payhere.sandbox', true)
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout';
    }

    private function checkoutHash(string $orderId, string $amount, string $currency): string
    {
        $merchantId = (string) config('payment.payhere.merchant_id');
        $secretHash = strtoupper(md5((string) config('payment.payhere.merchant_secret')));

        return strtoupper(md5($merchantId.$orderId.$amount.$currency.$secretHash));
    }

    private function notificationHash(string $orderId, string $amount, string $currency, string $statusCode): string
    {
        $merchantId = (string) config('payment.payhere.merchant_id');
        $secretHash = strtoupper(md5((string) config('payment.payhere.merchant_secret')));

        return strtoupper(md5($merchantId.$orderId.$amount.$currency.$statusCode.$secretHash));
    }
}
