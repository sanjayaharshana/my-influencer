@php
    $audioUrl = $audioUrl ?? '';
@endphp
<div
    class="up-voice-player{{ ! empty($mine) ? ' up-voice-player--mine' : ' up-voice-player--theirs' }}"
    data-up-voice-player
    data-src="{{ $audioUrl }}"
>
    <button type="button" class="up-voice-player__play" data-up-voice-play aria-label="Play voice message">
        <i class="fa-solid fa-play" data-up-voice-play-icon aria-hidden="true"></i>
    </button>
    <div
        class="up-voice-player__wave"
        data-up-voice-wave
        role="slider"
        aria-label="Playback position"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="0"
        tabindex="0"
    ></div>
    <span class="up-voice-player__time" data-up-voice-time>0:00</span>
    <audio class="up-voice-player__audio" preload="metadata" src="{{ $audioUrl }}"></audio>
</div>
