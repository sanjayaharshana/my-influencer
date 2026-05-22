<div
    class="up-messages-voice-ui"
    data-up-voice-ui
    data-max-seconds="{{ $maxVoiceSeconds ?? 120 }}"
>
    <input
        type="file"
        name="audio"
        id="upMessageAudio"
        class="up-messages-voice-file"
        accept="audio/*,video/webm,audio/webm,audio/ogg,audio/mpeg,audio/mp4,audio/x-m4a,audio/wav,.webm,.m4a,.mp3,.ogg,.wav"
        hidden
    />

    <div class="up-messages-voice-idle" data-up-voice-idle>
        <button
            type="button"
            class="up-messages-voice-btn"
            data-up-voice-start
            title="Record voice message"
            aria-label="Record voice message"
        >
            <i class="fa-solid fa-microphone" aria-hidden="true"></i>
        </button>
    </div>

    <div class="up-messages-voice-recording" data-up-voice-recording hidden>
        <span class="up-messages-voice-rec-dot" aria-hidden="true"></span>
        <span class="up-messages-voice-rec-label">Recording</span>
        <span class="up-messages-voice-timer" data-up-voice-timer>0:00</span>
        <button type="button" class="up-messages-voice-stop" data-up-voice-stop>
            <i class="fa-solid fa-stop" aria-hidden="true"></i>
            Stop
        </button>
        <button type="button" class="up-messages-voice-cancel" data-up-voice-cancel>
            Cancel
        </button>
    </div>

    <div class="up-messages-voice-preview" data-up-voice-preview hidden>
        <audio controls preload="metadata" data-up-voice-preview-audio></audio>
        <div class="up-messages-voice-preview-actions">
            <button type="button" class="btn btn-gold up-messages-voice-send" data-up-voice-send>
                <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                Send voice
            </button>
            <button type="button" class="up-messages-voice-discard" data-up-voice-discard>
                Discard
            </button>
        </div>
    </div>
</div>
