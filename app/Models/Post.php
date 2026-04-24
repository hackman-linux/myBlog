<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['user_id', 'title', 'body'];

    // The user who created this post
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // All comments on this post
    public function comments()
    {
        return $this->hasMany(Comment::class)->with('author')->latest();
    }

    // All likes/dislikes on this post
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Only likes (is_like = true)
    public function likesOnly()
    {
        return $this->hasMany(Like::class)->where('is_like', true);
    }

    // Only dislikes (is_like = false)
    public function dislikesOnly()
    {
        return $this->hasMany(Like::class)->where('is_like', false);
    }

    // Check if a specific user liked this post
    public function likedBy(int $userId): bool
    {
        return $this->likes()->where('user_id', $userId)->where('is_like', true)->exists();
    }

    // Check if a specific user disliked this post
    public function dislikedBy(int $userId): bool
    {
        return $this->likes()->where('user_id', $userId)->where('is_like', false)->exists();
    }
}