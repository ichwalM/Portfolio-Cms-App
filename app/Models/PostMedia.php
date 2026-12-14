<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PostMedia extends Model
{
    protected $table = 'post_media';
    protected $guarded = [];
    protected $casts = ['metadata' => 'array'];
    protected $appends = ['url', 'poster_url'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster_path ? Storage::disk($this->disk)->url($this->poster_path) : null;
    }
}
