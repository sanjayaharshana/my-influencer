@php
    $suggestions = $suggestions ?? [];
@endphp

@if (count($suggestions) > 0)
    <div class="up-messages-suggestions" data-up-messages-suggestions>
        <p class="up-messages-suggestions-label">
            <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
            Suggested first messages
        </p>
        <div class="up-messages-suggestions-list" role="list">
            @foreach ($suggestions as $suggestion)
                <button
                    type="button"
                    class="up-messages-suggestion-chip"
                    role="listitem"
                    data-up-msg-suggestion
                    data-suggestion-text="{{ $suggestion }}"
                >
                    {{ $suggestion }}
                </button>
            @endforeach
        </div>
    </div>
@endif
