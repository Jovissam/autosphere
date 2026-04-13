<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'comment' => ['required', 'string'],
        ]);

        $request->user()->comments()->create($validated);

        return redirect()
            ->route('cars.show', $validated['car_id'])
            ->with('success', 'Your comment has been posted.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $user = auth()->user();

        abort_unless($user && ($comment->user_id === $user->id || $user->is_admin), 403);

        $carId = $comment->car_id;
        $comment->delete();

        if ($user?->is_admin) {
            return redirect()
                ->route('admin.comments.index')
                ->with('success', 'Comment deleted successfully.');
        }

        return redirect()
            ->route('cars.show', $carId)
            ->with('success', 'Your comment has been removed.');
    }
}
