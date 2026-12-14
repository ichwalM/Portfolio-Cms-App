<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $guarded = [];

    protected $casts = [
        'blocks' => 'array',
        'tags' => 'array',
        'additional_photos' => 'array',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class)->orderBy('sort_order');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where(function (Builder $builder) {
                $builder->whereIn('status', ['published', 'scheduled'])
                    ->orWhere(function (Builder $legacy) {
                        $legacy->whereNull('status')->whereNotNull('published_at');
                    });
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
