@php
    /** @var \Modules\Message\Models\Message $message */
    $mine = $message->isFrom(auth()->user());
@endphp

<div class="up-messages-bubble-row{{ $mine ? ' is-mine' : ' is-theirs' }}">
    <div class="up-messages-bubble{{ $message->isVoice() ? ' up-messages-bubble--voice' : '' }}">
        @if ($message->isVoice() && $message->audioPublicUrl())
            <div class="up-messages-voice-playback">
                @include('message::partials.voice-player', [
                    'audioUrl' => $message->audioPublicUrl(),
                    'mine' => $mine,
                ])
            </div>
        @endif
        @if (filled(trim((string) ($message->body ?? ''))))
            @php
                $bodyHtml = e((string) $message->body);
                $bodyHtml = nl2br($bodyHtml, false);
                $bodyHtml = preg_replace(
                    '~\b(https?://[^\s<]+)~i',
                    '<a href="$1" class="up-messages-bubble-link" target="_blank" rel="noopener noreferrer">$1</a>',
                    $bodyHtml
                ) ?? $bodyHtml;
            @endphp
            <p class="up-messages-bubble-text">{!! $bodyHtml !!}</p>
        @endif
        <time class="up-messages-bubble-time" datetime="{{ $message->created_at->toAtomString() }}">
            {{ $message->created_at->format('M j, g:i A') }}
            @if ($mine && $message->read_at)
                <span class="up-messages-bubble-read" aria-label="Read"> · Read</span>
            @endif
        </time>
    </div>
</div>
