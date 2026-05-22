<?php

declare(strict_types=1);

namespace Modules\Payment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Message\Models\Quotation;
use Modules\Payment\Repositories\PaymentGatewayRepository;
use Modules\Payment\Services\QuotationPaymentService;

class QuotationPaymentController extends Controller
{
    public function __construct(
        private readonly QuotationPaymentService $quotationPayments,
        private readonly PaymentGatewayRepository $gateways,
    ) {}

    public function checkout(Request $request, Quotation $quotation): View|RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        if ($quotation->isPaid()) {
            return redirect()
                ->route('portal.quotations.show', $quotation->uuid)
                ->with('status', 'This quotation is already paid.');
        }

        $payhere = $this->gateways->gateway('payhere');
        if (! $payhere->isConfigured()) {
            return redirect()
                ->route('portal.quotations.show', $quotation->uuid)
                ->with('status', 'Online payment is not configured. Use bank transfer on the invoice or contact support.');
        }

        $session = $this->quotationPayments->initiatePayHereCheckout($quotation, $user);

        return view('payment::checkout.payhere', [
            'quotation' => $quotation,
            'session' => $session,
        ]);
    }

    public function return(Request $request, Quotation $quotation): RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        if ($quotation->customer_id !== $user->id) {
            abort(403);
        }

        if ($quotation->isPaid()) {
            return redirect()
                ->route('portal.quotations.show', $quotation->uuid)
                ->with('status', 'Payment successful. Thank you!');
        }

        return redirect()
            ->route('portal.quotations.show', $quotation->uuid)
            ->with('status', 'Payment is being processed. We will update your invoice once PayHere confirms payment.');
    }

    public function cancel(Request $request, Quotation $quotation): RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        if ($quotation->customer_id !== $user->id) {
            abort(403);
        }

        return redirect()
            ->route('portal.quotations.show', $quotation->uuid)
            ->with('status', 'Payment was cancelled. You can try again when ready.');
    }

    public function store(Request $request, Quotation $quotation): RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        if ($quotation->isPaid()) {
            return redirect()
                ->route('portal.quotations.show', $quotation->uuid)
                ->with('status', 'This quotation is already marked as paid.');
        }

        $this->quotationPayments->recordBankTransfer($quotation, $user);

        return redirect()
            ->route('portal.quotations.show', $quotation->uuid)
            ->with('status', 'Payment recorded. The influencer has been notified in chat.');
    }
}
