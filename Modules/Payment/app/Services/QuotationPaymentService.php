<?php

declare(strict_types=1);

namespace Modules\Payment\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Message\Models\Message;
use Modules\Message\Models\Quotation;
use Modules\Payment\Contracts\PaymentGatewayInterface;
use Modules\Payment\Data\CheckoutSession;
use Modules\Payment\Data\PaymentNotificationResult;
use Modules\Payment\Models\Payment;
use Modules\Payment\Repositories\PaymentGatewayRepository;
use Modules\Payment\Support\MoneyAmountParser;

class QuotationPaymentService
{
    public function __construct(
        private readonly PaymentGatewayRepository $gateways,
    ) {}

    public function gateway(): PaymentGatewayInterface
    {
        return $this->gateways->default();
    }

    public function initiatePayHereCheckout(Quotation $quotation, User $customer): CheckoutSession
    {
        $this->assertCustomerCanPay($quotation, $customer);

        $gateway = $this->gateways->gateway('payhere');

        if (! $gateway->isConfigured()) {
            abort(503, 'PayHere is not configured. Add PAYHERE_MERCHANT_ID and PAYHERE_MERCHANT_SECRET to your environment.');
        }

        $payment = $this->createPendingPayment($quotation, $customer, Payment::METHOD_PAYHERE, 'payhere');

        return $gateway->initiateCheckout($payment);
    }

    public function recordBankTransfer(Quotation $quotation, User $customer): Payment
    {
        $this->assertCustomerCanPay($quotation, $customer);

        return DB::transaction(function () use ($quotation, $customer): Payment {
            $payment = Payment::query()->create([
                'payable_type' => $quotation->getMorphClass(),
                'payable_id' => $quotation->id,
                'payer_id' => $customer->id,
                'payee_id' => $quotation->influencer_id,
                'amount' => $quotation->price,
                'currency' => (string) config('payment.default_currency', 'LKR'),
                'method' => Payment::METHOD_BANK_TRANSFER,
                'gateway' => 'bank_transfer',
                'status' => Payment::STATUS_COMPLETED,
                'reference' => $quotation->reference,
                'external_order_id' => 'PAY-'.strtoupper(Str::random(16)),
                'completed_at' => now(),
                'metadata' => [
                    'quotation_uuid' => $quotation->uuid,
                    'conversation_id' => $quotation->conversation_id,
                ],
            ]);

            $this->markQuotationPaid($quotation, $payment);
            $this->notifyConversationPaid($quotation, $customer);

            return $payment;
        });
    }

    public function completeFromPayHereNotification(PaymentNotificationResult $result): ?Payment
    {
        $payment = Payment::query()
            ->where('external_order_id', $result->orderId)
            ->where('gateway', 'payhere')
            ->where('status', Payment::STATUS_PENDING)
            ->first();

        if ($payment === null) {
            return null;
        }

        if (! $result->successful) {
            $payment->update([
                'status' => Payment::STATUS_FAILED,
                'metadata' => array_merge($payment->metadata ?? [], [
                    'payhere_status_code' => $result->statusCode,
                ]),
            ]);

            return $payment;
        }

        return DB::transaction(function () use ($payment, $result): Payment {
            $payment->update([
                'status' => Payment::STATUS_COMPLETED,
                'external_payment_id' => $result->externalPaymentId,
                'completed_at' => now(),
                'metadata' => array_merge($payment->metadata ?? [], [
                    'payhere_status_code' => $result->statusCode,
                    'payhere_amount' => $result->amount,
                    'payhere_currency' => $result->currency,
                ]),
            ]);

            $quotation = $payment->payable;

            if ($quotation instanceof Quotation) {
                $this->markQuotationPaid($quotation, $payment);

                $payer = $payment->payer;
                if ($payer instanceof User) {
                    $this->notifyConversationPaid($quotation, $payer);
                }
            }

            return $payment->fresh();
        });
    }

    public function findPendingPaymentByOrderId(string $orderId): ?Payment
    {
        return Payment::query()
            ->where('external_order_id', $orderId)
            ->where('status', Payment::STATUS_PENDING)
            ->first();
    }

    private function createPendingPayment(
        Quotation $quotation,
        User $customer,
        string $method,
        string $gateway,
    ): Payment {
        $payment = Payment::query()->create([
            'payable_type' => $quotation->getMorphClass(),
            'payable_id' => $quotation->id,
            'payer_id' => $customer->id,
            'payee_id' => $quotation->influencer_id,
            'amount' => $quotation->price,
            'currency' => (string) config('payment.default_currency', 'LKR'),
            'method' => $method,
            'gateway' => $gateway,
            'status' => Payment::STATUS_PENDING,
            'reference' => $quotation->reference,
            'metadata' => [
                'quotation_uuid' => $quotation->uuid,
                'conversation_id' => $quotation->conversation_id,
                'amount_decimal' => MoneyAmountParser::toDecimal((string) $quotation->price),
            ],
        ]);

        $payment->update([
            'external_order_id' => $this->orderIdForPayment($payment),
        ]);

        return $payment->fresh();
    }

    private function orderIdForPayment(Payment $payment): string
    {
        return 'PAY-'.str_replace('-', '', $payment->uuid);
    }

    private function assertCustomerCanPay(Quotation $quotation, User $customer): void
    {
        if ($quotation->customer_id !== $customer->id) {
            abort(403);
        }

        if ($quotation->isPaid()) {
            abort(422, 'This quotation is already marked as paid.');
        }
    }

    private function markQuotationPaid(Quotation $quotation, Payment $payment): void
    {
        $quotation->update([
            'payment_status' => Quotation::PAYMENT_PAID,
            'paid_at' => $payment->completed_at ?? now(),
        ]);
    }

    private function notifyConversationPaid(Quotation $quotation, User $customer): void
    {
        $conversation = $quotation->conversation;

        Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $customer->id,
            'type' => Message::TYPE_TEXT,
            'body' => $this->paidChatMessage($quotation),
        ]);

        $conversation->update(['last_message_at' => now()]);
    }

    private function paidChatMessage(Quotation $quotation): string
    {
        $template = (string) config(
            'payment.quotation_chat_paid_message',
            '✅ Payment recorded for quotation :reference.',
        );

        return str_replace(':reference', $quotation->reference, $template);
    }
}
