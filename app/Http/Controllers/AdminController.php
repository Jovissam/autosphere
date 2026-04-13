<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use App\Models\VisitorLog;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function users(): View
    {
        $users = User::query()
            ->withCount(['comments', 'favoriteCars'])
            ->latest()
            ->paginate(12);

        return view('admin.users', compact('users'));
    }

    public function comments(): View
    {
        $comments = Comment::query()
            ->with(['user', 'car'])
            ->latest()
            ->paginate(12);

        return view('admin.comments', compact('comments'));
    }

    public function visitorLogs(): View
    {
        $visitorLogs = VisitorLog::query()
            ->with('user')
            ->latest('visited_at')
            ->paginate(20);

        return view('admin.visitor-logs', compact('visitorLogs'));
    }
}
