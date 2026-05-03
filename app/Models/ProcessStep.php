<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ProcessStep extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'description', 'step_number', 'icon'];

    public $translatable = ['title', 'description'];

    protected $casts = [
        'step_number' => 'integer',
    ];

    public function scopeOrdered($query)
    {
        return $query->orderBy('step_number');
    }
}
