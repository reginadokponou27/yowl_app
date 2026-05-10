<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'url_hash',
        'domain',
        'page_title',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
