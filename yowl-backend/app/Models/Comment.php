<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperComment
 */
class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'page_id',
        'category_id',
        'parent_id',
        'content',
        'element_selector',
        'commented_text_snippet',
        'is_edited',
        'is_hidden',
        'upvotes',
        'downvotes',
        'score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function votes()
    {
        return $this->hasMany(CommentVote::class);
    }

    public function images()
    {
        return $this->hasMany(CommentImage::class);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->with([
                'user:id,pseudo,avatar_url',
                'category:id,name',
                'images',
                'page',
                'replies'
            ]);
    }

    public function reports()
    {
        return $this->hasMany(CommentReport::class);
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function userVote()
    {
        return $this->hasOne(CommentVote::class)->where('user_id', auth()->id());
    }
}
