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

class PortfolioItem extends Model implements HasMedia
{
    use HasTranslations, SoftDeletes, InteractsWithMedia, HasSEO, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'client_name',
        'completion_date',
        'project_url',
        'category_id',
        'service_id',
        'is_published',
        'sort_order',
    ];

    public $translatable = ['title', 'description', 'short_description'];

    protected $casts = [
        'is_published' => 'boolean',
        'completion_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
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
