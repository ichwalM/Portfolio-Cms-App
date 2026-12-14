@extends('layouts.dashboard')

@section('header', 'Overview')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between brutal-container p-6 bg-[#2563eb] border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
        <div>
            <p class="text-sm font-bold text-white uppercase tracking-widest">Welcome back, <span class="bg-[#0f172a] text-white px-2 py-0.5">{{ auth()->user()->name }}</span></p>
            <p class="mt-2 text-xs font-bold text-white uppercase">Manage content, traffic, and API access in one place.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dashboard.projects.create') }}" class="dash-btn bg-[#0f172a] text-white border-[#0f172a] hover:bg-[#1e293b]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Project
            </a>
            <a href="{{ route('dashboard.posts.create') }}" class="dash-btn bg-white text-[#0f172a] border-[#0f172a] hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Post
            </a>
            <a href="{{ route('dashboard.contacts.index') }}" class="dash-btn bg-white text-[#0f172a] border-[#0f172a] hover:bg-gray-50 relative">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v6a2 2 0 002 2z" />
                </svg>
                Inbox
                @if(($stats['contact_unread'] ?? 0) > 0)
                    <span class="absolute -top-2 -right-2 inline-flex items-center justify-center w-5 h-5 rounded-none bg-[#0f172a] text-[10px] font-bold text-white border-2 border-white">
                        {{ $stats['contact_unread'] }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="dash-panel p-5 bg-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="flex items-center justify-between border-b-2 border-[#0f172a] pb-2 mb-3">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0f172a]">Projects</p>
                <span class="dash-pill bg-gray-100 border-[#0f172a] text-[#0f172a]">Total</span>
            </div>
            <p class="mt-3 text-4xl font-bold text-[#2563eb]">{{ $stats['projects'] }}</p>
        </div>
        <div class="dash-panel p-5 bg-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="flex items-center justify-between border-b-2 border-[#0f172a] pb-2 mb-3">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0f172a]">Posts</p>
                <span class="dash-pill bg-gray-100 border-[#0f172a] text-[#0f172a]">Total</span>
            </div>
            <p class="mt-3 text-4xl font-bold text-[#2563eb]">{{ $stats['posts'] }}</p>
        </div>
        <div class="dash-panel p-5 bg-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="flex items-center justify-between border-b-2 border-[#0f172a] pb-2 mb-3">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0f172a]">Skills</p>
                <span class="dash-pill bg-gray-100 border-[#0f172a] text-[#0f172a]">Total</span>
            </div>
            <p class="mt-3 text-4xl font-bold text-[#2563eb]">{{ $stats['skills'] }}</p>
        </div>
        <div class="dash-panel p-5 bg-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="flex items-center justify-between border-b-2 border-[#0f172a] pb-2 mb-3">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0f172a]">Experience</p>
                <span class="dash-pill bg-gray-100 border-[#0f172a] text-[#0f172a]">Total</span>
            </div>
            <p class="mt-3 text-4xl font-bold text-[#2563eb]">{{ $stats['experiences'] }}</p>
        </div>
        <div class="dash-panel p-5 bg-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="flex items-center justify-between border-b-2 border-[#0f172a] pb-2 mb-3">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0f172a]">Visits</p>
                <span class="dash-pill bg-[#2563eb] text-white border-[#0f172a]">Unique</span>
            </div>
            <p class="mt-3 text-4xl font-bold text-[#2563eb]">{{ $stats['visits'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="dash-panel lg:col-span-2 border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="dash-panel-header bg-white border-b-2 border-[#0f172a]">
                <div>
                    <h3 class="text-base font-bold text-[#0f172a] uppercase">Traffic</h3>
                    <p class="mt-1 text-xs font-bold text-gray-500 uppercase">Unique visits per day (last 14 days)</p>
                </div>
                <span class="dash-pill bg-gray-100 text-[#0f172a] border-[#0f172a]">{{ $visitSeries->sum('count') }} in range</span>
            </div>
            <div class="dash-panel-body bg-white">
                @php($max = max(1, (int) $visitSeries->max('count')))
                <div class="flex h-40 items-end gap-2 border-b-[4px] border-l-[4px] border-[#0f172a] p-2">
                    @foreach($visitSeries as $point)
                        @php($pct = (int) round(($point['count'] / $max) * 100))
                        <div class="flex-1 flex flex-col items-center group">
                            <div class="h-28 w-full relative flex items-end justify-center">
                                <div class="w-full bg-[#2563eb] border-2 border-[#0f172a] transition-all group-hover:bg-[#1d4ed8]" style="height: {{ max(5, $pct) }}%"></div>
                            </div>
                            <div class="mt-2 text-[10px] font-bold text-[#0f172a] uppercase rotate-45 transform origin-left whitespace-nowrap">
                                {{ $point['label'] }} ({{ $point['count'] }})
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8 flex items-start gap-2 border-2 border-[#0f172a] bg-blue-50 px-4 py-3 text-xs font-bold text-[#0f172a] uppercase">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#2563eb]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p>Chart counts unique IPs per day. Visits with a missing IP are ignored in the unique count.</p>
                </div>
            </div>
        </div>

        <div class="dash-panel border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="dash-panel-header bg-white border-b-2 border-[#0f172a]">
                <div>
                    <h3 class="text-base font-bold text-[#0f172a] uppercase">Inbox</h3>
                    <p class="mt-1 text-xs font-bold text-gray-500 uppercase">Latest contact messages</p>
                </div>
                @if(($stats['contact_unread'] ?? 0) > 0)
                    <span class="dash-pill bg-[#2563eb] text-white border-[#0f172a]">{{ $stats['contact_unread'] }} unread</span>
                @else
                    <span class="dash-pill bg-gray-100 text-[#0f172a] border-[#0f172a]">All read</span>
                @endif
            </div>
            <div class="dash-panel-body bg-white">
                <div class="space-y-3">
                    @forelse($latestMessages as $msg)
                        @php($pillBg = $msg->status === 'replied' ? 'bg-green-100' : ($msg->status === 'unread' ? 'bg-[#2563eb] text-white' : 'bg-gray-100'))
                        <div class="border-2 border-[#0f172a] bg-white px-4 py-3 hover:bg-gray-50 transition-colors shadow-[2px_2px_0px_#0f172a]">
                            <div class="flex items-center justify-between gap-3 border-b-2 border-[#0f172a] pb-2 mb-2">
                                <p class="truncate text-sm font-bold text-[#0f172a] uppercase">{{ $msg->subject ?: 'No subject' }}</p>
                                <span class="dash-pill {{ $pillBg }} border-[#0f172a]">{{ ucfirst($msg->status) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-xs font-bold text-[#0f172a]">
                                <span class="truncate">{{ $msg->name }} · {{ $msg->email }}</span>
                                <span class="shrink-0 bg-[#0f172a] text-white px-1">{{ $msg->created_at->format('d M') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="border-2 border-dashed border-[#0f172a] bg-gray-50 px-4 py-8 text-center text-sm font-bold text-[#0f172a] uppercase">
                            No messages yet.
                        </div>
                    @endforelse
                </div>
                <a href="{{ route('dashboard.contacts.index') }}" class="mt-4 inline-flex text-sm font-bold text-[#2563eb] uppercase border-b-2 border-transparent hover:border-[#2563eb]">
                    Open inbox
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="dash-panel border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="dash-panel-header bg-white border-b-2 border-[#0f172a]">
                <div>
                    <h3 class="text-base font-bold text-[#0f172a] uppercase">Recent Projects</h3>
                    <p class="mt-1 text-xs font-bold text-gray-500 uppercase">Latest updates</p>
                </div>
                <a href="{{ route('dashboard.projects.index') }}" class="text-sm font-bold text-[#2563eb] uppercase hover:underline">View all</a>
            </div>
            <div class="dash-panel-body bg-white">
                <div class="space-y-3">
                    @forelse($latestProjects as $project)
                        <a href="{{ route('dashboard.projects.edit', $project) }}" class="group block border-2 border-[#0f172a] bg-white px-4 py-3 hover:border-[#2563eb] hover:translate-x-1 transition-all shadow-[2px_2px_0px_#0f172a]">
                            <div class="flex items-center justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-[#0f172a] group-hover:text-[#2563eb] uppercase">{{ $project->title }}</p>
                                    <p class="mt-1 text-xs font-bold text-[#0f172a]">
                                        <span class="bg-[#0f172a] text-white px-1">{{ $project->published_at ? 'Published' : 'Draft' }}</span> · {{ $project->created_at->format('d M') }}
                                    </p>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-[#0f172a] transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    @empty
                        <div class="border-2 border-dashed border-[#0f172a] bg-gray-50 px-4 py-8 text-center text-sm font-bold text-[#0f172a] uppercase">
                            No projects yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dash-panel border-[#0f172a] shadow-[4px_4px_0px_#0f172a]">
            <div class="dash-panel-header bg-white border-b-2 border-[#0f172a]">
                <div>
                    <h3 class="text-base font-bold text-[#0f172a] uppercase">Recent Posts</h3>
                    <p class="mt-1 text-xs font-bold text-gray-500 uppercase">Drafts and published</p>
                </div>
                <a href="{{ route('dashboard.posts.index') }}" class="text-sm font-bold text-[#2563eb] uppercase hover:underline">View all</a>
            </div>
            <div class="dash-panel-body bg-white">
                <div class="space-y-3">
                    @forelse($latestPosts as $blog)
                        <a href="{{ route('dashboard.posts.edit', $blog) }}" class="group block border-2 border-[#0f172a] bg-white px-4 py-3 hover:border-[#2563eb] hover:translate-x-1 transition-all shadow-[2px_2px_0px_#0f172a]">
                            <div class="flex items-center justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-[#0f172a] group-hover:text-[#2563eb] uppercase">{{ $blog->title }}</p>
                                    <p class="mt-1 text-xs font-bold text-[#0f172a]">
                                        <span class="bg-[#0f172a] text-white px-1">{{ $blog->published_at ? 'Published' : 'Draft' }}</span> · {{ $blog->created_at->format('d M') }}
                                    </p>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-[#0f172a] transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    @empty
                        <div class="border-2 border-dashed border-[#0f172a] bg-gray-50 px-4 py-8 text-center text-sm font-bold text-[#0f172a] uppercase">
                            No posts yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dash-panel border-[#0f172a] shadow-[4px_4px_0px_#0f172a]" x-data="{ copied: false }">
            <div class="dash-panel-header bg-[#0f172a]">
                <div>
                    <h3 class="text-base font-bold text-white uppercase">API Key</h3>
                    <p class="mt-1 text-xs font-bold text-gray-400 uppercase">Used for /api/v1 endpoints</p>
                </div>
                <form action="{{ route('dashboard.generate-key') }}" method="POST">
                    @csrf
                    <button type="submit" class="dash-btn bg-[#2563eb] text-white border-2 border-white shadow-[2px_2px_0px_white] hover:shadow-[1px_1px_0px_white] hover:bg-[#1d4ed8]">
                        {{ auth()->user()->api_key ? 'Regenerate' : 'Generate' }}
                    </button>
                </form>
            </div>
            <div class="dash-panel-body bg-white space-y-4">
                <div class="border-[4px] border-[#0f172a] bg-gray-50 p-4">
                    <div class="flex items-start gap-3">
                        <code class="min-w-0 flex-1 break-all font-mono text-sm font-bold text-[#0f172a]">
                            {{ auth()->user()->api_key ?? 'No API Key generated yet' }}
                        </code>
                        @if(auth()->user()->api_key)
                            <button
                                type="button"
                                class="dash-btn px-3 py-2 bg-[#0f172a] text-white border-[#0f172a] shadow-[2px_2px_0px_#0f172a]"
                                title="Copy"
                                @click="navigator.clipboard.writeText('{{ auth()->user()->api_key }}'); copied = true; setTimeout(() => copied = false, 1200);"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                            </button>
                        @endif
                    </div>
                    <div x-show="copied" x-transition.opacity class="mt-2 text-xs font-bold text-white bg-green-500 inline-block px-2 py-1 uppercase border-2 border-green-700">Copied to clipboard</div>
                </div>
                <div class="border-2 border-[#0f172a] bg-gray-100 p-4 text-xs font-bold text-[#0f172a] uppercase">
                    Send it via <span class="bg-[#0f172a] text-white px-1 font-mono">X-API-KEY</span> header or <span class="bg-[#0f172a] text-white px-1 font-mono">api_key</span> query parameter.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
