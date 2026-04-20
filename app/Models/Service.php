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

class Service extends Model implements HasMedia
{
    use HasTranslations, SoftDeletes, InteractsWithMedia, HasSEO, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'icon',
        'category_id',
        'pricing_packages',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['title', 'description', 'short_description'];

    protected $casts = [
        'pricing_packages' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                return $model->getTranslation('title', 'en') ?: $model->title;
            })
            ->saveSlugsTo('slug');
    }
}
