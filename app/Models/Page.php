<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['title', 'slug', 'content', 'excerpt', 'is_visible'];

    public $translatable = ['title', 'excerpt'];

    protected $casts = [
        'content'    => 'array',
        'is_visible' => 'boolean',
    ];
}
