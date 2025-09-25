<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artical extends Model
{
    /** @use HasFactory<\Database\Factories\ArticalFactory> */
    use HasFactory;

    protected $fillable = [
        "title",
        "slug",
        "body",
        "cover_image_path",
        "user_id",
    ];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, "article_tag", "article_id", "tag_id");
    }

    public function comments():HasMany
    {
        return $this->hasMany(Comment::class, "article_id");
    }

    public function rootComments():HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, "article_id");
    }

}
