@extends('layout')

@section('title', 'Admin Cars | AutoSphere')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Protected admin inventory</span>
                <h1>Manage listings like a modern marketplace.</h1>
                <p>Review inventory with a cleaner operator view, jump into edits faster, and keep the public catalog sharp.</p>
            </div>

            <div class="hero-filter">
                <div class="section-head" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Inventory controls</h2>
                        <p class="muted">Switch between listings, registered users, and comment activity.</p>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.cars.create') }}" class="button primary">Add New Car</a>
                    <a href="{{ route('admin.users.index') }}" class="button secondary">View Users</a>
                    <a href="{{ route('admin.comments.index') }}" class="button secondary">View Comments</a>
                    <a href="{{ route('admin.visitor-logs.index') }}" class="button secondary">View Visitor Logs</a>
                    <a href="{{ route('home') }}" class="button secondary">View Public Site</a>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Filter inventory</h2>
                <p class="muted">Search your inventory by brand, location, and price range.</p>
            </div>
            <span class="results-badge">{{ $cars->total() }} records</span>
        </div>

        <form action="{{ route('admin.cars.index') }}" method="GET" class="filters">
            <div class="field-span-3">
                <label for="maker">Brand</label>
                <select id="maker" name="maker">
                    <option value="">All brands</option>
                    @foreach ($makers as $maker)
                        <option value="{{ $maker }}" @selected(($filters['maker'] ?? '') === $maker)>{{ $maker }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field-span-3">
                <label for="min_price">Min price</label>
                <input type="number" id="min_price" name="min_price" value="{{ $filters['min_price'] ?? '' }}">
            </div>
            <div class="field-span-3">
                <label for="max_price">Max price</label>
                <input type="number" id="max_price" name="max_price" value="{{ $filters['max_price'] ?? '' }}">
            </div>
            <div class="field-span-3">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="{{ $filters['location'] ?? '' }}">
            </div>
            <div class="field-span-12 filter-actions">
                <button type="submit" class="button primary">Filter</button>
                <a href="{{ route('admin.cars.index') }}" class="button secondary">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        @if ($cars->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Car</th>
                            <th>Price</th>
                            <th>Location</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cars as $car)
                            <tr>
                                <td>
                                    <div class="inventory-card">
                                        <div class="inventory-thumb">
                                            <img src="{{ asset('storage/'.$car->primary_image_path) }}" alt="{{ $car->title }}">
                                        </div>
                                        <div>
                                            <strong>{{ $car->title }}</strong><br>
                                            <span class="muted">{{ $car->maker_name }} {{ $car->model_name }} | {{ $car->year }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $car->formatted_price }}</td>
                                <td>{{ $car->location }}</td>
                                <td>{{ $car->created_at?->format('d M Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('cars.show', $car->id) }}" class="button ghost">View</a>
                                        <a href="{{ route('admin.cars.edit', $car->id) }}" class="button secondary">Edit</a>
                                        <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Delete this car?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $cars->links() }}
            </div>
        @else
            <div class="empty-state">
                <h2>No cars found</h2>
                <p class="muted">There are no matching vehicles in inventory yet.</p>
            </div>
        @endif
    </section>
@endsection
