<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;

class PostController extends Controller
{
    // ─── Feed ─────────────────────────────────────────────────────────────────
    public function index()
    {
        $posts = Post::with(['author', 'comments.author', 'likes'])
            ->latest()
            ->get();

        return view('posts.feed', compact('posts'));
    }

    // ─── Store new post ───────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string'],
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'title'   => $data['title'],
            'body'    => $data['body'],
        ]);

        return back()->with('success', 'Post published!');
    }

    // ─── Show edit form ───────────────────────────────────────────────────────
    public function edit(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You can only edit your own posts.');
        }

        return view('posts.edit', compact('post'));
    }

    // ─── Update post ──────────────────────────────────────────────────────────
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You can only edit your own posts.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string'],
        ]);

        $post->update($data);

        return redirect()->route('posts.feed')->with('success', 'Post updated!');
    }

    // ─── Delete post ──────────────────────────────────────────────────────────
    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You can only delete your own posts.');
        }

        $post->delete();

        return back()->with('success', 'Post deleted.');
    }

    // ─── Like ─────────────────────────────────────────────────────────────────
    public function like(Post $post)
    {
        $existing = Like::where('post_id', $post->id)->where('user_id', auth()->id())->first();

        if ($existing) {
            $existing->is_like ? $existing->delete() : $existing->update(['is_like' => true]);
        } else {
            Like::create(['post_id' => $post->id, 'user_id' => auth()->id(), 'is_like' => true]);
        }

        return back();
    }

    // ─── Dislike ──────────────────────────────────────────────────────────────
    public function dislike(Post $post)
    {
        $existing = Like::where('post_id', $post->id)->where('user_id', auth()->id())->first();

        if ($existing) {
            !$existing->is_like ? $existing->delete() : $existing->update(['is_like' => false]);
        } else {
            Like::create(['post_id' => $post->id, 'user_id' => auth()->id(), 'is_like' => false]);
        }

        return back();
    }
}