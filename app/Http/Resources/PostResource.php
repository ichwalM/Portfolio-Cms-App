<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $legacyBlocks = [
            'version' => 1,
            'blocks' => $this->content ? [[
                'id' => 'legacy-'.$this->id,
                'type' => 'legacy',
                'data' => ['text' => $this->content],
            ]] : [],
        ];
        $plainText = strip_tags($this->excerpt ?: $this->content ?: '');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt ?: Str::limit($plainText, 180),
            'format' => $this->format ?: 'article',
            'blocks' => $this->absoluteMediaUrls($this->blocks ?: $legacyBlocks),
            'tags' => $this->tags ?: [],
            'cover' => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'thumbnail' => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'additional_photos' => collect($this->additional_photos ?: [])->map(fn ($path) => asset('storage/'.$path))->values(),
            'media' => PostMediaResource::collection($this->whenLoaded('media')),
            'published_at' => optional($this->published_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
            'reading_time' => max(1, (int) ceil(str_word_count($plainText) / 200)),
        ];
    }

    private function absoluteMediaUrls(mixed $value): mixed
    {
        if (is_array($value)) {
            return collect($value)
                ->map(fn (mixed $item) => $this->absoluteMediaUrls($item))
                ->all();
        }

        if (is_string($value) && str_starts_with($value, '/storage/')) {
            return rtrim(config('app.url'), '/').$value;
        }

        return $value;
    }
}
