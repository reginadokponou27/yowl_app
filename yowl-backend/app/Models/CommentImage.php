<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentImage extends Model
{
    protected $fillable = [
        'path',
        'comment_id',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
