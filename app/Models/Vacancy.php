<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Vacancy extends Model implements HasMedia
{
    use HasTranslations, SoftDeletes, InteractsWithMedia;

    protected $table = 'vacancies';

    protected $fillable = [
        'title',
        'description',
        'location',
        'requirements',
        'type',
        'department',
        'is_active',
        'deadline',
    ];

    public $translatable = ['title', 'description', 'location', 'requirements'];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline' => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
