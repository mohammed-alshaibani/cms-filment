<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Page extends Model implements HasMedia
{
    use HasTranslations, SoftDeletes, InteractsWithMedia, HasSEO, HasSlug;

    protected $fillable = ['title', 'slug', 'content', 'excerpt', 'is_visible'];

    public $translatable = ['title', 'excerpt'];

    protected $casts = [
        'content' => 'array',
        'is_visible' => 'boolean',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                return $model->getTranslation('title', 'en') ?: $model->title;
            })
            ->saveSlugsTo('slug');
    }
}
