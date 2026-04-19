<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasTranslations;

    protected $fillable = ['question', 'answer', 'category', 'sort_order', 'is_visible'];

    public $translatable = ['question', 'answer'];

    protected $casts = [
        'is_visible' => 'boolean',
    ];
}
