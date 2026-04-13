@extends('layout')

@section('title', 'Register | AutoSphere')

@section('content')
    <section class="login-grid">
        <div class="hero">
            <span class="eyebrow">Create account</span>
            <h1>Join AutoSphere and keep your car search organized.</h1>
            <p>Create a free account to save listings, add comments, and revisit vehicles you care about without starting over.</p>

            <div class="auth-benefits">
                <div class="auth-benefit">
                    <strong>Shortlist faster</strong>
                    <div class="muted">Keep favorite cars highlighted across the marketplace.</div>
                </div>
                <div class="auth-benefit">
                    <strong>Comment with your name</strong>
                    <div class="muted">Your posts appear alongside each listing with a friendly timestamp.</div>
                </div>
                <div class="auth-benefit">
                    <strong>Simple onboarding</strong>
                    <div class="muted">Registration takes just a few fields and signs you in immediately.</div>
                </div>
            </div>
        </div>

        <div class="login-shell">
            <div class="section-head" style="margin-bottom: 18px;">
                <div>
                    <h2 class="card-title">Create your account</h2>
                    <p class="muted">Use your name, email, and a secure password.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('register') }}" class="form-grid">
                @csrf
                <div class="field-span-12">
                    <label for="name">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>
                <div class="field-span-12">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                </div>
                <div class="field-span-12">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                </div>
                <div class="field-span-12">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
                <div class="field-span-12 form-actions">
                    <button type="submit">Register</button>
                    <a href="{{ route('login') }}" class="button secondary">Already registered?</a>
                </div>
            </form>
        </div>
    </section>
@endsection
