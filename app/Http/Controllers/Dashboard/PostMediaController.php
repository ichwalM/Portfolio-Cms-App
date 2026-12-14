<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Laravel\Facades\Image;

class PostMediaController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $maxVideoKb = ((int) env('POST_VIDEO_MAX_MB', 100)) * 1024;
        $request->validate([
            'upload_session' => ['required_without:post_id', 'nullable', 'uuid'],
            'post_id' => ['nullable', 'exists:posts,id'],
            'file' => ['required', File::types(['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm'])->max($maxVideoKb)],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('file');
        $isVideo = str_starts_with((string) $file->getMimeType(), 'video/');
        if (!$isVideo && $file->getSize() > 10 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'Images may not be larger than 10 MB.']);
        }
        $disk = config('filesystems.post_media_disk', 'public');
        $directory = $isVideo ? 'posts/videos' : 'posts/images';

        if ($isVideo) {
            $extension = strtolower($file->getClientOriginalExtension());
            $path = $file->storeAs($directory, uniqid('video_', true).'.'.$extension, $disk);
        } else {
            $path = $directory.'/'.uniqid('image_', true).'.webp';
            $encoded = Image::read($file)->toWebp(82)->toString();
            Storage::disk($disk)->put($path, $encoded);
        }

        $media = PostMedia::create([
            'post_id' => $request->integer('post_id') ?: null,
            'upload_session' => $request->input('upload_session'),
            'kind' => $isVideo ? 'video' : 'image',
            'disk' => $disk,
            'path' => $path,
            'mime_type' => $isVideo ? $file->getMimeType() : 'image/webp',
            'size' => Storage::disk($disk)->size($path),
            'alt_text' => $request->input('alt_text'),
        ]);

        return response()->json([
            'success' => 1,
            'media' => ['id' => $media->id, 'kind' => $media->kind, 'url' => $media->url, 'size' => $media->size],
            'file' => ['url' => $media->url, 'mediaId' => $media->id, 'kind' => $media->kind],
        ]);
    }

    public function destroy(PostMedia $media): JsonResponse
    {
        Storage::disk($media->disk)->delete(array_filter([$media->path, $media->poster_path]));
        $media->delete();
        return response()->json(['success' => true]);
    }
}
