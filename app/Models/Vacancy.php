<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Vacancy extends Model
{
    use HasTranslations, SoftDeletes;

    protected $table = 'vacancies';

    protected $fillable = [
        'title', 'description', 'location', 'requirements',
        'type', 'department', 'is_active', 'deadline',
    ];

    public $translatable = ['title', 'description', 'location', 'requirements'];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline'  => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
