@extends('layouts.dashboard')

@section('header', 'Posts')

@section('content')
<div class="space-y-8" x-data="{ deleteAction: null, deleteTitle: '' }">
    <x-dashboard-page-header eyebrow="Publishing" title="Posts" description="Create articles, video stories, galleries, and short updates from one multimedia workspace.">
        <a href="{{ route('dashboard.posts.create') }}" class="dash-btn dash-btn-primary">+ New post</a>
    </x-dashboard-page-header>

    <form method="GET" class="dash-panel-solid grid gap-3 p-4 md:grid-cols-[1fr_180px_180px_auto]" aria-label="Filter posts">
        <label class="sr-only" for="q">Search posts</label>
        <input id="q" name="q" value="{{ request('q') }}" placeholder="Search title or excerpt…" class="border-2 border-[#0f172a] px-4 py-2.5 font-semibold focus:border-[#2563eb] focus:ring-[#2563eb]">
        <select name="status" class="border-2 border-[#0f172a] px-3 py-2.5 font-bold">
            <option value="">All statuses</option>
            @foreach(['draft', 'scheduled', 'published'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach
        </select>
        <select name="format" class="border-2 border-[#0f172a] px-3 py-2.5 font-bold">
            <option value="">All formats</option>
            @foreach(['article', 'video', 'gallery', 'note'] as $format)<option value="{{ $format }}" @selected(request('format') === $format)>{{ ucfirst($format) }}</option>@endforeach
        </select>
        <button class="dash-btn dash-btn-soft">Filter</button>
    </form>

    @if(session('success'))
        <div role="status" class="border-2 border-[#0f172a] bg-emerald-200 p-4 font-bold shadow-[4px_4px_0_#0f172a]">{{ session('success') }}</div>
    @endif

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($posts as $post)
            <article class="group flex min-h-[340px] flex-col overflow-hidden border-2 border-[#0f172a] bg-white shadow-[6px_6px_0_#0f172a] transition hover:-translate-x-1 hover:-translate-y-1 hover:shadow-[10px_10px_0_#2563eb]">
                <div class="relative h-44 overflow-hidden bg-slate-100">
                    @if($post->thumbnail)<img src="{{ asset('storage/'.$post->thumbnail) }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@else<div class="flex h-full items-center justify-center text-5xl font-black text-slate-300">{{ strtoupper(substr($post->format, 0, 1)) }}</div>@endif
                    <div class="absolute left-3 top-3"><x-status-badge :status="$post->status" /></div>
                    <span class="absolute right-3 top-3 border-2 border-[#0f172a] bg-white px-2 py-1 text-[10px] font-black uppercase">{{ $post->format }}</span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">{{ optional($post->published_at ?: $post->created_at)->format('M d, Y') }}</p>
                    <h3 class="mt-2 line-clamp-2 text-xl font-black leading-tight">{{ $post->title }}</h3>
                    <p class="mt-3 line-clamp-3 text-sm font-medium leading-relaxed text-slate-600">{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 130) }}</p>
                    <div class="mt-auto flex items-center gap-2 border-t-2 border-[#0f172a] pt-4">
                        <a href="{{ route('dashboard.posts.edit', $post) }}" class="dash-btn dash-btn-ghost flex-1 py-2">Edit</a>
                        <button type="button" @click="deleteAction = '{{ route('dashboard.posts.destroy', $post) }}'; deleteTitle = @js($post->title)" class="dash-btn border-red-700 bg-red-100 px-3 py-2 text-red-800" aria-label="Delete {{ $post->title }}">Delete</button>
                    </div>
                </div>
            </article>
        @empty
            <div class="dash-panel-solid col-span-full py-20 text-center"><p class="text-2xl font-black">No posts found.</p><p class="mt-2 text-slate-600">Create a post or adjust the current filters.</p></div>
        @endforelse
    </div>

    {{ $posts->links() }}

    <div x-cloak x-show="deleteAction" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4" @keydown.escape.window="deleteAction = null">
        <div class="w-full max-w-md border-4 border-[#0f172a] bg-white p-6 shadow-[10px_10px_0_#dc2626]" role="dialog" aria-modal="true" aria-labelledby="delete-title" @click.outside="deleteAction = null">
            <p class="text-xs font-black uppercase tracking-widest text-red-700">Destructive action</p>
            <h3 id="delete-title" class="mt-2 text-2xl font-black">Delete this post?</h3>
            <p class="mt-3 text-slate-600" x-text="deleteTitle"></p>
            <div class="mt-7 flex justify-end gap-3"><button type="button" class="dash-btn dash-btn-ghost" @click="deleteAction = null">Cancel</button><form :action="deleteAction" method="POST">@csrf @method('DELETE')<button class="dash-btn bg-red-600 text-white">Delete permanently</button></form></div>
        </div>
    </div>
</div>
@endsection
