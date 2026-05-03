<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Project extends Model
{
    use HasTranslations;

    protected $table = 'portfolio_items'; // Maps to existing portfolio_items table

    protected $fillable = ['title', 'client_name', 'sector', 'result_summary', 'full_content', 'slug', 'featured_image', 'gallery', 'is_active', 'order'];

    public $translatable = ['title', 'client_name', 'sector', 'result_summary', 'full_content'];

    protected $casts = [
        'gallery'   => 'array',
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
