@extends('layouts.dashboard')

@section('header', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center">
        <a href="{{ route('dashboard.projects.index') }}" class="text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors mr-4 flex items-center">
             <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
             Back to Projects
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

    <form action="{{ route('dashboard.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Project Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Project Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="e.g. E-Commerce Platform">
                        </div>
                        
                        <div>
                            <label for="slug" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $project->slug) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="e.g. e-commerce-platform">
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Description</label>
                            <textarea name="description" id="description" rows="5" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="Describe the project...">{{ old('description', $project->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Technical Details</h3>
                    <div class="space-y-4">
                         <div>
                            <label for="tech_stack" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Tech Stack (comma separated)</label>
                            <input type="text" name="tech_stack" id="tech_stack" value="{{ old('tech_stack', implode(', ', (is_array($project->tech_stack) ? $project->tech_stack : json_decode($project->tech_stack, true)) ?? [])) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="Laravel, React, Tailwind CSS">
                        </div>
                         
                         <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                             <div>
                                <label for="demo_url" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Live Demo URL</label>
                                <input type="url" name="demo_url" id="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="https://myapp.com">
                            </div>
                            <div>
                                <label for="github_url" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">GitHub Repository</label>
                                <input type="url" name="github_url" id="github_url" value="{{ old('github_url', $project->github_url) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="https://github.com/user/repo">
                            </div>
                         </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Media & Status -->
            <div class="space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <x-image-upload name="thumbnail" label="Project thumbnail" :current="$project->thumbnail" />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Publishing</h3>
                    <div class="flex items-center space-x-3 mb-4">
                        <input type="checkbox" name="published_at" id="published_at" value="{{ now()->format('Y-m-d') }}" {{ $project->published_at ? 'checked' : '' }} class="w-5 h-5 rounded border-[#0f172a] bg-white text-indigo-500 focus:ring-indigo-500">
                        <label for="published_at" class="text-sm font-medium text-[#0f172a] font-bold">Published</label>
                    </div>
                    <button type="submit" class="w-full bg-[#0f172a] hover:bg-[#1e293b] text-[#0f172a] font-bold uppercase py-3 px-4 border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] transition-all">
                        Update Project
                    </button>
                    <a href="{{ route('dashboard.projects.index') }}" class="block w-full text-center mt-3 text-sm text-gray-600 font-bold hover:text-[#0f172a] transition-colors">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Simple slug generator
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    
    title.addEventListener('input', function() {
        if(!slug.value) { // Only update if slug is empty or user hasn't manually edited it (simplified)
             slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        }
    });
</script>
@endsection
