<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;

    protected $fillable = [
        "name",
        "slug"
    ];

    public const SEARCHABLE = [
        "first_name",
        "middle_name",
        "last_name",
        "email",
        "role_id",
        "status",
    ];
}
