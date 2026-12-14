<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

class PostBlockSanitizer
{
    private const BLOCK_TYPES = [
        'paragraph', 'header', 'list', 'checklist', 'quote', 'code',
        'delimiter', 'image', 'gallery', 'video', 'embed', 'linkTool',
    ];

    public function sanitize(array $output): array
    {
        $blocks = collect($output['blocks'] ?? [])
            ->filter(fn ($block) => is_array($block) && in_array($block['type'] ?? '', self::BLOCK_TYPES, true))
            ->map(function (array $block) {
                $data = is_array($block['data'] ?? null) ? $block['data'] : [];
                $data = $this->sanitizeData($block['type'], $data);

                return [
                    'id' => preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($block['id'] ?? '')) ?: null,
                    'type' => $block['type'],
                    'data' => $data,
                ];
            })
            ->values()
            ->all();

        return ['version' => 1, 'blocks' => $blocks];
    }

    private function sanitizeData(string $type, array $data): array
    {
        if (isset($data['text'])) {
            $data['text'] = in_array($type, ['paragraph', 'header', 'quote'], true)
                ? $this->inlineHtml((string) $data['text'])
                : trim(strip_tags((string) $data['text']));
        }

        if ($type === 'code') {
            $data['code'] = (string) ($data['code'] ?? '');
        }

        if (in_array($type, ['list', 'checklist'], true)) {
            $data['items'] = array_map(fn ($item) => is_array($item)
                ? ['content' => $this->inlineHtml((string) ($item['content'] ?? '')), 'checked' => (bool) ($item['checked'] ?? false)]
                : $this->inlineHtml((string) $item), (array) ($data['items'] ?? []));
        }

        if (isset($data['url'])) {
            $data['url'] = $this->safeUrl((string) $data['url']);
        }
        if (isset($data['poster'])) {
            $data['poster'] = $this->safeUrl((string) $data['poster']);
        }

        if (isset($data['file']['url'])) {
            $data['file']['url'] = $this->safeUrl((string) $data['file']['url']);
        }

        if ($type === 'gallery') {
            $data['items'] = collect($data['items'] ?? [])->map(function ($item) {
                $clean = [
                    'url' => $this->safeUrl((string) ($item['url'] ?? '')),
                    'caption' => trim(strip_tags((string) ($item['caption'] ?? ''))),
                ];

                if (isset($item['mediaId']) && is_numeric($item['mediaId'])) {
                    $clean['mediaId'] = (int) $item['mediaId'];
                }

                return $clean;
            })->filter(fn ($item) => $item['url'] !== '')->values()->all();
        }

        return $data;
    }

    private function inlineHtml(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        @$document->loadHTML('<?xml encoding="utf-8" ?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $allowed = ['div', 'b', 'strong', 'i', 'em', 'u', 's', 'a', 'code', 'br'];

        foreach (iterator_to_array($document->getElementsByTagName('*')) as $element) {
            if (!in_array($element->tagName, $allowed, true)) {
                $element->parentNode?->replaceChild($document->createTextNode($element->textContent), $element);
                continue;
            }
            if ($element instanceof DOMElement) {
                foreach (iterator_to_array($element->attributes) as $attribute) {
                    if ($element->tagName !== 'a' || !in_array($attribute->name, ['href', 'target', 'rel'], true)) {
                        $element->removeAttribute($attribute->name);
                    }
                }
                if ($element->tagName === 'a') {
                    $element->setAttribute('href', $this->safeUrl($element->getAttribute('href')));
                    $element->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }

        $wrapper = $document->documentElement;
        $result = '';
        foreach ($wrapper?->childNodes ?? [] as $node) {
            $result .= $document->saveHTML($node);
        }
        return $result;
    }

    private function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '/')) return $url;
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $url : '';
    }
}
