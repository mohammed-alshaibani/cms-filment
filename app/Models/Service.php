<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'short_description',
        'icon', 'category_id', 'pricing_packages', 'sort_order', 'is_active',
    ];

    public $translatable = ['title', 'description', 'short_description'];

    protected $casts = [
        'pricing_packages' => 'array',
        'is_active'        => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class);
    }
}
