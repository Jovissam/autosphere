@extends('layout')

@section('title', 'Comment Moderation | AutoSphere')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Admin comment review</span>
                <h1>Inspect discussion across your listings.</h1>
                <p>See each comment together with the author and the car it belongs to, so moderation and follow-up stay easy.</p>
            </div>

            <div class="hero-filter">
                <div class="section-head" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Moderation shortcuts</h2>
                        <p class="muted">Quick links for inventory and user activity.</p>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.cars.index') }}" class="button secondary">Cars</a>
                    <a href="{{ route('admin.users.index') }}" class="button secondary">Users</a>
                    <a href="{{ route('home') }}" class="button ghost">Public Site</a>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Comment activity</h2>
                <p class="muted">Every comment with its linked car and author details.</p>
            </div>
            <span class="results-badge">{{ $comments->total() }} comments</span>
        </div>

        @if ($comments->count())
            <div class="admin-comment-list">
                @foreach ($comments as $comment)
                    <article class="admin-comment-item">
                        <div class="admin-comment-topline">
                            <div>
                                <strong>{{ $comment->user?->name ?? 'Unknown user' }}</strong>
                                <p class="muted">{{ $comment->user?->email ?? 'No email' }} | {{ $comment->created_at?->diffForHumans() }}</p>
                            </div>
                            <div class="admin-comment-actions">
                                <span class="admin-tag">Comment</span>
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button ghost">Delete</button>
                                </form>
                            </div>
                        </div>

                        <p class="admin-comment-body">{{ $comment->comment }}</p>

                        <div class="admin-comment-meta">
                            <div>
                                <span class="muted">Attached car</span><br>
                                <strong>{{ $comment->car?->title ?? 'Deleted car' }}</strong>
                                @if ($comment->car)
                                    <p class="muted">{{ $comment->car->maker_name }} {{ $comment->car->model_name }} | {{ $comment->car->formatted_price }}</p>
                                @endif
                            </div>

                            @if ($comment->car)
                                <a href="{{ route('cars.show', $comment->car->id) }}" class="button ghost">View Car</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination">
                {{ $comments->links() }}
            </div>
        @else
            <div class="empty-state">
                <h2>No comments yet</h2>
                <p class="muted">User comments will appear here as soon as members start engaging with listings.</p>
            </div>
        @endif
    </section>
@endsection
