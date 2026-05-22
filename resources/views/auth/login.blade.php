@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width: 520px;">
            <h1 style="margin-bottom: 1rem;">Login</h1>
            <p style="margin-bottom: 1.5rem;">Access your MyInfluence client account.</p>

            <form method="POST" action="{{ route('login') }}" style="display: grid; gap: 1rem;">
                @csrf

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid #2a2a2a; background:#111; color:#fff;">
                    @error('email')
                        <p style="color:#f87171; margin-top:0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required
                        style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid #2a2a2a; background:#111; color:#fff;">
                    @error('password')
                        <p style="color:#f87171; margin-top:0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <label style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                <button class="btn btn-gold" type="submit">Login</button>
            </form>

            <p style="margin-top: 1rem;">
                New here? <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </section>
@endsection
