<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $appName = config('app.name', 'Portfolio CMS');
        $pageTitle = trim($__env->yieldContent('title'));
        $headerTitle = trim($__env->yieldContent('header', 'Dashboard'));
        $fullTitle = $pageTitle !== ''
            ? $pageTitle . ' | ' . $appName
            : $headerTitle . ' | ' . $appName;
    @endphp

    <title>{{ $fullTitle }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false, submitting: false }" class="antialiased selection:bg-[#2563eb] selection:text-white" @keydown.escape.window="sidebarOpen = false" @submit.capture="submitting = true">

    <div x-cloak x-show="submitting" x-transition.opacity class="fixed inset-x-0 top-0 z-[200] h-1 overflow-hidden bg-blue-100" role="status" aria-live="polite" aria-label="Saving changes">
        <div class="h-full w-1/3 animate-pulse bg-[#2563eb]"></div>
    </div>

    <div class="min-h-screen flex overflow-hidden">
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm md:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r-[4px] border-[#0f172a] transition-transform duration-300 transform md:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            id="sidebar"
            aria-label="Sidebar"
        >
            <div class="h-full flex flex-col">
                <!-- Logo -->
                <div class="h-16 flex items-center px-6 border-b-[4px] border-[#0f172a] bg-[#ffffff]">
                    <span class="text-2xl font-black text-[#0f172a] uppercase tracking-widest">
                        {{ $appName }}
                    </span>
                </div>

                <!-- Nav -->
                <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto" @click="if (window.innerWidth < 768) sidebarOpen = false">
                    <p class="px-2 text-xs font-bold text-[#0f172a] uppercase tracking-widest mb-4">Content</p>
                    
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('dashboard.profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.profile.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile
                    </a>

                    <a href="{{ route('dashboard.about.edit') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.about.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        About
                    </a>

                    <a href="{{ route('dashboard.projects.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.projects.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Projects
                    </a>

                    <a href="{{ route('dashboard.skills.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.skills.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Skills
                    </a>

                    <a href="{{ route('dashboard.experiences.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.experiences.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Experience
                    </a>

                    <a href="{{ route('dashboard.posts.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.posts.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        Posts
                    </a>

                    <a href="{{ route('dashboard.certificates.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.certificates.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 20h10a2 2 0 002-2V6a2 2 0 00-2-2h-4.172a2 2 0 01-1.414-.586l-.828-.828A2 2 0 009.172 2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Certificates
                    </a>

                    <a href="{{ route('dashboard.wall-apps.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.wall-apps.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                        Wall Apps
                    </a>

                    <a href="{{ route('dashboard.contacts.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase transition-all duration-200 border-2 {{ request()->routeIs('dashboard.contacts.*') ? 'bg-[#2563eb] text-white border-[#0f172a] shadow-[4px_4px_0px_#0f172a]' : 'bg-white text-[#0f172a] border-transparent hover:border-[#0f172a] hover:shadow-[4px_4px_0px_#0f172a] hover:-translate-y-0.5 hover:-translate-x-0.5' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                        Contact Messages
                    </a>
                </nav>

                <!-- User Profile -->
                <div class="border-t-[4px] border-[#0f172a] p-4 bg-white">
                    <div class="flex items-center justify-between px-2 py-2 group">
                        <div class="flex items-center overflow-hidden">
                            <div class="w-10 h-10 border-2 border-[#0f172a] bg-[#2563eb] flex-shrink-0 flex items-center justify-center text-sm font-bold text-white shadow-[2px_2px_0px_#0f172a]">
                                {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="ml-3 truncate">
                                <p class="text-sm font-bold text-[#0f172a] uppercase truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs font-bold text-[#0f172a] uppercase tracking-widest mt-0.5">Admin</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-[#0f172a] hover:bg-[#2563eb] hover:text-white border-2 border-transparent hover:border-[#0f172a] hover:shadow-[2px_2px_0px_#0f172a] transition-all p-2 flex-shrink-0" title="Log Out">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col md:pl-64 h-screen">
            <!-- Topbar -->
            <header class="h-16 flex items-center justify-between px-6 bg-white border-b-[4px] border-[#0f172a] sticky top-0 z-40">
                <div class="flex items-center">
                    <button class="md:hidden text-[#0f172a] mr-4 border-2 border-[#0f172a] p-1 hover:bg-[#2563eb] hover:text-white hover:shadow-[2px_2px_0px_#0f172a] transition-all" @click="sidebarOpen = true" :aria-expanded="sidebarOpen.toString()" aria-controls="sidebar">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    <h1 class="text-xl font-bold text-[#0f172a] uppercase tracking-widest">
                        @yield('header', 'Dashboard')
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard.profile.edit') }}" class="p-2 text-[#0f172a] border-2 border-transparent hover:border-[#0f172a] hover:bg-[#2563eb] hover:text-white hover:shadow-[2px_2px_0px_#0f172a] transition-all" title="Profile">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-transparent p-6 relative">
                 <div class="relative z-10">
                     @yield('content')
                 </div>
            </main>
        </div>
    </div>

</body>
</html>
