@php
    /** @var \App\Models\User $influencer */
    $influencer = $influencer ?? $profileUser ?? null;
    $variant = $variant ?? 'card';
    $useMessages = auth()->user()?->hasRole('customer')
        && $influencer
        && \Illuminate\Support\Facades\Route::has('portal.messages.start');
@endphp

@if ($useMessages)
    <a
        href="{{ route('portal.messages.start', $influencer) }}"
        class="up-explore-contact-btn up-explore-contact-btn--{{ $variant }}"
    >
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        <span>Contact</span>
    </a>
@elseif ($influencer)
    <a
        href="{{ $influencer->exploreContactMailtoUrl(auth()->user()?->name) }}"
        class="up-explore-contact-btn up-explore-contact-btn--{{ $variant }}"
    >
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        <span>Contact</span>
    </a>
@endif
