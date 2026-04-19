<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;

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
}
