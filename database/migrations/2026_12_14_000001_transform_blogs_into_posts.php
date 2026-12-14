<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('blogs', 'posts');

        Schema::table('posts', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->after('slug');
            $table->string('format', 24)->default('article')->after('excerpt');
            $table->string('status', 24)->default('draft')->after('format');
            $table->json('blocks')->nullable()->after('content');
            $table->json('tags')->nullable()->after('blocks');
            $table->timestamp('scheduled_at')->nullable()->after('published_at');
            $table->index(['status', 'published_at']);
            $table->index('format');
        });

        DB::table('posts')->whereNotNull('published_at')->update(['status' => 'published']);

        DB::table('posts')->orderBy('id')->each(function ($post) {
            $blocks = [];
            if (trim((string) $post->content) !== '') {
                $blocks[] = [
                    'id' => 'legacy-'.$post->id,
                    'type' => 'paragraph',
                    'data' => ['text' => nl2br(htmlspecialchars((string) $post->content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'))],
                ];
            }
            $photos = json_decode((string) ($post->additional_photos ?? '[]'), true) ?: [];
            if ($photos !== []) {
                $blocks[] = [
                    'id' => 'legacy-gallery-'.$post->id,
                    'type' => 'gallery',
                    'data' => ['items' => array_map(fn ($path) => ['url' => '/storage/'.$path, 'caption' => ''], $photos)],
                ];
            }
            DB::table('posts')->where('id', $post->id)->update([
                'excerpt' => mb_substr(trim(strip_tags((string) $post->content)), 0, 180),
                'blocks' => json_encode(['version' => 1, 'blocks' => $blocks], JSON_UNESCAPED_SLASHES),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['format']);
            $table->dropColumn(['excerpt', 'format', 'status', 'blocks', 'tags', 'scheduled_at']);
        });

        Schema::rename('posts', 'blogs');
    }
};
