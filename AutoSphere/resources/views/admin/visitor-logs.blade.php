@extends('layout')

@section('title', 'Visitor Logs | AutoSphere')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Admin traffic logs</span>
                <h1>Track page visits across the application.</h1>
                <p>Review who visited, which page they opened, and when the visit happened so you can monitor traffic and engagement patterns.</p>
            </div>

            <div class="hero-filter">
                <div class="section-head" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Monitoring shortcuts</h2>
                        <p class="muted">Jump between inventory, users, comments, and visit activity.</p>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.cars.index') }}" class="button secondary">Cars</a>
                    <a href="{{ route('admin.users.index') }}" class="button secondary">Users</a>
                    <a href="{{ route('admin.comments.index') }}" class="button secondary">Comments</a>
                    <a href="{{ route('home') }}" class="button ghost">Public Site</a>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Recent visitors</h2>
                <p class="muted">Each log shows the page path, method, visitor session details, and user context when available.</p>
            </div>
            <span class="results-badge">{{ $visitorLogs->total() }} visits</span>
        </div>

        @if ($visitorLogs->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Page</th>
                            <th>Method</th>
                            <th>IP Address</th>
                            <th>Visited</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visitorLogs as $log)
                            <tr>
                                <td>
                                    <div class="log-visitor-cell">
                                        <strong>{{ $log->user?->name ?? 'Guest Visitor' }}</strong><br>
                                        <span class="muted">{{ $log->user?->email ?? ($log->session_id ? 'Session: '.\Illuminate\Support\Str::limit($log->session_id, 18, '...') : 'No session id') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ $log->full_url }}" target="_blank" rel="noopener noreferrer" class="text-link">{{ $log->path }}</a>
                                    @if ($log->referer)
                                        <div class="muted">Referrer: {{ \Illuminate\Support\Str::limit($log->referer, 60) }}</div>
                                    @endif
                                </td>
                                <td><span class="admin-tag">{{ $log->method }}</span></td>
                                <td>{{ $log->ip_address ?? 'Unknown' }}</td>
                                <td>
                                    <strong>{{ $log->visited_at?->format('d M Y, h:i A') }}</strong><br>
                                    <span class="muted">{{ $log->visited_at?->diffForHumans() }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $visitorLogs->links() }}
            </div>
        @else
            <div class="empty-state">
                <h2>No visitor logs yet</h2>
                <p class="muted">Visits will begin appearing here as soon as people browse the application.</p>
            </div>
        @endif
    </section>
@endsection
