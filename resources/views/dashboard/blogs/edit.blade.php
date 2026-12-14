@extends('layouts.dashboard')

@section('header', 'Edit Post')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center">
        <a href="{{ route('dashboard.blogs.index') }}" class="text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors mr-4 flex items-center">
             <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
             Back to Blog
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-none bg-red-500/10 border border-red-500/20 text-red-400">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.blogs.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Post Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="Enter post title...">
                        </div>
                        
                        <div>
                            <label for="slug" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="post-slug">
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Content</label>
                            <textarea name="content" id="content" rows="15" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors font-mono text-sm leading-relaxed" placeholder="Write your post content here (Markdown/HTML supported)...">{{ old('content', $post->content) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Meta & Media -->
            <div class="space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <x-image-upload name="thumbnail" label="Featured image" :current="$post->thumbnail" />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Additional Photos <span class="text-xs text-gray-600 font-bold font-normal">(Optional)</span></h3>
                    @if($post->additional_photos && count($post->additional_photos) > 0)
                        <div class="grid grid-cols-2 gap-2 mb-4" id="existing-photos-grid">
                            @foreach($post->additional_photos as $photo)
                                <div class="relative group" data-saved-photo>
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Additional photo" class="w-full rounded-none border border-[#0f172a]">
                                    <button type="button" onclick="deletePhoto(this)" aria-label="Delete saved photo" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-[#0f172a] p-2 rounded-none sm:opacity-0 group-hover:opacity-100 focus-visible:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-600 font-bold mb-4"><span id="photo-count">{{ count($post->additional_photos) }}</span> photo(s) uploaded. Add more below:</p>
                    @endif
                    <x-image-upload name="additional_photos[]" label="Add gallery images" multiple />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Publishing</h3>
                    <div class="flex items-center space-x-3 mb-4">
                        <input type="checkbox" name="published_at" id="published_at" value="{{ now()->format('Y-m-d') }}" {{ $post->published_at ? 'checked' : '' }} class="w-5 h-5 rounded border-[#0f172a] bg-white text-indigo-500 focus:ring-indigo-500">
                        <label for="published_at" class="text-sm font-medium text-[#0f172a] font-bold">Published</label>
                    </div>
                    <button type="submit" class="w-full bg-[#0f172a] hover:bg-[#1e293b] text-[#0f172a] font-bold uppercase py-3 px-4 border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] transition-all">
                        Update Post
                    </button>
                    <a href="{{ route('dashboard.blogs.index') }}" class="block w-full text-center mt-3 text-sm text-gray-600 font-bold hover:text-[#0f172a] transition-colors">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    title.addEventListener('input', function() {
        if(!slug.value) {
            slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        }
    });

    async function deletePhoto(button) {
        if (!confirm('Are you sure you want to delete this photo?')) return;

        const grid = document.getElementById('existing-photos-grid');
        const photo = button.closest('[data-saved-photo]');
        const index = Array.from(grid.children).indexOf(photo);
        const buttons = grid.querySelectorAll('button');
        const url = @json(route('dashboard.blogs.photo.delete', ['blog' => $post->id, 'index' => '__index__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        buttons.forEach((control) => { control.disabled = true; });

        try {
            const response = await fetch(url.replace('__index__', index), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message);

            photo.remove();
            const count = document.getElementById('photo-count');
            count.textContent = grid.children.length;
            if (grid.children.length === 0) {
                grid.remove();
                count.parentElement.remove();
            }
            document.getElementById('additional_photos').focus();
        } catch (error) {
            alert(error.message || 'The photo could not be deleted.');
        } finally {
            buttons.forEach((control) => { control.disabled = false; });
        }
    }
</script>
@endsection
