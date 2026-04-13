@extends('layout')

@section('title', 'Login | AutoSphere')

@section('content')
    <section class="login-grid">
        <div class="hero">
            <span class="eyebrow">Member access</span>
            <h1>Sign in to save cars and join the conversation.</h1>
            <p>Registered users can favorite listings, leave comments, and return to their shortlist anytime. Admins use the same login and get inventory access automatically.</p>

            <div class="auth-benefits">
                <div class="auth-benefit">
                    <strong>Save cars</strong>
                    <div class="muted">Build a shortlist while you compare price, mileage, and location.</div>
                </div>
                <div class="auth-benefit">
                    <strong>Ask questions</strong>
                    <div class="muted">Post comments directly on any listing and track recent activity.</div>
                </div>
                <div class="auth-benefit">
                    <strong>Admin ready</strong>
                    <div class="muted">Admin users automatically unlock car management after login.</div>
                </div>
            </div>
        </div>

        <div class="login-shell">
            <div class="section-head" style="margin-bottom: 18px;">
                <div>
                    <h2 class="card-title">Welcome back</h2>
                    <p class="muted">Enter your email and password to continue.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="form-grid">
                @csrf
                <div class="field-span-12">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="field-span-12">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <div class="field-span-12 auth-inline-row">
                    <label class="checkbox-row">
                        <input id="remember" type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-link">Forgot password?</a>
                    @endif
                </div>
                <div class="field-span-12 form-actions">
                    <button type="submit">Login</button>
                    <a href="{{ route('register') }}" class="button secondary">Create account</a>
                </div>
            </form>
        </div>
    </section>
@endsection
