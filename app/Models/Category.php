<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasTranslations, HasSlug;

    protected $fillable = ['name', 'slug', 'type'];

    public $translatable = ['name'];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                return $model->getTranslation('name', 'en') ?: $model->name;
            })
            ->saveSlugsTo('slug');
    }
}
