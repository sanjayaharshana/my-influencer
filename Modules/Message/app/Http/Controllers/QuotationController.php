<?php

declare(strict_types=1);

namespace Modules\Message\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Message\Http\Requests\StoreQuotationRequest;
use Modules\Message\Models\Conversation;
use Modules\Message\Models\Message;
use Modules\Message\Models\Quotation;
use Modules\Payment\Support\PayoutDetails;

class QuotationController extends Controller
{
    public function store(StoreQuotationRequest $request, Conversation $conversation): RedirectResponse
    {
        $influencer = $request->user();
        assert($influencer instanceof User);

        if ($conversation->influencer_id !== $influencer->id) {
            abort(403);
        }

        $quotation = $this->createQuotationFromRequest($request, $conversation, $influencer);

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $influencer->id,
            'type' => Message::TYPE_TEXT,
            'body' => $quotation->chatMessageBody(),
        ]);

        $quotation->update(['message_id' => $message->id]);
        $conversation->update(['last_message_at' => now()]);

        return redirect()
            ->route('portal.messages.show', $conversation)
            ->with('status', 'Quotation sent with invoice link.');
    }

    public function show(Request $request, Quotation $quotation): View
    {
        $user = $request->user();
        assert($user instanceof User);

        if (! $quotation->involvesUser($user)) {
            abort(403);
        }

        $quotation->load(['influencer.bank', 'customer', 'conversation']);

        $isCustomerViewer = $quotation->customer_id === $user->id;
        $canPay = $isCustomerViewer && $quotation->isPendingPayment();

        return view('message::quotation-invoice', [
            'quotation' => $quotation,
            'isCustomerViewer' => $isCustomerViewer,
            'canPay' => $canPay,
            'platformLabels' => $quotation->platformLabels(),
            'payout' => PayoutDetails::fromUser($quotation->influencer),
            'payhereConfigured' => filled(config('payment.payhere.merchant_id'))
                && filled(config('payment.payhere.merchant_secret')),
        ]);
    }

    public function print(Request $request, Quotation $quotation): View
    {
        $user = $request->user();
        assert($user instanceof User);

        if (! $quotation->involvesUser($user)) {
            abort(403);
        }

        $quotation->load(['influencer', 'customer']);

        return view('message::quotation-invoice-print', [
            'quotation' => $quotation,
            'platformLabels' => $quotation->platformLabels(),
        ]);
    }

    private function createQuotationFromRequest(
        StoreQuotationRequest $request,
        Conversation $conversation,
        User $influencer,
    ): Quotation {
        $type = (string) $request->input('type');

        if ($type === Quotation::TYPE_PACKAGE) {
            return Quotation::query()->create([
                'conversation_id' => $conversation->id,
                'influencer_id' => $influencer->id,
                'customer_id' => $conversation->customer_id,
                'payment_status' => Quotation::PAYMENT_PENDING,
                'type' => Quotation::TYPE_PACKAGE,
                'campaign_name' => (string) $request->input('package_name'),
                'description' => $request->input('package_description'),
                'package_name' => (string) $request->input('package_name'),
                'price' => (string) $request->input('package_price'),
                'revision_count' => 0,
                'reel_count' => 0,
                'videos_count' => 0,
            ]);
        }

        $platforms = $request->input('platforms', []);
        if (! is_array($platforms)) {
            $platforms = [];
        }

        return Quotation::query()->create([
            'conversation_id' => $conversation->id,
            'influencer_id' => $influencer->id,
            'customer_id' => $conversation->customer_id,
            'payment_status' => Quotation::PAYMENT_PENDING,
            'type' => Quotation::TYPE_CUSTOM,
            'campaign_name' => (string) $request->input('campaign_name'),
            'description' => $request->input('description'),
            'revision_count' => (int) $request->input('revision_count'),
            'reel_count' => (int) $request->input('reel_count'),
            'videos_count' => (int) $request->input('videos_count'),
            'max_video_duration' => (string) $request->input('max_video_duration'),
            'delivery_date' => $request->input('delivery_date'),
            'price' => (string) $request->input('price'),
            'platforms' => array_values($platforms),
            'customer_can_upload' => $request->boolean('customer_can_upload'),
            'audience_tags' => $request->input('audience_tags', []),
            'agreement_accepted_at' => now(),
        ]);
    }
}
