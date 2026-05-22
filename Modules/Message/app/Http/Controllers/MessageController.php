<?php

declare(strict_types=1);

namespace Modules\Message\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Modules\Message\Http\Requests\StoreMessageRequest;
use Modules\Message\Models\Conversation;
use Modules\Message\Models\Message;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        assert($user !== null);

        return view('message::index', [
            'conversations' => $this->conversationsFor($user),
            'isCustomerViewer' => $user->hasRole('customer'),
        ]);
    }

    public function startWithInfluencer(Request $request, User $influencer): RedirectResponse
    {
        $customer = $request->user();
        assert($customer !== null);

        if (! $customer->hasRole('customer')) {
            abort(403);
        }

        if (! $influencer->isDiscoverableInfluencer()) {
            abort(404);
        }

        $conversation = Conversation::findOrCreateForCustomerAndInfluencer($customer, $influencer);

        return redirect()->route('portal.messages.show', $conversation);
    }

    public function panelForInfluencer(Request $request, User $influencer): View
    {
        $customer = $request->user();
        assert($customer !== null);

        if (! $customer->hasRole('customer')) {
            abort(403);
        }

        if (! $influencer->isDiscoverableInfluencer()) {
            abort(404);
        }

        $conversation = Conversation::findOrCreateForCustomerAndInfluencer($customer, $influencer);
        $conversation->markReadFor($customer);

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('message::partials.explore-panel', [
            'conversation' => $conversation,
            'messages' => $messages,
            'counterpart' => $influencer,
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        assert($user !== null);

        $conversation->markReadFor($user);

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        $counterpart = $conversation->counterpartFor($user);

        $isCustomer = $user->hasRole('customer');
        $isInfluencer = $user->hasRole('influencer');

        $customerHasReplied = $messages->contains(
            fn (Message $message) => $message->sender_id === $conversation->customer_id
        );

        return view('message::show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'counterpart' => $counterpart,
            'conversations' => $this->conversationsFor($user),
            'isCustomerViewer' => $isCustomer,
            'isInfluencerViewer' => $isInfluencer,
            'showMessageSuggestions' => $isCustomer && ! $customerHasReplied,
            'messageSuggestions' => $isCustomer
                ? config('message.customer_chat_suggestions', [])
                : [],
            'influencerPackages' => $isInfluencer
                ? config('message.influencer_packages', [])
                : [],
            'quotationPlatforms' => $isInfluencer
                ? config('message.quotation_platforms', [])
                : [],
            'influencerAgreementText' => $isInfluencer
                ? $this->influencerAgreementText()
                : null,
            'maxVoiceSeconds' => (int) config('message.max_voice_seconds', 120),
        ]);
    }

    /**
     * @return Collection<int, Conversation>
     */
    private function conversationsFor(User $user): Collection
    {
        $query = Conversation::query()
            ->with(['customer', 'influencer', 'latestMessage.sender'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at');

        if ($user->hasRole('customer')) {
            return $query->where('customer_id', $user->id)->get();
        }

        if ($user->hasRole('influencer')) {
            return $query->where('influencer_id', $user->id)->get();
        }

        return collect();
    }

    public function store(StoreMessageRequest $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        assert($user !== null);

        $message = $this->createMessage($conversation, $user, $request);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'html' => view('message::partials.bubble', [
                    'message' => $message->load('sender'),
                ])->render(),
            ]);
        }

        $status = $message->isVoice() ? 'Voice message sent.' : 'Message sent.';

        return redirect()
            ->route('portal.messages.show', $conversation)
            ->with('status', $status);
    }

    private function influencerAgreementText(): ?string
    {
        $relative = (string) config('message.influencer_agreement_path', 'agreements/influencer-profile.txt');
        $path = public_path($relative);

        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $text = trim((string) file_get_contents($path));

        return $text !== '' ? $text : null;
    }

    private function createMessage(Conversation $conversation, User $sender, StoreMessageRequest $request): Message
    {
        $body = trim((string) $request->input('body', ''));
        $audioPath = null;
        $type = Message::TYPE_TEXT;

        if ($request->hasFile('audio')) {
            /** @var UploadedFile $file */
            $file = $request->file('audio');
            $audioPath = $file->store('message-audio/'.$conversation->id, 'public');
            $type = Message::TYPE_VOICE;
        }

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'type' => $type,
            'body' => $body !== '' ? $body : null,
            'audio_path' => $audioPath,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return $message;
    }
}
