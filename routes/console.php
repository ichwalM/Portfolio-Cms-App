<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use App\Models\PostMedia;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('posts:prune-media', function () {
    PostMedia::query()
        ->whereNull('post_id')
        ->whereNotNull('upload_session')
        ->where('created_at', '<', now()->subDay())
        ->each(function (PostMedia $media) {
            Storage::disk($media->disk)->delete(array_filter([$media->path, $media->poster_path]));
            $media->delete();
        });
    $this->info('Orphaned post media pruned.');
})->purpose('Delete unattached post media older than 24 hours');

Schedule::command('posts:prune-media')->daily();
