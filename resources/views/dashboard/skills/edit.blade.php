@extends('layouts.dashboard')

@section('header', 'Edit Skill')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center">
        <a href="{{ route('dashboard.skills.index') }}" class="text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors mr-4 flex items-center">
             <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
             Back to Skills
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

    <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] p-8">
        <form action="{{ route('dashboard.skills.update', $skill->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Skill Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $skill->name) }}" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors" placeholder="e.g. Laravel">
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Category</label>
                <select name="category" id="category" class="w-full bg-white border-2 border-[#0f172a] px-4 py-3 text-[#0f172a] font-bold focus:outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] shadow-[2px_2px_0px_#0f172a] transition-colors">
                    <option value="" disabled>Select a category</option>
                    @foreach(['Frontend', 'Backend', 'DevOps', 'Tools', 'Design', 'Other'] as $cat)
                         <option value="{{ $cat }}" {{ old('category', $skill->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Proficiency -->
            <div>
                <label for="proficiency" class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Proficiency (0-100%)</label>
                <input type="range" name="proficiency" id="proficiency" value="{{ old('proficiency', $skill->proficiency) }}" min="0" max="100" class="w-full h-2 bg-slate-800 rounded-none appearance-none cursor-pointer accent-indigo-500">
                <div class="flex justify-between text-xs text-gray-600 font-bold mt-2">
                    <span>Beginner</span>
                    <span id="proficiency-value" class="text-[#0f172a] font-medium">{{ old('proficiency', $skill->proficiency) }}%</span>
                    <span>Expert</span>
                </div>
            </div>

            <!-- Icon -->
            <div>
                 <label class="block text-sm font-medium text-[#0f172a] font-bold mb-2">Icon (Optional)</label>
                 @if($skill->icon)
                    <div class="mb-3 flex items-center">
                        <img src="{{ asset('storage/' . $skill->icon) }}" class="w-10 h-10 object-contain mr-3">
                        <span class="text-xs text-gray-600 font-bold">Current Icon</span>
                    </div>
                 @endif
                <input type="file" name="icon" class="block w-full text-sm text-[#0f172a] font-bold file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-500/10 file:text-indigo-400 hover:file:bg-indigo-500/20 transition-all cursor-pointer">
            </div>

            <!-- Submit -->
            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-[#0f172a] font-medium py-3 px-8 rounded-none  transition-all transform hover:scale-105">
                    Update Skill
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const slider = document.getElementById('proficiency');
    const display = document.getElementById('proficiency-value');
    slider.addEventListener('input', function() {
        display.textContent = this.value + '%';
    });
</script>
@endsection
