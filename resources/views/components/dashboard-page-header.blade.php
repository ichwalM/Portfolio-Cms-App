@props(['eyebrow' => null, 'title', 'description' => null])
<header class="flex flex-col gap-5 border-b-4 border-[#0f172a] pb-6 md:flex-row md:items-end md:justify-between">
    <div>
        @if($eyebrow)<p class="mb-2 text-xs font-black uppercase tracking-[0.2em] text-[#2563eb]">{{ $eyebrow }}</p>@endif
        <h2 class="text-3xl font-black tracking-tight text-[#0f172a] md:text-5xl">{{ $title }}</h2>
        @if($description)<p class="mt-3 max-w-2xl font-semibold text-slate-600">{{ $description }}</p>@endif
    </div>
    @if(trim($slot) !== '')<div class="flex flex-wrap gap-3">{{ $slot }}</div>@endif
</header>
