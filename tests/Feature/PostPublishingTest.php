<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostPublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_returns_only_published_posts_with_blocks(): void
    {
        User::factory()->create(['api_key' => 'post-api-key']);
        Post::create([
            'title' => 'Published multimedia post',
            'slug' => 'published-multimedia-post',
            'excerpt' => 'A public post.',
            'format' => 'video',
            'status' => 'published',
            'content' => '',
            'blocks' => ['version' => 1, 'blocks' => [['type' => 'paragraph', 'data' => ['text' => 'Hello']]]],
            'published_at' => now()->subMinute(),
        ]);
        Post::create([
            'title' => 'Draft post', 'slug' => 'draft-post', 'format' => 'article',
            'status' => 'draft', 'content' => '', 'blocks' => ['version' => 1, 'blocks' => []],
        ]);

        $this->getJson('/api/v1/posts?api_key=post-api-key')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'published-multimedia-post')
            ->assertJsonPath('data.0.format', 'video')
            ->assertJsonPath('data.0.blocks.blocks.0.type', 'paragraph');
    }

    public function test_admin_can_create_a_sanitized_draft_post(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $response = $this->actingAs($admin)->post('/dashboard/posts', [
            'title' => 'Safe post',
            'slug' => 'safe-post',
            'excerpt' => 'Draft excerpt',
            'format' => 'article',
            'status' => 'draft',
            'blocks' => [
                'version' => '2.31.0',
                'blocks' => [[
                    'id' => 'block-1',
                    'type' => 'paragraph',
                    'data' => ['text' => '<strong>Safe</strong><script>alert(1)</script>'],
                ]],
            ],
            'tags' => ['Laravel', 'CMS'],
        ]);

        $post = Post::where('slug', 'safe-post')->firstOrFail();
        $response->assertRedirect(route('dashboard.posts.edit', $post));
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->assertStringNotContainsString('<script', $post->blocks['blocks'][0]['data']['text']);
    }

    public function test_scheduled_post_is_hidden_until_its_publish_time(): void
    {
        User::factory()->create(['api_key' => 'post-api-key']);
        Post::create([
            'title' => 'Future post', 'slug' => 'future-post', 'format' => 'article',
            'status' => 'scheduled', 'content' => '', 'blocks' => ['version' => 1, 'blocks' => []],
            'published_at' => now()->addDay(), 'scheduled_at' => now()->addDay(),
        ]);

        $this->getJson('/api/v1/posts?api_key=post-api-key')->assertOk()->assertJsonCount(0, 'data');
    }
}
