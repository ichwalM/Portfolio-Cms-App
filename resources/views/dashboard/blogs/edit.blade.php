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
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Featured Image</h3>
                    @if($post->thumbnail)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Thumbnail" class="w-full rounded-none border border-[#0f172a]">
                        </div>
                    @endif
                    <div class="w-full border-2 border-dashed border-[#0f172a] rounded-none p-8 text-center transition-colors hover:border-indigo-500/50 cursor-pointer relative bg-gray-50">
                        <input type="file" name="thumbnail" id="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <svg class="mx-auto h-12 w-12 text-gray-600 font-bold" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-1 text-sm text-[#0f172a] font-bold">Change cover image</p>
                        <p class="mt-1 text-xs text-gray-600 font-bold">PNG, JPG up to 10MB</p>
                    </div>
                </div>

                <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-6">
                    <h3 class="text-lg font-semibold text-[#0f172a] mb-4">Additional Photos <span class="text-xs text-gray-600 font-bold font-normal">(Optional)</span></h3>
                    @if($post->additional_photos && count($post->additional_photos) > 0)
                        <div class="grid grid-cols-2 gap-2 mb-4" id="existing-photos-grid">
                            @foreach($post->additional_photos as $index => $photo)
                                <div class="relative group" data-photo-index="{{ $index }}">
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Additional photo" class="w-full rounded-none border border-[#0f172a]">
                                    <button type="button" onclick="deletePhoto({{ $post->id }}, {{ $index }})" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-[#0f172a] p-2 rounded-none opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-600 font-bold mb-4"><span id="photo-count">{{ count($post->additional_photos) }}</span> photo(s) uploaded. Add more below:</p>
                    @endif
                    <div class="w-full border-2 border-dashed border-[#0f172a] rounded-none p-8 text-center transition-colors hover:border-indigo-500/50 cursor-pointer relative bg-gray-50">
                        <input type="file" name="additional_photos[]" id="additional_photos" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <svg class="mx-auto h-12 w-12 text-gray-600 font-bold" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-1 text-sm text-[#0f172a] font-bold">Add documentation/gallery images</p>
                        <p class="mt-1 text-xs text-gray-600 font-bold">Select multiple images (PNG, JPG up to 10MB each)</p>
                    </div>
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

    // Delete photo function
    function deletePhoto(postId, photoIndex) {
        if (!confirm('Are you sure you want to delete this photo?')) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                         document.querySelector('input[name="_token"]')?.value;

        fetch(`/dashboard/blogs/${postId}/photo/${photoIndex}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the photo element from DOM
                const photoElement = document.querySelector(`[data-photo-index="${photoIndex}"]`);
                if (photoElement) {
                    photoElement.remove();
                }

                // Update photo count
                const photoCount = document.getElementById('photo-count');
                if (photoCount) {
                    const currentCount = parseInt(photoCount.textContent);
                    const newCount = currentCount - 1;
                    photoCount.textContent = newCount;
                    
                    // Hide the grid if no photos left
                    if (newCount === 0) {
                        const grid = document.getElementById('existing-photos-grid');
                        if (grid && grid.parentElement) {
                            grid.parentElement.style.display = 'none';
                        }
                    }
                }

                // Show success message (optional - could add a toast notification)
                alert('Photo deleted successfully!');
            } else {
                alert('Failed to delete photo: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the photo');
        });
    }

    // Additional photos preview
    const additionalPhotosInput = document.getElementById('additional_photos');
    if (additionalPhotosInput) {
        additionalPhotosInput.addEventListener('change', function(e) {
            const files = e.target.files;
            const container = e.target.closest('.bg-white\\/50');
            
            // Remove existing preview if any
            let preview = container.querySelector('.photos-preview');
            if (preview) preview.remove();
            
            if (files.length > 0) {
                preview = document.createElement('div');
                preview.className = 'photos-preview mt-4 grid grid-cols-3 gap-2';
                
                Array.from(files).slice(0, 6).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'w-full h-20 object-cover rounded border border-[#0f172a]';
                            preview.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
                
                const fileCount = document.createElement('p');
                fileCount.className = 'col-span-3 text-xs text-green-400 mt-2';
                fileCount.textContent = `${files.length} file(s) selected`;
                preview.appendChild(fileCount);
                
                container.appendChild(preview);
            }
        });
    }
</script>
@endsection
