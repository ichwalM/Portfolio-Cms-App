@extends('layouts.dashboard')

@section('header', 'Edit Wall App')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center">
        <a href="{{ route('dashboard.wall-apps.index') }}" class="text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors mr-4 flex items-center">
             <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
             Back to Wall Apps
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

    <form action="{{ route('dashboard.wall-apps.update', $wallApp->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">App Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">App Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $wallApp->name) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="e.g. My Awesome App" required>
                        </div>
                        
                        <div>
                            <label for="url" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">URL</label>
                            <input type="url" name="url" id="url" value="{{ old('url', $wallApp->url) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="https://example.com" required>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Description (Optional)</label>
                            <textarea name="description" id="description" rows="5" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="Describe the app...">{{ old('description', $wallApp->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Media & Actions -->
            <div class="space-y-6">
                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <x-image-upload name="icon" label="App icon" :max-mb="2" :current="$wallApp->icon" />
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <button type="submit" class="w-full bg-[#0f172a] hover:bg-[#1e293b] text-[#0f172a] font-bold uppercase py-3 px-4 border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] transition-all">
                        Update Wall App
                    </button>
                    <a href="{{ route('dashboard.wall-apps.index') }}" class="block w-full text-center mt-3 text-sm text-gray-600 font-bold hover:text-[#0f172a] transition-colors">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
