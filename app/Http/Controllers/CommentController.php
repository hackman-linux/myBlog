<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    // ─── Store a new comment ──────────────────────────────────────────────────
    public function store(Request $request, $postId)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Comment::create([
            'post_id' => $postId,
            'user_id' => auth()->id(),
            'body'    => $data['body'],
        ]);

        return back()->with('success', 'Comment added!');
    }

    // ─── Delete a comment (only the comment author) ───────────────────────────
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403, 'You can only delete your own comments.');
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}