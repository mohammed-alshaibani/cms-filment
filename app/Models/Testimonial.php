<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model
{
    use HasTranslations;

    protected $fillable = ['quote', 'author_name', 'role', 'company', 'stars', 'author_initials', 'is_active'];

    public $translatable = ['quote', 'author_name', 'role', 'company'];

    protected $casts = [
        'stars'     => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
