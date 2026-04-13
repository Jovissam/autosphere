@extends('layout')

@section('title', 'Contact AutoSphere')
@section('meta_title', 'Contact AutoSphere | Sales and Buyer Support')
@section('meta_description', 'Contact AutoSphere for car inquiries, delivery questions, installment support, and listing assistance.')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">Contact</span>
        <h1 class="section-title">Talk to the team behind your next car.</h1>
        <p class="muted page-hero-copy">Reach out for listing questions, delivery estimates, financing discussions, or help choosing the right vehicle.</p>
    </section>

    <section class="contact-grid">
        <article class="panel">
            <h2 class="card-title">Reach us directly</h2>
            <div class="icon-list">
                <div class="icon-list-item">
                    <strong>Phone</strong>
                    <a href="tel:{{ config('contact.phone_link') }}">{{ config('contact.phone_display') }}</a>
                </div>
                <div class="icon-list-item">
                    <strong>Email</strong>
                    <a href="mailto:{{ config('contact.sales_email') }}">{{ config('contact.sales_email') }}</a>
                </div>
                <div class="icon-list-item">
                    <strong>WhatsApp</strong>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', (string) config('contact.whatsapp_number')) }}" target="_blank" rel="noopener noreferrer">Start a WhatsApp chat</a>
                </div>
            </div>
        </article>

        <article class="panel">
            <h2 class="card-title">Follow AutoSphere</h2>
            <div class="social-card-grid">
                @if (config('social.facebook'))
                    <x-social-link platform="facebook" :url="config('social.facebook')" label="Facebook" variant="card" />
                @endif
                @if (config('social.instagram'))
                    <x-social-link platform="instagram" :url="config('social.instagram')" label="Instagram" variant="card" />
                @endif
                @if (config('social.twitter'))
                    <x-social-link platform="twitter" :url="config('social.twitter')" label="Twitter" variant="card" />
                @endif
                @if (config('social.tiktok'))
                    <x-social-link platform="tiktok" :url="config('social.tiktok')" label="TikTok" variant="card" />
                @endif
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Send us a message</h2>
                <p class="muted">Share what you need and we’ll reply with the right next step, listing guidance, or delivery details.</p>
            </div>
        </div>

        <form action="{{ route('contact.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="field-span-6">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
            </div>
            <div class="field-span-6">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
            </div>
            <div class="field-span-4">
                <label for="phone">Phone number</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 123-4567">
            </div>
            <div class="field-span-8">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Delivery, payment, or listing inquiry" required>
            </div>
            <div class="field-span-12">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="7" placeholder="Tell us which vehicle you’re interested in, your location, timeline, and any questions you want answered." required>{{ old('message') }}</textarea>
            </div>
            <div class="field-span-12 form-actions">
                <button type="submit">Send message</button>
            </div>
        </form>
    </section>
@endsection
