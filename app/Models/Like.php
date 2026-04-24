<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = ['post_id', 'user_id', 'is_like'];

    // The user who reacted
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // The post that was reacted to
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}