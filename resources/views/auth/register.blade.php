@extends('layouts.app')

@section('content')
    @php
        $selectedRole = old('role');
        $startStep = 1;
        if ($errors->has('email') || $errors->has('password')) {
            $startStep = 3;
        } elseif (filled($selectedRole) || $errors->has('name') || $errors->has('profile_picture')) {
            $startStep = 2;
        }
    @endphp

    <section class="section register-fullpage">
        <div class="register-anim-bg" aria-hidden="true">
            <span class="register-anim-blob a"></span>
            <span class="register-anim-blob b"></span>
            <span class="register-anim-blob c"></span>
            <span class="register-anim-sparkle"></span>
            <div class="register-cube-bg" aria-hidden="true">
                @foreach (range(1, 18) as $i)
                    <span class="register-cube"><span class="register-cube-iso"></span></span>
                @endforeach
            </div>
        </div>
        <div class="container" style="">
            <div class="register-wizard-shell">
                <div class="register-wizard-head">
                    <p class="register-kicker">Create Account</p>
                    <h1>Join MyInfluence in three easy steps</h1>
                    <p>Pick your account type, add your profile, and secure your account.</p>
                </div>

                <div class="wizard-progress" aria-label="Registration progress">
                    <div class="wizard-step" id="step-1-indicator">
                        <span>1</span>
                        <p>Choose Type</p>
                    </div>
                    <div class="wizard-line"></div>
                    <div class="wizard-step" id="step-2-indicator">
                        <span>2</span>
                        <p>Name & Photo</p>
                    </div>
                    <div class="wizard-line"></div>
                    <div class="wizard-step" id="step-3-indicator">
                        <span>3</span>
                        <p>Email & Password</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registerWizard" data-current-step="{{ $startStep }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="role" id="selectedRole" value="{{ $selectedRole }}">

                    <div id="wizardStep1" class="wizard-panel">
                        <h2>Select your account type</h2>
                        <p class="panel-copy">This helps us tailor your dashboard experience from day one.</p>
                        @error('role')
                            <p class="error-copy">{{ $message }}</p>
                        @enderror

                        <div class="role-grid">
                            <button type="button" class="role-card {{ $selectedRole === 'influencer' ? 'role-card-active' : '' }}" data-role="influencer">
                                <span class="role-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L14.4 8.1L20 8.8L16 12.7L17 18.3L12 15.5L7 18.3L8 12.7L4 8.8L9.6 8.1L12 3Z" stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                </span>
                                <strong>Influencer</strong>
                                <span>Promote brands, manage campaigns, and track collaborations.</span>
                            </button>
                            <button type="button" class="role-card {{ $selectedRole === 'customer' ? 'role-card-active' : '' }}" data-role="customer">
                                <span class="role-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" stroke="currentColor" stroke-width="1.5" />
                                        <path d="M4 21C4 17.6863 7.58172 15 12 15C16.4183 15 20 17.6863 20 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <strong>Customer</strong>
                                <span>Discover creators, launch campaigns, and manage approvals.</span>
                            </button>
                        </div>

                        <div class="wizard-actions">
                            <button type="button" class="btn btn-gold" id="toStep2">Continue</button>
                        </div>
                    </div>

                    <div id="wizardStep2" class="wizard-panel is-hidden">
                        <div class="field-stack">
                            <label for="name">What is your name</label>
                            <div class="input-wrap">
                                <span class="input-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" stroke="currentColor" stroke-width="1.5" />
                                        <path d="M4 21C4 17.6863 7.58172 15 12 15C16.4183 15 20 17.6863 20 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
                            </div>
                            @error('name')
                                <p class="error-copy">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-stack">
                            <label for="profile_picture">Upload Profile Picture</label>
                            <label for="profile_picture" class="dropzone" id="profileDropzone">
                                <input id="profile_picture" name="profile_picture" type="file" accept="image/*" required class="dropzone-input">
                                <div class="dropzone-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 16V7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                        <path d="M8.5 10.5L12 7L15.5 10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="3" y="4" width="18" height="16" rx="3" stroke="currentColor" stroke-width="1.4" />
                                    </svg>
                                </div>
                                <p class="dropzone-title">Drag and drop your photo here</p>
                                <p class="dropzone-subtitle">or click to browse (JPG, PNG, WEBP up to 2MB)</p>
                                <p class="dropzone-file" id="profileFileName">No file selected</p>
                                <img id="profilePreview" class="profile-preview is-hidden" alt="Profile preview">
                            </label>
                            @error('profile_picture')
                                <p class="error-copy">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="wizard-actions wizard-actions-split">
                            <button type="button" class="btn btn-outline" id="backToStep1">Back</button>
                            <button type="button" class="btn btn-gold" id="toStep3">Continue</button>
                        </div>
                    </div>

                    <div id="wizardStep3" class="wizard-panel is-hidden">
                        <h2>Account security</h2>
                        <p class="panel-copy">Set your email and password for login.</p>

                        <div class="field-stack">
                            <label for="email">Email</label>
                            <div class="input-wrap">
                                <span class="input-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M4 6.5H20V17.5H4V6.5Z" stroke="currentColor" stroke-width="1.5" />
                                        <path d="M4 7L12 13L20 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                                <p class="error-copy">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-stack">
                            <label for="password">Password</label>
                            <div class="input-wrap">
                                <span class="input-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <rect x="5" y="11" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.5" />
                                        <path d="M8 11V8.5C8 6.01472 10.0147 4 12.5 4C14.9853 4 17 6.01472 17 8.5V11" stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                </span>
                                <input id="password" name="password" type="password" required>
                            </div>
                            @error('password')
                                <p class="error-copy">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="wizard-actions wizard-actions-split">
                            <button type="button" class="btn btn-outline" id="backToStep2">Back</button>
                            <button class="btn btn-gold" type="submit">Create Account</button>
                        </div>
                    </div>
                </form>
            </div>

            <p class="register-login-prompt">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </section>

    <div id="cropModal" class="crop-modal is-hidden" role="dialog" aria-modal="true" aria-labelledby="cropModalTitle">
        <div class="crop-modal-card">
            <h3 id="cropModalTitle">Crop your profile picture</h3>
            <p>Adjust the image and save. We resize it for a clean profile look.</p>
            <div class="crop-image-wrap">
                <img id="cropImage" alt="Crop preview">
            </div>
            <div class="crop-toolbar">
                <button type="button" class="btn btn-outline crop-tool-btn" id="cropRotateLeftBtn">Rotate Left</button>
                <button type="button" class="btn btn-outline crop-tool-btn" id="cropRotateRightBtn">Rotate Right</button>
                <button type="button" class="btn btn-outline crop-tool-btn" id="cropZoomInBtn">Zoom In</button>
                <button type="button" class="btn btn-outline crop-tool-btn" id="cropZoomOutBtn">Zoom Out</button>
                <button type="button" class="btn btn-outline crop-tool-btn" id="cropResetBtn">Reset</button>
            </div>
            <div class="crop-actions">
                <button type="button" class="btn btn-outline" id="cropCancelBtn">Cancel</button>
                <button type="button" class="btn btn-gold" id="cropApplyBtn">Apply</button>
            </div>
        </div>
    </div>

    <style>
        .register-wizard-shell {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
            min-height: calc(100vh - 140px);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-fullpage {
            position: relative;
            padding: 0 0 2rem;
        }

        .register-anim-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .register-wizard-shell {
            position: relative;
            z-index: 1;
        }

        .register-anim-blob {
            position: absolute;
            width: 46vmin;
            height: 46vmin;
            max-width: 520px;
            max-height: 520px;
            border-radius: 999px;
            filter: blur(28px);
            opacity: 0.22;
            transform: translate3d(0, 0, 0);
            mix-blend-mode: screen;
            background: radial-gradient(circle at 30% 30%, rgba(212, 175, 55, 0.75), rgba(212, 175, 55, 0) 62%);
            animation: registerBlobDrift 18s ease-in-out infinite;
        }

        .register-anim-blob.a {
            left: -10vmin;
            top: -12vmin;
            animation-duration: 22s;
        }

        .register-anim-blob.b {
            right: -14vmin;
            top: 10vmin;
            opacity: 0.18;
            animation-duration: 26s;
            animation-delay: -6s;
        }

        .register-anim-blob.c {
            left: 12vmin;
            bottom: -18vmin;
            opacity: 0.16;
            animation-duration: 24s;
            animation-delay: -10s;
        }

        .register-anim-sparkle {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(2px 2px at 12% 22%, rgba(255, 231, 161, 0.35) 0%, transparent 60%),
                radial-gradient(2px 2px at 78% 18%, rgba(255, 231, 161, 0.25) 0%, transparent 60%),
                radial-gradient(2px 2px at 86% 62%, rgba(255, 231, 161, 0.22) 0%, transparent 60%),
                radial-gradient(2px 2px at 22% 76%, rgba(255, 231, 161, 0.2) 0%, transparent 60%),
                radial-gradient(1px 1px at 52% 38%, rgba(255, 231, 161, 0.2) 0%, transparent 60%);
            opacity: 0.35;
            animation: registerSparkleFade 10s ease-in-out infinite;
        }

        .register-cube-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            opacity: 0.9;
        }

        .register-cube {
            position: absolute;
            left: var(--cx, 10%);
            top: var(--cy, 20%);
            width: 0;
            height: 0;
            perspective: 220px;
            perspective-origin: 50% 40%;
            animation-duration: var(--drift, 22s);
            animation-delay: var(--delay, 0s);
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
            animation-name: upCubeDriftA;
        }

        .register-cube:nth-child(4n + 2) {
            animation-name: upCubeDriftB;
        }

        .register-cube:nth-child(4n + 3) {
            animation-name: upCubeDriftC;
        }

        .register-cube:nth-child(4n) {
            animation-name: upCubeDriftD;
        }

        .register-cube-iso {
            display: block;
            width: var(--size, 18px);
            height: var(--size, 18px);
            margin-left: calc(var(--size, 18px) * -0.5);
            margin-top: calc(var(--size, 18px) * -0.5);
            transform-style: preserve-3d;
            transform-origin: 50% 50%;
            opacity: var(--op, 0.34);
            background: rgba(212, 175, 55, 0.26);
            border: 1px solid rgba(212, 175, 55, 0.34);
            border-radius: 3px;
            box-shadow:
                calc(var(--size, 18px) * 0.92) 0 0 rgba(212, 175, 55, 0.16),
                0 calc(var(--size, 18px) * 0.92) 0 rgba(212, 175, 55, 0.1);
            animation-duration: var(--spin, 16s);
            animation-delay: var(--delay, 0s);
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            animation-name: upCubeSpinA;
        }

        .register-cube:nth-child(3n + 2) .register-cube-iso {
            animation-name: upCubeSpinB;
            animation-timing-function: ease-in-out;
        }

        .register-cube:nth-child(3n) .register-cube-iso {
            animation-name: upCubeSpinC;
            animation-timing-function: ease-in-out;
        }

        .register-cube:nth-child(1) { --cx: 6%;  --cy: 14%; --size: 42px; --op: 0.22; --delay: -1s;  --spin: 22s; --drift: 28s; }
        .register-cube:nth-child(2) { --cx: 18%; --cy: 8%;  --size: 16px; --op: 0.28; --delay: -4s;  --spin: 12s; --drift: 18s; }
        .register-cube:nth-child(3) { --cx: 34%; --cy: 18%; --size: 24px; --op: 0.3;  --delay: -7s;  --spin: 16s; --drift: 23s; }
        .register-cube:nth-child(4) { --cx: 52%; --cy: 10%; --size: 38px; --op: 0.18; --delay: -2s;  --spin: 26s; --drift: 32s; }
        .register-cube:nth-child(5) { --cx: 70%; --cy: 16%; --size: 18px; --op: 0.26; --delay: -9s;  --spin: 14s; --drift: 20s; }
        .register-cube:nth-child(6) { --cx: 86%; --cy: 12%; --size: 30px; --op: 0.22; --delay: -5s;  --spin: 18s; --drift: 24s; }
        .register-cube:nth-child(7) { --cx: 94%; --cy: 26%; --size: 14px; --op: 0.22; --delay: -3s;  --spin: 11s; --drift: 16s; }
        .register-cube:nth-child(8) { --cx: 10%; --cy: 42%; --size: 36px; --op: 0.2;  --delay: -8s;  --spin: 24s; --drift: 30s; }
        .register-cube:nth-child(9) { --cx: 26%; --cy: 46%; --size: 20px; --op: 0.28; --delay: -6s;  --spin: 15s; --drift: 21s; }
        .register-cube:nth-child(10){ --cx: 44%; --cy: 38%; --size: 14px; --op: 0.2;  --delay: -1.6s;--spin: 10s; --drift: 15s; }
        .register-cube:nth-child(11){ --cx: 62%; --cy: 44%; --size: 28px; --op: 0.22; --delay: -10s; --spin: 20s; --drift: 27s; }
        .register-cube:nth-child(12){ --cx: 78%; --cy: 40%; --size: 16px; --op: 0.26; --delay: -2.6s;--spin: 12s; --drift: 18s; }
        .register-cube:nth-child(13){ --cx: 90%; --cy: 54%; --size: 22px; --op: 0.22; --delay: -7.6s;--spin: 16s; --drift: 22s; }
        .register-cube:nth-child(14){ --cx: 8%;  --cy: 64%; --size: 46px; --op: 0.16; --delay: -11s; --spin: 28s; --drift: 34s; }
        .register-cube:nth-child(15){ --cx: 24%; --cy: 70%; --size: 18px; --op: 0.26; --delay: -3.2s;--spin: 13s; --drift: 17s; }
        .register-cube:nth-child(16){ --cx: 46%; --cy: 66%; --size: 26px; --op: 0.22; --delay: -6.4s;--spin: 19s; --drift: 25s; }
        .register-cube:nth-child(17){ --cx: 68%; --cy: 74%; --size: 34px; --op: 0.18; --delay: -9.2s;--spin: 23s; --drift: 29s; }
        .register-cube:nth-child(18){ --cx: 88%; --cy: 82%; --size: 16px; --op: 0.22; --delay: -4.8s;--spin: 12s; --drift: 18s; }

        @keyframes registerBlobDrift {
            0% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            35% {
                transform: translate3d(26px, -22px, 0) scale(1.06);
            }
            65% {
                transform: translate3d(-18px, 26px, 0) scale(0.98);
            }
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes registerSparkleFade {
            0%,
            100% {
                opacity: 0.26;
            }
            50% {
                opacity: 0.44;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .register-anim-blob,
            .register-anim-sparkle {
                animation: none !important;
            }

            .register-cube,
            .register-cube-iso {
                animation: none !important;
            }
        }

        @media (max-width: 720px) {
            .register-cube:nth-child(n + 13) {
                display: none;
            }
        }

        .register-wizard-head h1 {
            margin: 0.25rem 0 0.5rem;
            font-size: 1.7rem;
        }

        .register-wizard-head {
            text-align: center;
        }

        .register-kicker {
            color: #caa24f;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-size: 0.7rem;
            margin: 0;
        }

        .register-wizard-head p {
            color: #d1d5db;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
        }

        .wizard-progress {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 0.85rem;
        }

        .wizard-step {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            opacity: 0.6;
        }

        .wizard-step span {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            border: 1px solid #525252;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .wizard-step p {
            margin: 0;
            font-size: 0.9rem;
            color: #d4d4d8;
        }

        .wizard-step-active,
        .wizard-step-done {
            opacity: 1;
        }

        .wizard-step-active span,
        .wizard-step-done span {
            border-color: #caa24f;
            background: rgba(202, 162, 79, 0.16);
            color: #f8e6bf;
        }

        .wizard-line {
            flex: 1;
            height: 1px;
            background: rgba(202, 162, 79, 0.35);
        }

        .wizard-panel h2 {
            margin: 0 0 0.45rem;
        }

        .panel-copy {
            color: #d4d4d8;
            margin-bottom: 1rem;
        }

        .role-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }

        .role-card {
            position: relative;
            overflow: hidden;
            width: 100%;
            text-align: left;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid #2f2f2f;
            border-radius: 12px;
            padding: 1rem;
            color: #f7f7f7;
            cursor: pointer;
            transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
            display: grid;
            gap: 0.45rem;
            animation: roleCardIn 420ms ease both;
        }

        .role-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(202, 162, 79, 0.2), transparent 48%);
            opacity: 0;
            transition: opacity 180ms ease;
        }

        .role-card:nth-child(2) {
            animation-delay: 90ms;
        }

        .role-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(202, 162, 79, 0.45);
            background: rgba(202, 162, 79, 0.08);
            color: #f8e6bf;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            animation: iconFloat 2.6s ease-in-out infinite;
        }

        .role-icon svg {
            width: 22px;
            height: 22px;
        }

        .role-card span {
            color: #c8c8c8;
            font-size: 0.9rem;
        }

        .role-card:hover {
            transform: translateY(-2px);
            border-color: #a8a29e;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.35);
        }

        .role-card:hover::before {
            opacity: 1;
        }

        .role-card-active {
            border-color: #caa24f;
            box-shadow: inset 0 0 0 1px rgba(202, 162, 79, 0.45);
            background: rgba(202, 162, 79, 0.08);
        }

        .role-card-active .role-icon {
            box-shadow: 0 0 0 3px rgba(202, 162, 79, 0.2);
        }

        .field-stack {
            display: grid;
            gap: 0.45rem;
            margin-bottom: 0.95rem;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            border: 1px solid #2f2f2f;
            border-radius: 10px;
            background: #101010;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .input-wrap:focus-within {
            border-color: #caa24f;
            box-shadow: 0 0 0 2px rgba(202, 162, 79, 0.2);
        }

        .input-icon {
            width: 42px;
            color: #a3a3a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .input-icon svg {
            width: 18px;
            height: 18px;
        }

        .field-stack input {
            width: 100%;
            padding: 0.78rem 0.82rem;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #fff;
        }

        .field-stack input:focus {
            outline: none;
        }

        .dropzone {
            border: 1px dashed rgba(202, 162, 79, 0.45);
            border-radius: 12px;
            background: linear-gradient(160deg, rgba(202, 162, 79, 0.09), rgba(16, 16, 16, 0.7));
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: transform 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
            display: grid;
            gap: 0.3rem;
            justify-items: center;
        }

        .dropzone:hover {
            transform: translateY(-1px);
            border-color: rgba(202, 162, 79, 0.8);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.22);
        }

        .dropzone.is-dragging {
            border-color: #f8e6bf;
            box-shadow: 0 0 0 3px rgba(202, 162, 79, 0.22);
            background: linear-gradient(160deg, rgba(202, 162, 79, 0.2), rgba(16, 16, 16, 0.75));
        }

        .dropzone-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .dropzone-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            border: 1px solid rgba(202, 162, 79, 0.45);
            color: #f8e6bf;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(202, 162, 79, 0.08);
        }

        .dropzone-icon svg {
            width: 22px;
            height: 22px;
        }

        .dropzone-title {
            margin: 0.2rem 0 0;
            font-weight: 600;
        }

        .dropzone-subtitle {
            margin: 0;
            color: #c8c8c8;
            font-size: 0.9rem;
        }

        .dropzone-file {
            margin: 0.35rem 0 0;
            color: #f8e6bf;
            font-size: 0.85rem;
        }

        .profile-preview {
            width: 86px;
            height: 86px;
            border-radius: 999px;
            object-fit: cover;
            margin-top: 0.55rem;
            border: 2px solid rgba(202, 162, 79, 0.7);
        }

        .crop-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.76);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 1rem;
        }

        .crop-modal-card {
            width: min(720px, 100%);
            background: linear-gradient(160deg, rgba(9, 9, 9, 0.96), rgba(28, 25, 19, 0.92));
            border: 1px solid rgba(202, 162, 79, 0.35);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
        }

        .crop-modal-card h3 {
            margin: 0;
        }

        .crop-modal-card p {
            margin: 0.35rem 0 0.8rem;
            color: #c8c8c8;
        }

        .crop-image-wrap {
            max-height: 380px;
            overflow: hidden;
            border-radius: 10px;
            background: #000;
            border: 1px solid rgba(202, 162, 79, 0.25);
        }

        #cropImage {
            display: block;
            width: 100%;
            max-height: 380px;
            object-fit: contain;
        }

        .crop-toolbar {
            margin-top: 0.75rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .crop-tool-btn {
            padding: 0.45rem 0.7rem;
            font-size: 0.82rem;
        }

        .crop-actions {
            margin-top: 0.8rem;
            display: flex;
            justify-content: flex-end;
            gap: 0.6rem;
        }

        .wizard-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 1.15rem;
        }

        .wizard-actions-split {
            justify-content: space-between;
            margin-top: 1.35rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(202, 162, 79, 0.2);
        }

        .error-copy {
            color: #f87171;
            margin: 0.2rem 0 0.2rem;
            font-size: 0.9rem;
        }

        .register-login-prompt {
            margin: 1.5rem auto 0;
            width: fit-content;
            padding: 0.65rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(202, 162, 79, 0.26);
            background: rgba(17, 17, 17, 0.6);
            color: #d4d4d4;
            font-size: 0.95rem;
            letter-spacing: 0.1px;
            text-align: center;
        }

        .register-login-prompt a {
            margin-left: 0.25rem;
            color: #f0d878;
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .register-login-prompt a:hover {
            color: #ffe6a2;
            border-bottom-color: rgba(255, 230, 162, 0.65);
        }

        .is-hidden {
            display: none;
        }

        @keyframes roleCardIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes iconFloat {
            0%,
            100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-3px);
            }
        }

        @media (max-width: 720px) {
            .register-wizard-shell {
                min-height: auto;
            }

            .role-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
    <script>
        (() => {
            const form = document.getElementById('registerWizard');
            if (!form) return;

            const panels = {
                1: document.getElementById('wizardStep1'),
                2: document.getElementById('wizardStep2'),
                3: document.getElementById('wizardStep3'),
            };

            const indicators = {
                1: document.getElementById('step-1-indicator'),
                2: document.getElementById('step-2-indicator'),
                3: document.getElementById('step-3-indicator'),
            };

            const roleInput = document.getElementById('selectedRole');
            const roleCards = form.querySelectorAll('.role-card');
            const toStep2 = document.getElementById('toStep2');
            const toStep3 = document.getElementById('toStep3');
            const backToStep1 = document.getElementById('backToStep1');
            const backToStep2 = document.getElementById('backToStep2');
            const profilePicture = document.getElementById('profile_picture');
            const profileDropzone = document.getElementById('profileDropzone');
            const profileFileName = document.getElementById('profileFileName');
            const profilePreview = document.getElementById('profilePreview');
            const cropModal = document.getElementById('cropModal');
            const cropImage = document.getElementById('cropImage');
            const cropApplyBtn = document.getElementById('cropApplyBtn');
            const cropCancelBtn = document.getElementById('cropCancelBtn');
            const cropRotateLeftBtn = document.getElementById('cropRotateLeftBtn');
            const cropRotateRightBtn = document.getElementById('cropRotateRightBtn');
            const cropZoomInBtn = document.getElementById('cropZoomInBtn');
            const cropZoomOutBtn = document.getElementById('cropZoomOutBtn');
            const cropResetBtn = document.getElementById('cropResetBtn');

            let originalFileName = 'profile.jpg';
            let cropper = null;
            let cropImageObjectUrl = null;

            const updateFileName = () => {
                const file = profilePicture?.files?.[0];
                profileFileName.textContent = file ? file.name : 'No file selected';
            };

            const destroyCropper = () => {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                if (cropImageObjectUrl) {
                    URL.revokeObjectURL(cropImageObjectUrl);
                    cropImageObjectUrl = null;
                }
            };

            const closeCropModal = () => {
                cropModal.classList.add('is-hidden');
                destroyCropper();
                cropImage.removeAttribute('src');
            };

            const openCropModal = (file) => {
                if (!file || !file.type.startsWith('image/') || !window.Cropper || !cropImage) return;
                originalFileName = file.name || 'profile.jpg';
                destroyCropper();
                cropImageObjectUrl = URL.createObjectURL(file);
                cropImage.src = cropImageObjectUrl;
                cropModal.classList.remove('is-hidden');
                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    background: false,
                    autoCropArea: 0.86,
                    responsive: true,
                    guides: true,
                    center: true,
                    highlight: true,
                    movable: true,
                    zoomable: true,
                    rotatable: true,
                    scalable: false,
                });
            };

            const setStep = (step) => {
                Object.keys(panels).forEach((key) => {
                    panels[key].classList.toggle('is-hidden', Number(key) !== step);
                });

                Object.keys(indicators).forEach((key) => {
                    const indicator = indicators[key];
                    const value = Number(key);
                    indicator.classList.toggle('wizard-step-active', value === step);
                    indicator.classList.toggle('wizard-step-done', value < step);
                });
            };

            roleCards.forEach((card) => {
                card.addEventListener('click', () => {
                    const role = card.dataset.role;
                    roleInput.value = role;
                    roleCards.forEach((entry) => entry.classList.remove('role-card-active'));
                    card.classList.add('role-card-active');
                });
            });

            toStep2?.addEventListener('click', () => {
                if (!roleInput.value) return;
                setStep(2);
            });

            toStep3?.addEventListener('click', () => {
                const name = document.getElementById('name');

                if (!name?.value.trim() || !profilePicture?.files?.length) return;
                setStep(3);
            });

            backToStep1?.addEventListener('click', () => setStep(1));
            backToStep2?.addEventListener('click', () => setStep(2));

            profilePicture?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) {
                    updateFileName();
                    return;
                }
                openCropModal(file);
            });

            ['dragenter', 'dragover'].forEach((eventName) => {
                profileDropzone?.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    profileDropzone.classList.add('is-dragging');
                });
            });

            ['dragleave', 'drop'].forEach((eventName) => {
                profileDropzone?.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    profileDropzone.classList.remove('is-dragging');
                });
            });

            profileDropzone?.addEventListener('drop', (event) => {
                const droppedFiles = event.dataTransfer?.files;
                if (!droppedFiles?.length || !profilePicture) return;
                openCropModal(droppedFiles[0]);
            });

            cropCancelBtn?.addEventListener('click', () => {
                if (profilePicture) profilePicture.value = '';
                profilePreview.classList.add('is-hidden');
                profilePreview.removeAttribute('src');
                updateFileName();
                closeCropModal();
            });

            cropApplyBtn?.addEventListener('click', () => {
                if (!cropper || !profilePicture) return;

                const outputCanvas = cropper.getCroppedCanvas({
                    width: 400,
                    height: 400,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                    fillColor: '#000',
                });
                if (!outputCanvas) return;

                outputCanvas.toBlob((blob) => {
                    if (!blob) return;
                    const extension = originalFileName.includes('.') ? originalFileName.split('.').pop() : 'jpg';
                    const croppedFile = new File([blob], `cropped-${Date.now()}.${extension}`, { type: blob.type || 'image/jpeg' });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(croppedFile);
                    profilePicture.files = dataTransfer.files;
                    updateFileName();
                    profilePreview.src = URL.createObjectURL(blob);
                    profilePreview.classList.remove('is-hidden');
                    closeCropModal();
                }, 'image/jpeg', 0.92);
            });

            cropRotateLeftBtn?.addEventListener('click', () => {
                if (!cropper) return;
                cropper.rotate(-90);
            });

            cropRotateRightBtn?.addEventListener('click', () => {
                if (!cropper) return;
                cropper.rotate(90);
            });

            cropZoomInBtn?.addEventListener('click', () => {
                if (!cropper) return;
                cropper.zoom(0.1);
            });

            cropZoomOutBtn?.addEventListener('click', () => {
                if (!cropper) return;
                cropper.zoom(-0.1);
            });

            cropResetBtn?.addEventListener('click', () => {
                if (!cropper) return;
                cropper.reset();
            });

            const initialStep = Number(form.dataset.currentStep || '1');
            setStep([1, 2, 3].includes(initialStep) ? initialStep : 1);
            updateFileName();
        })();
    </script>
@endsection
