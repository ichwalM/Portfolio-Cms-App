@extends('layouts.dashboard')

@section('header', 'New Post')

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

    <form action="{{ route('dashboard.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Post Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="Enter post title...">
                        </div>
                        
                        <div>
                            <label for="slug" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="post-slug">
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Content</label>
                            <textarea name="content" id="content" rows="15" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors font-mono text-sm leading-relaxed" placeholder="Write your post content here (Markdown/HTML supported)...">{{ old('content') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Meta & Media -->
            <div class="space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <x-image-upload name="thumbnail" label="Featured image" required />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Additional Photos <span class="text-xs text-gray-600 font-bold font-normal">(Optional)</span></h3>
                    <x-image-upload name="additional_photos[]" label="Add gallery images" multiple />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Publishing</h3>
                    <div class="flex items-center space-x-3 mb-4">
                        <input type="checkbox" name="published_at" id="published_at" value="{{ now()->format('Y-m-d') }}" class="w-5 h-5 rounded border-[#0f172a] bg-white text-indigo-500 focus:ring-indigo-500">
                        <label for="published_at" class="text-sm font-medium text-[#0f172a] font-bold">Publish immediately</label>
                    </div>
                    <button type="submit" class="w-full bg-[#0f172a] hover:bg-[#1e293b] text-[#0f172a] font-bold uppercase py-3 px-4 border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] transition-all">
                        Publish Post
                    </button>
                    <a href="{{ route('dashboard.blogs.index') }}" class="block w-full text-center mt-3 text-sm text-gray-600 font-bold hover:text-[#0f172a] transition-colors">Save as Draft</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    title.addEventListener('input', function() {
        slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    });

</script>
@endsection
