(function () {
    var ui = document.querySelector('[data-up-voice-ui]');
    var form = document.querySelector('[data-up-messages-form]');
    if (!ui || !form) return;

    var maxSeconds = parseInt(ui.getAttribute('data-max-seconds') || '120', 10);
    if (!maxSeconds || maxSeconds < 5) maxSeconds = 120;

    var fileInput = document.getElementById('upMessageAudio');
    var idleEl = ui.querySelector('[data-up-voice-idle]');
    var recEl = ui.querySelector('[data-up-voice-recording]');
    var previewEl = ui.querySelector('[data-up-voice-preview]');
    var previewAudio = ui.querySelector('[data-up-voice-preview-audio]');
    var timerEl = ui.querySelector('[data-up-voice-timer]');
    var startBtn = ui.querySelector('[data-up-voice-start]');
    var stopBtn = ui.querySelector('[data-up-voice-stop]');
    var cancelBtn = ui.querySelector('[data-up-voice-cancel]');
    var sendVoiceBtn = ui.querySelector('[data-up-voice-send]');
    var discardBtn = ui.querySelector('[data-up-voice-discard]');
    var textSendBtn = form.querySelector('[data-up-text-send]');

    var mediaRecorder = null;
    var chunks = [];
    var recTimer = null;
    var recStartedAt = 0;
    var pendingBlob = null;
    var pendingUrl = null;
    var activeStream = null;

    /**
     * Polyfill navigator.mediaDevices.getUserMedia (legacy + Safari quirks).
     */
    function ensureMediaDevices() {
        if (!navigator.mediaDevices) {
            navigator.mediaDevices = {};
        }

        if (typeof navigator.mediaDevices.getUserMedia === 'function') {
            return true;
        }

        var legacy =
            navigator.getUserMedia ||
            navigator.webkitGetUserMedia ||
            navigator.mozGetUserMedia ||
            navigator.msGetUserMedia;

        if (legacy) {
            navigator.mediaDevices.getUserMedia = function (constraints) {
                return new Promise(function (resolve, reject) {
                    legacy.call(navigator, constraints, resolve, reject);
                });
            };
            return true;
        }

        return false;
    }

    function isSecureRecordingContext() {
        if (typeof window.isSecureContext === 'boolean') {
            return window.isSecureContext;
        }
        var host = window.location.hostname;
        if (host === 'localhost' || host === '127.0.0.1' || host === '[::1]') {
            return true;
        }
        return window.location.protocol === 'https:';
    }

    function hasMediaRecorder() {
        return typeof MediaRecorder !== 'undefined';
    }

    function canRecordInBrowser() {
        if (!isSecureRecordingContext()) {
            return { ok: false, reason: 'insecure' };
        }
        if (!ensureMediaDevices()) {
            return { ok: false, reason: 'no-api' };
        }
        if (!hasMediaRecorder()) {
            return { ok: false, reason: 'no-recorder' };
        }
        return { ok: true, reason: '' };
    }

    var toastStack = null;

    function getToastStack() {
        if (!toastStack) {
            toastStack = document.createElement('div');
            toastStack.className = 'up-toast-stack';
            toastStack.setAttribute('aria-live', 'polite');
            toastStack.setAttribute('aria-relevant', 'additions');
            document.body.appendChild(toastStack);
        }
        return toastStack;
    }

    function showToast(msg, type) {
        if (!msg || !String(msg).trim()) return;

        var stack = getToastStack();
        var toast = document.createElement('p');
        toast.className = 'up-toast up-toast--' + (type || 'info');
        toast.setAttribute('role', 'status');
        toast.textContent = String(msg).trim();
        stack.appendChild(toast);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        var dismiss = function () {
            if (toast.classList.contains('is-leaving')) return;
            toast.classList.remove('is-visible');
            toast.classList.add('is-leaving');
            window.setTimeout(function () {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 220);
        };

        toast.addEventListener('click', dismiss);
        window.setTimeout(dismiss, 5200);
    }

    function showError(msg) {
        showToast(msg, 'warn');
    }

    function setMode(mode) {
        if (idleEl) idleEl.hidden = mode !== 'idle';
        if (recEl) recEl.hidden = mode !== 'recording';
        if (previewEl) previewEl.hidden = mode !== 'preview';
    }

    function formatTime(totalSec) {
        var m = Math.floor(totalSec / 60);
        var s = totalSec % 60;
        return m + ':' + String(s).padStart(2, '0');
    }

    function clearPending() {
        if (pendingUrl) {
            URL.revokeObjectURL(pendingUrl);
            pendingUrl = null;
        }
        pendingBlob = null;
        if (fileInput) {
            fileInput.value = '';
            fileInput.removeAttribute('capture');
        }
        if (previewAudio) previewAudio.removeAttribute('src');
    }

    function stopActiveStream() {
        if (!activeStream) return;
        activeStream.getTracks().forEach(function (t) {
            t.stop();
        });
        activeStream = null;
    }

    function attachBlobToForm(blob) {
        if (!fileInput || typeof DataTransfer === 'undefined') return false;
        var ext = 'webm';
        var mime = blob.type || 'audio/webm';
        if (mime.indexOf('ogg') !== -1) ext = 'ogg';
        else if (mime.indexOf('mp4') !== -1 || mime.indexOf('m4a') !== -1) ext = 'm4a';
        else if (mime.indexOf('mpeg') !== -1 || mime.indexOf('mp3') !== -1) ext = 'mp3';
        else if (mime.indexOf('wav') !== -1) ext = 'wav';

        var name = 'voice-' + Date.now() + '.' + ext;
        var file = blob instanceof File ? blob : new File([blob], name, { type: mime });
        var dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
        return true;
    }

    function showFilePreview(blobOrFile) {
        pendingBlob = blobOrFile;
        pendingUrl = URL.createObjectURL(blobOrFile);
        if (previewAudio) previewAudio.src = pendingUrl;
        setMode('preview');
    }

    function pickMimeType() {
        if (!hasMediaRecorder() || !MediaRecorder.isTypeSupported) {
            return '';
        }
        var types = [
            'audio/webm;codecs=opus',
            'audio/webm',
            'audio/mp4',
            'audio/aac',
            'audio/ogg;codecs=opus',
            'audio/ogg',
        ];
        for (var i = 0; i < types.length; i++) {
            if (MediaRecorder.isTypeSupported(types[i])) return types[i];
        }
        return '';
    }

    function openNativeAudioPicker(message) {
        if (!fileInput) {
            showError(message || 'Voice recording is not available.');
            return;
        }
        showError(message || '');
        fileInput.setAttribute('capture', 'user');
        fileInput.click();
    }

    function handleFileInputChange() {
        if (!fileInput || !fileInput.files || !fileInput.files.length) return;
        var file = fileInput.files[0];
        if (!file) return;
        fileInput.removeAttribute('capture');
        showFilePreview(file);
        showError('');
    }

    async function startRecording() {
        showError('');
        var support = canRecordInBrowser();

        if (!support.ok) {
            if (support.reason === 'insecure') {
                openNativeAudioPicker(
                    'Live recording needs HTTPS. Choose an audio file or use your device recorder below.'
                );
                return;
            }
            openNativeAudioPicker(
                'Live recording is unavailable here. Choose an audio file or use your device recorder.'
            );
            return;
        }

        try {
            var stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            activeStream = stream;
            chunks = [];
            var mime = pickMimeType();
            var options = mime ? { mimeType: mime } : undefined;

            try {
                mediaRecorder = options
                    ? new MediaRecorder(stream, options)
                    : new MediaRecorder(stream);
            } catch (recErr) {
                stopActiveStream();
                openNativeAudioPicker('Could not start the recorder. Choose an audio file instead.');
                return;
            }

            mediaRecorder.addEventListener('dataavailable', function (e) {
                if (e.data && e.data.size > 0) chunks.push(e.data);
            });

            mediaRecorder.addEventListener('stop', function () {
                stopActiveStream();
                var recorderMime = mediaRecorder ? mediaRecorder.mimeType : '';
                mediaRecorder = null;

                if (!chunks.length) {
                    showError('No audio captured. Try again.');
                    setMode('idle');
                    return;
                }

                var blobType = recorderMime || mime || 'audio/webm';
                pendingBlob = new Blob(chunks, { type: blobType });
                showFilePreview(pendingBlob);
            });

            if (typeof mediaRecorder.start === 'function') {
                try {
                    mediaRecorder.start(250);
                } catch (startErr) {
                    mediaRecorder.start();
                }
            }

            recStartedAt = Date.now();
            setMode('recording');
            if (startBtn) startBtn.disabled = true;

            recTimer = window.setInterval(function () {
                var elapsed = Math.floor((Date.now() - recStartedAt) / 1000);
                if (timerEl) timerEl.textContent = formatTime(elapsed);
                if (elapsed >= maxSeconds) stopRecording();
            }, 250);
        } catch (err) {
            stopActiveStream();
            var denied =
                err &&
                (err.name === 'NotAllowedError' ||
                    err.name === 'PermissionDeniedError' ||
                    err.name === 'SecurityError');
            if (denied) {
                showError('Microphone access was denied. Allow the mic in browser settings, or upload audio below.');
                openNativeAudioPicker('');
            } else {
                openNativeAudioPicker('Microphone unavailable. Choose an audio file or use your device recorder.');
            }
        }
    }

    function stopRecording() {
        if (recTimer) {
            window.clearInterval(recTimer);
            recTimer = null;
        }
        if (startBtn) startBtn.disabled = false;
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            try {
                mediaRecorder.requestData();
            } catch (e) {}
            mediaRecorder.stop();
        } else {
            stopActiveStream();
        }
    }

    function cancelRecording() {
        if (recTimer) {
            window.clearInterval(recTimer);
            recTimer = null;
        }
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
        mediaRecorder = null;
        chunks = [];
        stopActiveStream();
        if (startBtn) startBtn.disabled = false;
        clearPending();
        setMode('idle');
        showError('');
    }

    ensureMediaDevices();

    if (fileInput) {
        fileInput.addEventListener('change', handleFileInputChange);
    }

    if (startBtn) startBtn.addEventListener('click', startRecording);
    if (stopBtn) stopBtn.addEventListener('click', stopRecording);
    if (cancelBtn) cancelBtn.addEventListener('click', cancelRecording);

    if (discardBtn) {
        discardBtn.addEventListener('click', function () {
            clearPending();
            setMode('idle');
            showError('');
        });
    }

    if (sendVoiceBtn) {
        sendVoiceBtn.addEventListener('click', function () {
            if (!pendingBlob && (!fileInput || !fileInput.files || !fileInput.files.length)) {
                showError('Record or choose a voice message first.');
                return;
            }
            if (pendingBlob && !fileInput.files.length) {
                if (!attachBlobToForm(pendingBlob)) {
                    showError('Could not attach voice recording.');
                    return;
                }
            }
            showError('');
            sendVoiceBtn.disabled = true;
            if (textSendBtn) textSendBtn.disabled = true;
            form.submit();
        });
    }

    form.addEventListener('submit', function () {
        if (fileInput && fileInput.files && fileInput.files.length > 0) {
            return;
        }
        var body = form.querySelector('[name="body"]');
        if (body && body.value.trim() === '') {
            return;
        }
        clearPending();
    });

    setMode('idle');
})();
