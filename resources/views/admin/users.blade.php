@extends('layout')

@section('title', 'Registered Users | AutoSphere')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Admin user directory</span>
                <h1>Review registered marketplace members.</h1>
                <p>Track who has joined the platform, how active they are in comments, and how many listings they have saved.</p>
            </div>

            <div class="hero-filter">
                <div class="section-head" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Moderation shortcuts</h2>
                        <p class="muted">Jump between inventory, users, and comment activity.</p>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.cars.index') }}" class="button secondary">Cars</a>
                    <a href="{{ route('admin.comments.index') }}" class="button secondary">Comments</a>
                    <a href="{{ route('home') }}" class="button ghost">Public Site</a>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Registered users</h2>
                <p class="muted">Recent signups, favorite activity, and comment participation.</p>
            </div>
            <span class="results-badge">{{ $users->total() }} users</span>
        </div>

        @if ($users->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Comments</th>
                            <th>Saved Cars</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="admin-person-cell">
                                        <div class="admin-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                        <div>
                                            <strong>{{ $user->name }}</strong><br>
                                            <span class="muted">{{ $user->username ?: 'No username set' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="admin-tag {{ $user->is_admin ? 'is-admin' : '' }}">
                                        {{ $user->is_admin ? 'Admin' : 'User' }}
                                    </span>
                                </td>
                                <td>{{ number_format($user->comments_count) }}</td>
                                <td>{{ number_format($user->favorite_cars_count) }}</td>
                                <td>{{ $user->created_at?->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $users->links() }}
            </div>
        @else
            <div class="empty-state">
                <h2>No registered users yet</h2>
                <p class="muted">New members will appear here after they create an account.</p>
            </div>
        @endif
    </section>
@endsection
