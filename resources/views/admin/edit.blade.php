@extends('layout')

@section('title', 'Edit Car | AutoSphere')

@section('content')
    <section class="hero">
        <span class="eyebrow">Inventory editing</span>
        <h1 style="margin-bottom: 10px;">Update listing details.</h1>
        <p class="muted">Refresh the vehicle information, pricing, and imagery without breaking the marketplace card layout.</p>
    </section>

    <section class="panel">
        <div class="inventory-toolbar" style="margin-bottom: 18px;">
            <a href="{{ route('admin.cars.index') }}" class="button secondary">Back to inventory</a>
        </div>

        <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.partials.form', ['car' => $car])
        </form>
    </section>
@endsection
