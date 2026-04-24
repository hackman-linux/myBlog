<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['post_id', 'user_id', 'body'];

    // The user who wrote this comment
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // The post this comment belongs to
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}