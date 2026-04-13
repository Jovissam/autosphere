@extends('layout')

@section('title', 'About AutoSphere')
@section('meta_title', 'About AutoSphere | U.S. Car Marketplace')
@section('meta_description', 'Learn about AutoSphere, our nationwide vehicle delivery model, and how we help buyers secure premium cars with flexible payment options.')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">About AutoSphere</span>
        <h1 class="section-title">A modern car marketplace built around access, trust, and easier ownership.</h1>
        <p class="muted page-hero-copy">AutoSphere helps buyers across the United States shop premium vehicles, secure affordable shipping, and spread payments through practical installment plans.</p>
    </section>

    <section class="content-grid">
        <article class="panel">
            <h2 class="card-title">What we do</h2>
            <p class="page-copy">We curate quality vehicles, present them in a clean digital marketplace, and make it easier for buyers to move from discovery to delivery without unnecessary friction.</p>
            <div class="icon-list">
                <div class="icon-list-item">
                    <strong>Premium inventory</strong>
                    <span>Modern sedans, SUVs, and trucks from trusted brands.</span>
                </div>
                <div class="icon-list-item">
                    <strong>Low shipping</strong>
                    <span>Eligible U.S. delivery routes starting from $300 to $500.</span>
                </div>
                <div class="icon-list-item">
                    <strong>Flexible buying</strong>
                    <span>Installment-friendly payment conversations for qualified buyers.</span>
                </div>
            </div>
        </article>

        <article class="panel">
            <h2 class="card-title">Why buyers choose us</h2>
            <div class="info-card-stack">
                <div class="info-card">
                    <strong>Clear listing details</strong>
                    <p class="muted">Photos, mileage, features, condition signals, and direct communication are always front and center.</p>
                </div>
                <div class="info-card">
                    <strong>Fast communication</strong>
                    <p class="muted">Buyers can call, message on WhatsApp, save vehicles, and ask public questions directly on each listing.</p>
                </div>
                <div class="info-card">
                    <strong>Delivery-ready process</strong>
                    <p class="muted">We position shipping and next-step guidance early so visitors understand how to move from interest to purchase.</p>
                </div>
            </div>
        </article>
    </section>
@endsection
