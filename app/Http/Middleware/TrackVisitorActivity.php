<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitorActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('get') && ! $request->isMethod('head')) {
            return $response;
        }

        if ($request->routeIs('up')) {
            return $response;
        }

        VisitorLog::query()->create([
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'method' => $request->method(),
            'path' => '/'.ltrim($request->path(), '/'),
            'full_url' => $request->fullUrl(),
            'referer' => $request->headers->get('referer'),
            'user_agent' => $request->userAgent(),
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'visited_at' => now(),
        ]);

        return $response;
    }
}
