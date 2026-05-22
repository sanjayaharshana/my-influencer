@extends('layouts.userpanel')

@section('title', 'My influencer profile')

@php
    /** @var \App\Models\User $profileUser */
    $platformLabels = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
        'twitter' => 'X / Twitter',
        'linkedin' => 'LinkedIn',
    ];
    $platformIcons = [
        'facebook' => 'fa-brands fa-facebook-f',
        'instagram' => 'fa-brands fa-instagram',
        'tiktok' => 'fa-brands fa-tiktok',
        'youtube' => 'fa-brands fa-youtube',
        'twitter' => 'fa-brands fa-x-twitter',
        'linkedin' => 'fa-brands fa-linkedin-in',
    ];
    $platforms = is_array($profileUser->influencer_platforms ?? null) ? $profileUser->influencer_platforms : [];
    $links = is_array($profileUser->influencer_social_links ?? null) ? $profileUser->influencer_social_links : [];
    $categories = is_array($profileUser->influencer_categories ?? null) ? $profileUser->influencer_categories : [];
    $coverUrl = $profileUser->coverPhotoPublicUrl();
    $avatarUrl = $profileUser->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $profileUser->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
@endphp

@section('userpanel_content')
    <div class="userpanel-page up-prof-view">
        @if ($profileUser->needsInfluencerProfileWizard())
            <div class="up-prof-view-banner" role="status">
                Your profile is incomplete. Return to the <a href="{{ route('portal') }}">dashboard</a> to finish setup.
            </div>
        @elseif ($profileUser->hasRole('influencer') && $profileUser->needsInfluencerTypeSelection())
            <div class="up-prof-view-banner" role="status">
                Please add your <strong>creator types</strong> on the <a href="{{ route('portal') }}">dashboard</a>.
            </div>
        @endif

        <div
            class="up-prof-shell"
            data-upload-url="{{ route('portal.influencer-profile.photos') }}"
            data-csrf-token="{{ csrf_token() }}"
        >
            <div
                class="up-prof-cover @if ($coverUrl) has-image @endif"
                @if ($coverUrl) style="background-image: url({{ json_encode($coverUrl) }});" @endif
            >
                <div class="up-prof-cover-inner" aria-hidden="true"></div>
            </div>

            <div class="up-prof-identity">
                <div class="up-prof-avatar-wrap">
                    <div class="up-prof-avatar-ring">
                        <div class="up-prof-avatar-circle">
                            @if ($avatarUrl)
                                <img
                                    src="{{ $avatarUrl }}"
                                    alt=""
                                    class="up-prof-avatar-img"
                                    width="120"
                                    height="120"
                                    decoding="async"
                                />
                            @else
                                <span class="up-prof-avatar-fallback" aria-hidden="true">{{ $initials }}</span>
                            @endif
                        </div>
                        <div class="up-prof-avatar-hit">
                            <button type="button" class="up-prof-avatar-edit-btn" id="upProfAvatarEditBtn" aria-label="Change profile picture">
                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <input
                        type="file"
                        id="upProfAvatarQuick"
                        class="visually-hidden"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                        tabindex="-1"
                    />
                </div>
                <div class="up-prof-identity-main">
                    <p class="up-prof-kicker">Public profile</p>
                    <h1 class="up-prof-name">{{ $profileUser->name }}</h1>
                    <p class="up-prof-email">{{ $profileUser->email }}</p>
                    <div class="up-prof-badges">
                        @foreach ($profileUser->roles as $role)
                            <span class="up-prof-badge">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="up-prof-cover-actions">
                <button type="button" class="up-prof-cover-edit-btn" id="upProfCoverEditBtn" aria-label="Change cover photo">
                    <i class="fa-solid fa-image" aria-hidden="true"></i>
                    <span>Edit cover</span>
                </button>
            </div>

            <div class="up-prof-body">
                <aside class="up-prof-aside">
                    <section class="up-prof-card" aria-labelledby="upProfLoc">
                        <h2 id="upProfLoc" class="up-prof-card-title">Location &amp; web</h2>
                        <dl class="up-prof-dl">
                            <div>
                                <dt>City</dt>
                                <dd>{{ filled(trim((string) ($profileUser->city ?? ''))) ? $profileUser->city : '—' }}</dd>
                            </div>
                            <div>
                                <dt>Address</dt>
                                <dd>{{ filled(trim((string) ($profileUser->address ?? ''))) ? $profileUser->address : '—' }}</dd>
                            </div>
                            <div>
                                <dt>Website</dt>
                                <dd>
                                    @if (filled($profileUser->website ?? null))
                                        <a href="{{ $profileUser->website }}" class="up-prof-link" target="_blank" rel="noopener noreferrer">{{ $profileUser->website }}</a>
                                    @else
                                        —
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </section>
                </aside>

                <div class="up-prof-main">
                    <section class="up-prof-card" aria-labelledby="upProfAccount">
                        <h2 id="upProfAccount" class="up-prof-card-title">Account</h2>
                        <dl class="up-prof-dl">
                            <div>
                                <dt>Name</dt>
                                <dd>{{ $profileUser->name }}</dd>
                            </div>
                            <div>
                                <dt>Email</dt>
                                <dd>{{ $profileUser->email }}</dd>
                            </div>
                        </dl>
                        @if ($profileUser->hasRole('influencer'))
                            <div class="up-prof-niches-block">
                                <h3 class="up-prof-subtitle">Creator types</h3>
                                @php $nicheLabels = $profileUser->influencerNicheTypeLabels(); @endphp
                                @if (count($nicheLabels) === 0)
                                    <p class="up-prof-empty">—</p>
                                @else
                                    <ul class="up-prof-tags">
                                        @foreach ($nicheLabels as $lbl)
                                            <li><span class="up-prof-tag">{{ $lbl }}</span></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    </section>

                    <section class="up-prof-card" aria-labelledby="upProfCat">
                        <h2 id="upProfCat" class="up-prof-card-title">Content categories</h2>
                        @php
                            $catList = array_values(array_filter(array_map(fn ($t) => trim((string) $t), $categories)));
                        @endphp
                        @if (count($catList) === 0)
                            <p class="up-prof-empty">No categories saved yet.</p>
                        @else
                            <ul class="up-prof-tags">
                                @foreach ($catList as $c)
                                    <li><span class="up-prof-tag">{{ $c }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </section>

                    <section class="up-prof-card" aria-labelledby="upProfSocial">
                        <h2 id="upProfSocial" class="up-prof-card-title">Social presence</h2>
                        @if (count(array_filter($platforms)) === 0)
                            <p class="up-prof-empty">No platforms saved yet.</p>
                        @else
                            <ul class="up-prof-social">
                                @foreach ($platforms as $key)
                                    @php
                                        $keyStr = is_string($key) ? $key : (string) $key;
                                        if (trim($keyStr) === '') {
                                            continue;
                                        }
                                        $url = trim((string) ($links[$keyStr] ?? ''));
                                    @endphp
                                    <li class="up-prof-social-item">
                                        <span class="up-prof-social-icon" aria-hidden="true">
                                            <i class="{{ $platformIcons[$keyStr] ?? 'fa-solid fa-link' }}"></i>
                                        </span>
                                        <div class="up-prof-social-body">
                                            <span class="up-prof-social-name">{{ $platformLabels[$keyStr] ?? ucfirst($keyStr) }}</span>
                                            @if ($url !== '')
                                                <a href="{{ $url }}" class="up-prof-link up-prof-link--truncate" target="_blank" rel="noopener noreferrer">{{ $url }}</a>
                                            @else
                                                <span class="up-prof-muted">No URL saved</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>

                    <section class="up-prof-card up-prof-card--bank" aria-labelledby="upProfBank">
                        <h2 id="upProfBank" class="up-prof-card-title">Bank for payouts</h2>
                        <p class="up-prof-card-lead up-prof-card-lead--muted">Shown for your payout records only.</p>
                        <dl class="up-prof-dl">
                            <div>
                                <dt>Bank</dt>
                                <dd>{{ $profileUser->bank?->name ?? $profileUser->bank_name ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt>Branch</dt>
                                <dd>{{ filled($profileUser->bank_branch ?? null) ? $profileUser->bank_branch : '—' }}</dd>
                            </div>
                            <div>
                                <dt>Account number</dt>
                                <dd>{{ filled($profileUser->bank_account_number ?? null) ? $profileUser->bank_account_number : '—' }}</dd>
                            </div>
                            <div>
                                <dt>Account name</dt>
                                <dd>{{ filled($profileUser->bank_account_name ?? null) ? $profileUser->bank_account_name : '—' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>
            </div>
        </div>

        <div
            id="upCoverModal"
            class="up-cover-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="upCoverModalTitle"
            aria-hidden="true"
            hidden
        >
            <div class="up-cover-modal__backdrop" data-up-cover-close tabindex="-1"></div>
            <div class="up-cover-modal__panel">
                <div class="up-cover-modal__head">
                    <h2 id="upCoverModalTitle" class="up-cover-modal__title">Cover photo</h2>
                    <button type="button" class="up-cover-modal__x" data-up-cover-close aria-label="Close">&times;</button>
                </div>
                <div class="up-cover-modal__body">
                    <div class="up-cover-modal__copy">
                        <p><strong>Accepted files:</strong> JPEG, PNG, WebP, or GIF. <strong>Max size:</strong> 6&nbsp;MB.</p>
                        <p><strong>Shape:</strong> Your banner is shown wide — about <strong>3:1</strong> (for example 1500×500&nbsp;px or larger looks sharp). Anything else will be cropped to that shape.</p>
                        <p><strong>How to adjust:</strong> Drag the photo to choose what shows in the frame. Use the zoom slider or your trackpad/mouse wheel on the preview to get closer or farther. Then <strong>Save cover</strong>.</p>
                    </div>
                    <p id="upCoverModalErr" class="up-cover-modal__err" role="alert" hidden></p>
                    <div id="upCoverDropzone" class="up-cover-dropzone">
                        <input
                            type="file"
                            id="upProfCoverModalInput"
                            class="visually-hidden"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                            tabindex="-1"
                        />
                        <p class="up-cover-dropzone__title">Drag and drop an image here</p>
                        <p class="up-cover-dropzone__or">or</p>
                        <button type="button" class="btn btn-outline up-cover-dropzone__browse" id="upCoverBrowseBtn">
                            Choose file
                        </button>
                    </div>
                    <div id="upCoverEditor" class="up-cover-editor" hidden>
                        <div class="up-cover-editor__toolbar">
                            <p class="up-cover-editor__hint">Drag to reposition · wheel or slider to zoom</p>
                            <button type="button" class="btn btn-outline up-cover-editor__replace" id="upCoverReplaceBtn">
                                Different image
                            </button>
                        </div>
                        <div class="up-cover-editor__viewport">
                            <canvas id="upCoverCanvas" class="up-cover-editor__canvas" width="1680" height="560"></canvas>
                        </div>
                        <div class="up-cover-editor__zoom">
                            <label for="upCoverZoom">Zoom</label>
                            <input id="upCoverZoom" type="range" min="1" max="3" step="0.02" value="1" />
                        </div>
                    </div>
                </div>
                <div class="up-cover-modal__foot">
                    <button type="button" class="btn btn-outline" data-up-cover-close>Cancel</button>
                    <button type="button" class="btn btn-gold" id="upCoverSaveBtn" disabled>Save cover</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const shell = document.querySelector('.up-prof-shell');
            if (!shell) return;
            const uploadUrl = shell.getAttribute('data-upload-url');
            const csrf = shell.getAttribute('data-csrf-token');
            if (!uploadUrl || !csrf) return;

            const avatarWrap = document.querySelector('.up-prof-avatar-wrap');
            const cover = document.querySelector('.up-prof-cover');

            async function postOne(fieldName, file) {
                if (!file) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append(fieldName, file);
                const busy =
                    fieldName === 'cover_photo' && cover ? cover : fieldName === 'profile_photo' && avatarWrap ? avatarWrap : null;
                if (busy) busy.classList.add('is-uploading');
                try {
                    const res = await fetch(uploadUrl, {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin',
                        redirect: 'manual'
                    });
                    if (res.status === 302) {
                        const loc = res.headers.get('Location');
                        window.location.href = loc || window.location.href;
                        return;
                    }
                    if (res.ok) {
                        window.location.reload();
                        return;
                    }
                    window.location.reload();
                } finally {
                    if (busy) busy.classList.remove('is-uploading');
                }
            }

            const avBtn = document.getElementById('upProfAvatarEditBtn');
            const avInp = document.getElementById('upProfAvatarQuick');
            if (avBtn && avInp) {
                avBtn.addEventListener('click', () => avInp.click());
                avInp.addEventListener('change', () => {
                    const f = avInp.files && avInp.files[0];
                    avInp.value = '';
                    if (f) postOne('profile_photo', f);
                });
            }

            const COVER_MAX_BYTES = 6144 * 1024;
            const EXPORT_W = 1680;
            const EXPORT_H = 560;
            const ZOOM_MIN = 1;
            const ZOOM_MAX = 3;

            const modal = document.getElementById('upCoverModal');
            const dropzone = document.getElementById('upCoverDropzone');
            const modalInput = document.getElementById('upProfCoverModalInput');
            const browseBtn = document.getElementById('upCoverBrowseBtn');
            const editor = document.getElementById('upCoverEditor');
            const canvas = document.getElementById('upCoverCanvas');
            const zoomRange = document.getElementById('upCoverZoom');
            const errEl = document.getElementById('upCoverModalErr');
            const saveBtn = document.getElementById('upCoverSaveBtn');
            const replaceBtn = document.getElementById('upCoverReplaceBtn');
            const cvBtn = document.getElementById('upProfCoverEditBtn');

            if (!modal || !canvas || !modalInput) return;

            const ctx = canvas.getContext('2d');
            let img = null;
            let objectUrl = null;
            let panX = 0;
            let panY = 0;
            let zoom = 1;
            let dragging = false;
            let dragStartX = 0;
            let dragStartY = 0;
            let panStartX = 0;
            let panStartY = 0;
            let lastFocus = null;

            function showErr(msg) {
                if (!errEl) return;
                if (!msg) {
                    errEl.hidden = true;
                    errEl.textContent = '';
                    return;
                }
                errEl.textContent = msg;
                errEl.hidden = false;
            }

            function clampPan() {
                if (!img) return;
                const iw = img.naturalWidth;
                const ih = img.naturalHeight;
                const cw = EXPORT_W;
                const ch = EXPORT_H;
                const B = Math.max(cw / iw, ch / ih);
                const scale = B * zoom;
                const dw = iw * scale;
                const dh = ih * scale;
                const baseL = cw / 2 - dw / 2;
                const baseT = ch / 2 - dh / 2;
                const pxMax = -baseL;
                const pxMin = cw - dw - baseL;
                const pyMax = -baseT;
                const pyMin = ch - dh - baseT;
                panX = Math.min(pxMax, Math.max(pxMin, panX));
                panY = Math.min(pyMax, Math.max(pyMin, panY));
            }

            function drawCover() {
                if (!img || !ctx) return;
                const iw = img.naturalWidth;
                const ih = img.naturalHeight;
                const cw = EXPORT_W;
                const ch = EXPORT_H;
                const B = Math.max(cw / iw, ch / ih);
                const scale = B * zoom;
                const dw = iw * scale;
                const dh = ih * scale;
                const baseL = cw / 2 - dw / 2;
                const baseT = ch / 2 - dh / 2;
                const left = baseL + panX;
                const top = baseT + panY;
                ctx.fillStyle = '#0f0f10';
                ctx.fillRect(0, 0, cw, ch);
                ctx.drawImage(img, left, top, dw, dh);
            }

            function resetEditorState() {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                img = null;
                panX = 0;
                panY = 0;
                zoom = 1;
                if (zoomRange) zoomRange.value = '1';
                if (editor) editor.hidden = true;
                if (dropzone) dropzone.hidden = false;
                if (saveBtn) saveBtn.disabled = true;
                if (modalInput) modalInput.value = '';
                showErr('');
                if (ctx) ctx.clearRect(0, 0, EXPORT_W, EXPORT_H);
            }

            function backToDropzone() {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                img = null;
                panX = 0;
                panY = 0;
                zoom = 1;
                if (zoomRange) zoomRange.value = '1';
                if (editor) editor.hidden = true;
                if (dropzone) dropzone.hidden = false;
                if (saveBtn) saveBtn.disabled = true;
                if (modalInput) modalInput.value = '';
                if (ctx) ctx.clearRect(0, 0, EXPORT_W, EXPORT_H);
            }

            function closeCoverModal() {
                modal.hidden = true;
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('up-cover-modal-open');
                resetEditorState();
                if (lastFocus && typeof lastFocus.focus === 'function') {
                    try {
                        lastFocus.focus();
                    } catch (e) {}
                }
                lastFocus = null;
            }

            function openCoverModal(prefillFile) {
                lastFocus = document.activeElement;
                resetEditorState();
                modal.hidden = false;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('up-cover-modal-open');
                if (prefillFile) {
                    void loadCoverFile(prefillFile);
                } else {
                    showErr('');
                }
                try {
                    browseBtn?.focus();
                } catch (e) {}
            }

            function validateCoverFile(file) {
                if (!file || !file.type || !file.type.startsWith('image/')) {
                    return 'Please choose an image file (JPEG, PNG, WebP, or GIF).';
                }
                if (file.size > COVER_MAX_BYTES) {
                    return 'That file is larger than 6 MB. Choose a smaller image or compress it first.';
                }
                return '';
            }

            function loadCoverFile(file) {
                const msg = validateCoverFile(file);
                if (msg) {
                    showErr(msg);
                    return;
                }
                showErr('');
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);
                const next = new Image();
                next.onload = () => {
                    img = next;
                    panX = 0;
                    panY = 0;
                    zoom = 1;
                    if (zoomRange) zoomRange.value = '1';
                    clampPan();
                    drawCover();
                    if (dropzone) dropzone.hidden = true;
                    if (editor) editor.hidden = false;
                    if (saveBtn) saveBtn.disabled = false;
                };
                next.onerror = () => {
                    showErr('Could not read that image. Try a different file.');
                };
                next.src = objectUrl;
            }

            modal.querySelectorAll('[data-up-cover-close]').forEach((el) => {
                el.addEventListener('click', () => closeCoverModal());
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeCoverModal();
                }
            });

            browseBtn?.addEventListener('click', () => modalInput.click());

            modalInput.addEventListener('change', () => {
                const f = modalInput.files && modalInput.files[0];
                modalInput.value = '';
                if (f) loadCoverFile(f);
            });

            ['dragenter', 'dragover'].forEach((ev) => {
                dropzone?.addEventListener(ev, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('is-drag');
                });
            });
            ['dragleave', 'drop'].forEach((ev) => {
                dropzone?.addEventListener(ev, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (ev !== 'drop') dropzone.classList.remove('is-drag');
                });
            });
            dropzone?.addEventListener('drop', (e) => {
                dropzone.classList.remove('is-drag');
                const f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
                if (f) loadCoverFile(f);
            });

            zoomRange?.addEventListener('input', () => {
                zoom = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, parseFloat(zoomRange.value) || 1));
                clampPan();
                drawCover();
            });

            canvas.addEventListener(
                'wheel',
                (e) => {
                    if (!img || !modal.classList.contains('is-open')) return;
                    e.preventDefault();
                    const delta = e.deltaY > 0 ? -0.06 : 0.06;
                    zoom = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, zoom + delta));
                    if (zoomRange) zoomRange.value = String(zoom);
                    clampPan();
                    drawCover();
                },
                { passive: false }
            );

            function onPointerDown(e) {
                if (!img || e.button !== 0) return;
                dragging = true;
                dragStartX = e.clientX;
                dragStartY = e.clientY;
                panStartX = panX;
                panStartY = panY;
                canvas.setPointerCapture(e.pointerId);
            }

            function onPointerMove(e) {
                if (!dragging || !img) return;
                const rect = canvas.getBoundingClientRect();
                const scaleX = EXPORT_W / rect.width;
                const scaleY = EXPORT_H / rect.height;
                panX = panStartX + (e.clientX - dragStartX) * scaleX;
                panY = panStartY + (e.clientY - dragStartY) * scaleY;
                clampPan();
                drawCover();
            }

            function onPointerUp(e) {
                dragging = false;
                try {
                    canvas.releasePointerCapture(e.pointerId);
                } catch (err) {}
            }

            canvas.addEventListener('pointerdown', onPointerDown);
            canvas.addEventListener('pointermove', onPointerMove);
            canvas.addEventListener('pointerup', onPointerUp);
            canvas.addEventListener('pointercancel', onPointerUp);

            saveBtn?.addEventListener('click', () => {
                if (!img) return;
                drawCover();
                canvas.toBlob(
                    (blob) => {
                        if (!blob) {
                            showErr('Could not prepare the image. Try another file.');
                            return;
                        }
                        if (blob.size > COVER_MAX_BYTES) {
                            showErr('The edited image is still over 6 MB. Zoom out or use a smaller source file.');
                            return;
                        }
                        const file = new File([blob], 'cover.jpg', { type: 'image/jpeg' });
                        closeCoverModal();
                        postOne('cover_photo', file);
                    },
                    'image/jpeg',
                    0.88
                );
            });

            cvBtn?.addEventListener('click', (e) => {
                e.preventDefault();
                openCoverModal();
            });

            replaceBtn?.addEventListener('click', () => {
                backToDropzone();
                showErr('');
            });
        })();
    </script>
@endpush
