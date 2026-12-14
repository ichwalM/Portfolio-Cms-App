<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['title' => 'The Future of Web Development with AI', 'slug' => 'future-of-web-dev-with-ai', 'content' => "Artificial Intelligence is transforming how we build the web. From code generation to automated testing, AI tools are becoming indispensable."],
            ['title' => 'Mastering Laravel Service Container', 'slug' => 'mastering-laravel-service-container', 'content' => "The Laravel Service Container is a powerful tool for managing class dependencies and dependency injection."],
        ];

        foreach ($posts as $index => $data) {
            Post::updateOrCreate(['slug' => $data['slug']], [
                ...$data,
                'excerpt' => Str::limit($data['content'], 180),
                'format' => 'article',
                'status' => 'published',
                'blocks' => ['version' => 1, 'blocks' => [['type' => 'paragraph', 'data' => ['text' => e($data['content'])]]]],
                'tags' => ['development'],
                'published_at' => now()->subDays(($index + 1) * 5),
            ]);
        }
    }
}
