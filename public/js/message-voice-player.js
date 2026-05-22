(function () {
    var BAR_COUNT = 52;
    var players = document.querySelectorAll('[data-up-voice-player]');
    if (!players.length) return;

    var activeAudio = null;

    function formatTime(seconds) {
        if (!isFinite(seconds) || seconds < 0) return '0:00';
        var s = Math.floor(seconds);
        var m = Math.floor(s / 60);
        s = s % 60;
        return m + ':' + String(s).padStart(2, '0');
    }

    function hashSeed(str) {
        var h = 0;
        for (var i = 0; i < str.length; i++) {
            h = (h << 5) - h + str.charCodeAt(i);
            h |= 0;
        }
        return Math.abs(h);
    }

    function fallbackPeaks(seedKey) {
        var seed = hashSeed(seedKey || 'voice');
        var peaks = [];
        for (var i = 0; i < BAR_COUNT; i++) {
            seed = (seed * 1103515245 + 12345) & 0x7fffffff;
            var n = (seed % 1000) / 1000;
            var wave = 0.35 + 0.55 * Math.abs(Math.sin((i / BAR_COUNT) * Math.PI * 3 + n * 2));
            peaks.push(Math.min(1, wave * (0.55 + n * 0.45)));
        }
        return peaks;
    }

    function peaksFromBuffer(channel, barCount) {
        var length = channel.length;
        var block = Math.max(1, Math.floor(length / barCount));
        var peaks = [];
        for (var i = 0; i < barCount; i++) {
            var start = i * block;
            var end = Math.min(start + block, length);
            var max = 0;
            for (var j = start; j < end; j++) {
                var v = Math.abs(channel[j]);
                if (v > max) max = v;
            }
            peaks.push(max);
        }
        var top = Math.max.apply(null, peaks) || 1;
        return peaks.map(function (p) {
            return Math.max(0.12, Math.min(1, p / top));
        });
    }

    async function loadPeaks(src) {
        if (!src) return fallbackPeaks('empty');

        if (typeof AudioContext === 'undefined' && typeof webkitAudioContext === 'undefined') {
            return fallbackPeaks(src);
        }

        try {
            var Ctx = window.AudioContext || window.webkitAudioContext;
            var ctx = new Ctx();
            var res = await fetch(src, { credentials: 'same-origin' });
            if (!res.ok) throw new Error('fetch');
            var buf = await res.arrayBuffer();
            var decoded = await ctx.decodeAudioData(buf);
            var channel = decoded.getChannelData(0);
            var peaks = peaksFromBuffer(channel, BAR_COUNT);
            if (ctx.close) await ctx.close();
            return peaks;
        } catch (e) {
            return fallbackPeaks(src);
        }
    }

    function renderBars(waveEl, peaks, progress) {
        if (!waveEl) return;
        var pct = Math.max(0, Math.min(1, progress || 0));
        var playedCount = Math.floor(peaks.length * pct);
        waveEl.innerHTML = '';
        for (var i = 0; i < peaks.length; i++) {
            var bar = document.createElement('span');
            bar.className = 'up-voice-player__bar';
            if (i < playedCount) bar.classList.add('is-played');
            bar.style.setProperty('--h', Math.round(peaks[i] * 100) + '%');
            waveEl.appendChild(bar);
        }
    }

    function setPlayIcon(btn, playing) {
        var icon = btn && btn.querySelector('[data-up-voice-play-icon]');
        if (!icon) return;
        icon.className = playing ? 'fa-solid fa-pause' : 'fa-solid fa-play';
    }

    function pauseOthers(exceptAudio) {
        document.querySelectorAll('.up-voice-player__audio').forEach(function (a) {
            if (a !== exceptAudio && !a.paused) {
                a.pause();
            }
        });
        document.querySelectorAll('[data-up-voice-play].is-playing').forEach(function (btn) {
            if (!exceptAudio || btn.closest('[data-up-voice-player]') !== exceptAudio.closest('[data-up-voice-player]')) {
                btn.classList.remove('is-playing');
                setPlayIcon(btn, false);
            }
        });
    }

    function initPlayer(root) {
        var src = root.getAttribute('data-src') || '';
        var audio = root.querySelector('.up-voice-player__audio');
        var playBtn = root.querySelector('[data-up-voice-play]');
        var waveEl = root.querySelector('[data-up-voice-wave]');
        var timeEl = root.querySelector('[data-up-voice-time]');
        if (!audio || !playBtn || !waveEl) return;

        var peaks = fallbackPeaks(src);
        var ready = false;

        root.classList.add('is-loading');
        renderBars(waveEl, peaks, 0);

        loadPeaks(src).then(function (loaded) {
            peaks = loaded;
            ready = true;
            root.classList.remove('is-loading');
            var progress = audio.duration ? audio.currentTime / audio.duration : 0;
            renderBars(waveEl, peaks, progress);
        });

        function progress() {
            if (!audio.duration) return 0;
            return audio.currentTime / audio.duration;
        }

        function updateUi() {
            var p = progress();
            renderBars(waveEl, peaks, p);
            if (waveEl) waveEl.setAttribute('aria-valuenow', String(Math.round(p * 100)));
            if (timeEl) {
                if (audio.paused && (!audio.currentTime || audio.ended)) {
                    timeEl.textContent = audio.duration ? formatTime(audio.duration) : '0:00';
                } else {
                    timeEl.textContent = formatTime(audio.currentTime);
                }
            }
        }

        function seekFromEvent(e) {
            if (!audio.duration) return;
            var rect = waveEl.getBoundingClientRect();
            var x = e.clientX !== undefined ? e.clientX : rect.left;
            if (e.touches && e.touches[0]) x = e.touches[0].clientX;
            var pct = Math.max(0, Math.min(1, (x - rect.left) / rect.width));
            audio.currentTime = pct * audio.duration;
            updateUi();
        }

        playBtn.addEventListener('click', function () {
            if (!audio.duration && audio.readyState < 1) {
                audio.load();
            }
            if (audio.paused) {
                pauseOthers(audio);
                activeAudio = audio;
                audio.play().catch(function () {});
                playBtn.classList.add('is-playing');
                setPlayIcon(playBtn, true);
            } else {
                audio.pause();
                playBtn.classList.remove('is-playing');
                setPlayIcon(playBtn, false);
            }
        });

        audio.addEventListener('loadedmetadata', updateUi);
        audio.addEventListener('durationchange', updateUi);
        audio.addEventListener('timeupdate', updateUi);
        audio.addEventListener('ended', function () {
            playBtn.classList.remove('is-playing');
            setPlayIcon(playBtn, false);
            audio.currentTime = 0;
            updateUi();
        });
        audio.addEventListener('pause', function () {
            if (audio.currentTime === 0 || audio.ended) {
                playBtn.classList.remove('is-playing');
                setPlayIcon(playBtn, false);
            }
            updateUi();
        });
        audio.addEventListener('play', function () {
            pauseOthers(audio);
            playBtn.classList.add('is-playing');
            setPlayIcon(playBtn, true);
        });

        waveEl.addEventListener('click', seekFromEvent);
        waveEl.addEventListener('keydown', function (e) {
            if (!audio.duration) return;
            if (e.key === 'ArrowRight') {
                audio.currentTime = Math.min(audio.duration, audio.currentTime + 2);
                updateUi();
                e.preventDefault();
            } else if (e.key === 'ArrowLeft') {
                audio.currentTime = Math.max(0, audio.currentTime - 2);
                updateUi();
                e.preventDefault();
            }
        });

        updateUi();
    }

    players.forEach(initPlayer);
})();
