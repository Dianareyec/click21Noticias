<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomepageSection extends Model
{
    public const GRID_TYPES = [
        'standard' => 'Clásico (3 columnas)',
        'masonry' => 'Masonry',
        'bento' => 'Bento',
        'asymmetric' => 'Asimétrica',
        'broken' => 'Broken Grid',
        'showcase' => 'Vitrina',
    ];

    protected $fillable = ['name', 'slug', 'grid_type', 'position', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'homepage_section_article')
            ->withPivot('position')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    public function banners(): HasMany
    {
        return $this->hasMany(SectionBanner::class)
            ->orderBy('position')
            ->orderBy('id');
    }
}
