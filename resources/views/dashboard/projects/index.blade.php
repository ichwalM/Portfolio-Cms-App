@extends('layouts.dashboard')

@section('header', 'My Projects')

@section('content')
<div class="space-y-6">
    <!-- Page Header and Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-[#0f172a] font-bold">Manage your portfolio projects based on your skills and experience.</p>
        <a href="{{ route('dashboard.projects.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0f172a] hover:bg-[#1e293b] text-[#0f172a] font-bold uppercase transition-all border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] text-sm font-medium rounded-none transition-all ">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Project
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-none bg-green-500/10 border border-green-500/20 text-green-400 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Projects Table -->
    <div class="bg-white border-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#0f172a] font-bold">
                <thead class="bg-gray-100 text-xs uppercase font-medium text-[#0f172a] font-bold">
                    <tr>
                        <th class="px-6 py-4">Project</th>
                        <th class="px-6 py-4">Tech Stack</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0f172a] divide-y-2 border-t-2 border-[#0f172a]">
                    @forelse($projects as $project)
                        <tr class="hover:bg-gray-100 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-12 w-16 flex-shrink-0 mr-4 rounded-none overflow-hidden bg-white border-2 border-[#0f172a]">
                                        @if($project->thumbnail)
                                            <img class="h-full w-full object-cover" src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-gray-500 font-bold">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-[#0f172a]">{{ $project->title }}</div>
                                        <div class="text-xs text-gray-600 font-bold mt-0.5 truncate max-w-xs">{{ $project->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach((is_array($project->tech_stack) ? $project->tech_stack : json_decode($project->tech_stack, true)) ?? [] as $tech)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#2563eb] text-white border border-[#0f172a] border-2 shadow-[2px_2px_0px_#0f172a]">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($project->published_at)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-[#0f172a] border-2 shadow-[2px_2px_0px_#0f172a]">
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-500/10 text-[#0f172a] font-bold border border-[#0f172a] border-2 shadow-[2px_2px_0px_#0f172a]">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('dashboard.projects.edit', $project->id) }}" class="inline-flex items-center text-[#0f172a] font-bold hover:text-[#0f172a] transition-colors p-1" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('dashboard.projects.destroy', $project->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center text-[#0f172a] font-bold hover:text-red-400 transition-colors p-1" title="Delete">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-600 font-bold">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 mb-4 text-gray-500 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <p class="text-base font-medium text-[#0f172a] font-bold">No projects found</p>
                                    <p class="text-sm mt-1">Get started by creating your first project.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($projects->hasPages())
            <div class="px-6 py-4 border-t border-[#0f172a] bg-gray-100">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
