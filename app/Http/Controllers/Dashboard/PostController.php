<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertPostRequest;
use App\Models\Post;
use App\Models\PostMedia;
use App\Support\PostBlockSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($search) => $search
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('excerpt', 'like', '%'.$request->string('q').'%')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('format'), fn ($query) => $query->where('format', $request->string('format')))
            ->latest()->paginate(12)->withQueryString();

        return view('dashboard.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('dashboard.posts.editor', [
            'post' => null,
            'uploadSession' => (string) Str::uuid(),
        ]);
    }

    public function store(UpsertPostRequest $request, PostBlockSanitizer $sanitizer): RedirectResponse
    {
        $data = $this->payload($request, $sanitizer);
        $data['thumbnail'] = $this->storeCover($request);
        $post = Post::create($data);
        $this->attachSessionMedia($post, $request->input('upload_session'));
        $this->pruneUnusedMedia($post, $data['blocks']);

        return redirect()->route('dashboard.posts.edit', $post)->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        $post->load('media');
        return view('dashboard.posts.editor', [
            'post' => $post,
            'uploadSession' => (string) Str::uuid(),
        ]);
    }

    public function update(UpsertPostRequest $request, Post $post, PostBlockSanitizer $sanitizer): RedirectResponse
    {
        $data = $this->payload($request, $sanitizer);
        if ($request->hasFile('cover')) {
            if ($post->thumbnail) Storage::disk('public')->delete($post->thumbnail);
            $data['thumbnail'] = $this->storeCover($request);
        }
        $post->update($data);
        $this->attachSessionMedia($post, $request->input('upload_session'));
        $this->pruneUnusedMedia($post, $data['blocks']);

        return back()->with('success', 'Post updated successfully.');
    }

    public function autosave(Request $request, Post $post, PostBlockSanitizer $sanitizer): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'blocks' => ['required', 'array'],
            'tags' => ['nullable', 'array'],
        ]);
        $post->update([
            'title' => $validated['title'] ?: $post->title,
            'excerpt' => $validated['excerpt'] ?? $post->excerpt,
            'blocks' => $sanitizer->sanitize($validated['blocks']),
            'tags' => array_values(array_unique($validated['tags'] ?? [])),
        ]);
        return response()->json(['saved_at' => now()->toISOString()]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->load('media');
        foreach ($post->media as $media) {
            Storage::disk($media->disk)->delete(array_filter([$media->path, $media->poster_path]));
        }
        if ($post->thumbnail) Storage::disk('public')->delete($post->thumbnail);
        $post->delete();
        return back()->with('success', 'Post deleted successfully.');
    }

    private function payload(UpsertPostRequest $request, PostBlockSanitizer $sanitizer): array
    {
        $data = $request->validated();
        unset($data['upload_session'], $data['cover']);
        $data['blocks'] = $sanitizer->sanitize($data['blocks']);
        $data['tags'] = array_values(array_unique(array_map('trim', $data['tags'] ?? [])));
        $data['content'] = $data['content'] ?? '';

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
            $data['scheduled_at'] = null;
        } elseif ($data['status'] === 'scheduled') {
            $data['published_at'] = $data['scheduled_at'];
        } else {
            $data['published_at'] = null;
            $data['scheduled_at'] = null;
        }
        return $data;
    }

    private function storeCover(Request $request): ?string
    {
        if (!$request->hasFile('cover')) return null;
        $path = 'posts/covers/'.uniqid('cover_', true).'.webp';
        Storage::disk('public')->put($path, Image::read($request->file('cover'))->toWebp(82)->toString());
        return $path;
    }

    private function attachSessionMedia(Post $post, ?string $session): void
    {
        if (!$session) return;
        PostMedia::where('upload_session', $session)->update([
            'post_id' => $post->id,
            'upload_session' => null,
        ]);
    }

    private function pruneUnusedMedia(Post $post, array $blocks): void
    {
        $ids = [];
        array_walk_recursive($blocks, function ($value, $key) use (&$ids) {
            if (in_array($key, ['mediaId', 'posterMediaId'], true) && is_numeric($value)) $ids[] = (int) $value;
        });
        $post->media()->when($ids !== [], fn ($query) => $query->whereNotIn('id', array_unique($ids)))
            ->when($ids === [], fn ($query) => $query)
            ->get()
            ->each(function (PostMedia $media) {
                Storage::disk($media->disk)->delete(array_filter([$media->path, $media->poster_path]));
                $media->delete();
            });
    }
}
