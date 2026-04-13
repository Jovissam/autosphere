@extends('layout')

@section('title', 'Services | AutoSphere')
@section('meta_title', 'Services | AutoSphere Delivery, Financing, and Vehicle Support')
@section('meta_description', 'Explore AutoSphere services including vehicle sourcing, nationwide shipping, installment payment support, and buyer guidance.')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">Services</span>
        <h1 class="section-title">Support beyond the listing page.</h1>
        <p class="muted page-hero-copy">AutoSphere is built to help visitors shop confidently, understand delivery costs, and move toward purchase with less back-and-forth.</p>
    </section>

    <section class="service-grid">
        <article class="panel service-card">
            <h2 class="card-title">Vehicle sourcing</h2>
            <p class="muted">Browse ready-to-buy inventory or reach out about the type of vehicle you want us to help you find.</p>
        </article>
        <article class="panel service-card">
            <h2 class="card-title">Nationwide shipping</h2>
            <p class="muted">Eligible delivery routes can start from $300 to $500 depending on destination, vehicle type, and availability.</p>
        </article>
        <article class="panel service-card">
            <h2 class="card-title">Installment guidance</h2>
            <p class="muted">We support conversations around milestone-based payments for qualified buyers who need more flexibility.</p>
        </article>
        <article class="panel service-card">
            <h2 class="card-title">Buyer support</h2>
            <p class="muted">Visitors can ask questions on listings, save vehicles, or contact the sales team directly before making an offer.</p>
        </article>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Frequently asked questions</h2>
                <p class="muted">Common questions visitors usually ask before they commit to a car.</p>
            </div>
        </div>

        <div class="faq-list">
            <details class="faq-item" open>
                <summary>How much does shipping cost?</summary>
                <p>Eligible nationwide delivery routes can start from $300 to $500. Final pricing depends on distance, vehicle type, and timing.</p>
            </details>
            <details class="faq-item">
                <summary>Do you offer installment payments?</summary>
                <p>Yes. Qualified buyers can discuss structured installment options and milestone-based payment plans with the sales team.</p>
            </details>
            <details class="faq-item">
                <summary>Can I save a car and come back later?</summary>
                <p>Yes. Registered users can save favorite listings, compare options, and return when they are ready to continue.</p>
            </details>
            <details class="faq-item">
                <summary>How do I ask about a specific listing?</summary>
                <p>You can comment on the listing, call the dealer, or use the WhatsApp action button for faster direct communication.</p>
            </details>
            <details class="faq-item">
                <summary>What if a car is already sold?</summary>
                <p>Sold listings are marked clearly. You can still contact AutoSphere to ask for similar available vehicles.</p>
            </details>
        </div>
    </section>
@endsection
