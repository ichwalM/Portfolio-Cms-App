<?php

namespace Tests\Unit;

use App\Support\PostBlockSanitizer;
use PHPUnit\Framework\TestCase;

class PostBlockSanitizerTest extends TestCase
{
    public function test_it_keeps_media_references_and_removes_unsafe_markup(): void
    {
        $blocks = (new PostBlockSanitizer)->sanitize([
            'version' => '2.31.0',
            'blocks' => [
                [
                    'id' => 'safe-id',
                    'type' => 'paragraph',
                    'data' => ['text' => '<strong>Safe</strong><script>alert(1)</script>'],
                ],
                [
                    'id' => 'gallery-id',
                    'type' => 'gallery',
                    'data' => ['items' => [[
                        'url' => '/storage/posts/images/example.webp',
                        'caption' => '<b>Caption</b>',
                        'mediaId' => '42',
                    ]]],
                ],
            ],
        ]);

        $this->assertStringNotContainsString('<script', $blocks['blocks'][0]['data']['text']);
        $this->assertSame(42, $blocks['blocks'][1]['data']['items'][0]['mediaId']);
        $this->assertSame('Caption', $blocks['blocks'][1]['data']['items'][0]['caption']);
    }
}
