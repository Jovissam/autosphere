@extends('layout')

@section('title', 'Add Car | AutoSphere')

@section('content')
    <section class="hero">
        <span class="eyebrow">Inventory publishing</span>
        <h1 style="margin-bottom: 10px;">Add a new listing.</h1>
        <p class="muted">Use the same structured form fields and polished layout as the public marketplace.</p>
    </section>

    <section class="panel">
        <div class="inventory-toolbar" style="margin-bottom: 18px;">
            <a href="{{ route('admin.cars.index') }}" class="button secondary">Back to inventory</a>
        </div>

        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.partials.form', ['car' => null])
        </form>
    </section>
@endsection
