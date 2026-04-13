@props([
    'platform',
    'url',
    'label' => null,
    'variant' => 'footer',
])

@php
    $label = $label ?? ucfirst($platform);
    $classes = $variant === 'card'
        ? 'social-link-card social-link-card-'.$platform
        : 'social-inline-link social-inline-link-'.$platform;
@endphp

<a href="{{ $url }}" class="{{ $classes }}" target="_blank" rel="noopener noreferrer">
    <span class="social-icon-badge" aria-hidden="true">
        @switch($platform)
            @case('facebook')
                <svg viewBox="0 0 24 24" role="presentation"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.7-1.6h1.8V4.1c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.7v2h-3v3.2h3V22h3.7Z"/></svg>
                @break
            @case('instagram')
                <svg viewBox="0 0 24 24" role="presentation"><path d="M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9a4.5 4.5 0 0 1-4.5 4.5h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3Zm0 1.8A2.7 2.7 0 0 0 4.8 7.5v9a2.7 2.7 0 0 0 2.7 2.7h9a2.7 2.7 0 0 0 2.7-2.7v-9a2.7 2.7 0 0 0-2.7-2.7h-9Zm9.45 1.35a1.05 1.05 0 1 1 0 2.1 1.05 1.05 0 0 1 0-2.1ZM12 7.4A4.6 4.6 0 1 1 7.4 12 4.6 4.6 0 0 1 12 7.4Zm0 1.8A2.8 2.8 0 1 0 14.8 12 2.8 2.8 0 0 0 12 9.2Z"/></svg>
                @break
            @case('twitter')
                <svg viewBox="0 0 24 24" role="presentation"><path d="M18.9 3H22l-6.8 7.8 8 10.2H17l-4.8-6.1L6.8 21H3.7l7.3-8.4L3.3 3h6.3l4.3 5.6L18.9 3Zm-1.1 16.1h1.7L8.8 4.8H7.1l10.7 14.3Z"/></svg>
                @break
            @case('tiktok')
                <svg viewBox="0 0 24 24" role="presentation"><path d="M14.8 3c.5 2 1.7 3.5 3.7 4.1v2.8a7.1 7.1 0 0 1-3.3-1V15a6 6 0 1 1-6-6c.3 0 .7 0 1 .1v3a3.3 3.3 0 1 0 2.3 3.1V3h2.3Z"/></svg>
                @break
        @endswitch
    </span>
    <span>{{ $label }}</span>
</a>
