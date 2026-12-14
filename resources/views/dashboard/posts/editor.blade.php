@extends('layouts.dashboard')

@section('header', $post ? 'Edit Post' : 'New Post')

@section('content')
@php
    $initialBlocks = old('blocks');
    if (is_string($initialBlocks)) $initialBlocks = json_decode($initialBlocks, true);
    $initialBlocks = $initialBlocks ?: ($post?->blocks ?: ['version' => 1, 'blocks' => []]);
@endphp
<div class="space-y-8">
    <x-dashboard-page-header eyebrow="Multimedia editor" :title="$post ? 'Edit post' : 'Create post'" description="Combine writing, images, galleries, video, embeds, quotes, and code in one story.">
        <a href="{{ route('dashboard.posts.index') }}" class="dash-btn dash-btn-ghost">Back to posts</a>
    </x-dashboard-page-header>

    @if($errors->any())<div class="border-2 border-red-800 bg-red-100 p-4 text-red-900 shadow-[4px_4px_0_#991b1b]" role="alert"><p class="font-black">Please fix the following:</p><ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(session('success'))<div class="border-2 border-[#0f172a] bg-emerald-200 p-4 font-bold shadow-[4px_4px_0_#0f172a]" role="status">{{ session('success') }}</div>@endif

    <form id="post-form" action="{{ $post ? route('dashboard.posts.update', $post) : route('dashboard.posts.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        @csrf @if($post) @method('PUT') @endif
        <input type="hidden" name="blocks" id="blocks">
        <input type="hidden" name="tags" id="tags">
        <input type="hidden" name="upload_session" value="{{ $uploadSession }}">

        <div class="space-y-6">
            <section class="dash-panel-solid p-5 md:p-7">
                <label for="title" class="sr-only">Post title</label>
                <input id="title" name="title" value="{{ old('title', $post?->title) }}" required class="w-full border-0 border-b-4 border-[#0f172a] px-0 py-3 text-3xl font-black tracking-tight focus:border-[#2563eb] focus:ring-0 md:text-5xl" placeholder="Post title…">
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div><label for="slug" class="post-label">Slug</label><input id="slug" name="slug" value="{{ old('slug', $post?->slug) }}" required class="post-input" placeholder="post-slug"></div>
                    <div><label for="format" class="post-label">Primary format</label><select id="format" name="format" class="post-input">@foreach(['article', 'video', 'gallery', 'note'] as $format)<option value="{{ $format }}" @selected(old('format', $post?->format ?: 'article') === $format)>{{ ucfirst($format) }}</option>@endforeach</select></div>
                </div>
                <div class="mt-4"><label for="excerpt" class="post-label">Excerpt</label><textarea id="excerpt" name="excerpt" rows="3" maxlength="500" class="post-input" placeholder="A concise summary for cards and search engines…">{{ old('excerpt', $post?->excerpt) }}</textarea></div>
            </section>

            <section class="dash-panel-solid overflow-hidden">
                <div class="flex items-center justify-between border-b-2 border-[#0f172a] bg-slate-100 px-5 py-3"><p class="text-xs font-black uppercase tracking-widest">Content blocks</p><p id="save-state" class="text-xs font-bold text-slate-500" aria-live="polite">Ready</p></div>
                <div id="post-editor" class="min-h-[440px] px-4 py-6 md:px-8"></div>
            </section>
        </div>

        <aside class="space-y-6 xl:sticky xl:top-6 xl:self-start">
            <section class="dash-panel-solid p-5"><label for="cover" class="post-label">Cover image</label>@if($post?->thumbnail)<img src="{{ asset('storage/'.$post->thumbnail) }}" alt="Current cover" class="mb-3 aspect-video w-full border-2 border-[#0f172a] object-cover">@endif<input id="cover" type="file" name="cover" accept="image/*" class="w-full border-2 border-dashed border-[#0f172a] p-3 text-sm"></section>
            <section class="dash-panel-solid p-5"><label for="tags-field" class="post-label">Tags</label><input id="tags-field" value="{{ old('tags') ? implode(', ', (array) old('tags')) : implode(', ', $post?->tags ?: []) }}" class="post-input" placeholder="laravel, network, tutorial"><p class="mt-2 text-xs font-semibold text-slate-500">Separate up to 12 tags with commas.</p></section>
            <section class="dash-panel-solid p-5">
                <label for="status" class="post-label">Publishing status</label><select id="status" name="status" class="post-input">@foreach(['draft', 'scheduled', 'published'] as $status)<option value="{{ $status }}" @selected(old('status', $post?->status ?: 'draft') === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
                <div class="mt-4"><label for="scheduled_at" class="post-label">Schedule time</label><input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', optional($post?->scheduled_at)->format('Y-m-d\TH:i')) }}" class="post-input"></div>
                <button type="submit" class="dash-btn dash-btn-primary mt-6 w-full">{{ $post ? 'Save changes' : 'Create post' }}</button>
            </section>
        </aside>
    </form>
</div>

<script>
window.postEditorConfig = {
    csrf: @js(csrf_token()),
    postId: @js($post?->id),
    uploadSession: @js($uploadSession),
    mediaUrl: @js(route('dashboard.posts.media.store')),
    autosaveUrl: @js($post ? route('dashboard.posts.autosave', $post) : null),
    data: @json($initialBlocks),
};
document.addEventListener('DOMContentLoaded', () => {
    const title = document.getElementById('title'); const slug = document.getElementById('slug'); let slugTouched = Boolean(slug.value);
    slug.addEventListener('input', () => { slugTouched = true; });
    title.addEventListener('input', () => { if (!slugTouched) slug.value = title.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); });
});
</script>
@endsection
