<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;

    protected $fillable = [
        "title",
        "slug",
        "body",
        "cover_image_path",
        "user_id",
    ];

    public const SEARCHABLE = [
        "title",
        "body",
        'user_id',
        "tags.name",
        "tags.slug",
        "author.name",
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

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
