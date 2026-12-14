@props(['status'])
@php
    $styles = match($status) {
        'published' => 'bg-emerald-300',
        'scheduled' => 'bg-amber-300',
        default => 'bg-slate-200',
    };
@endphp
<span {{ $attributes->class("inline-flex border-2 border-[#0f172a] px-2.5 py-1 text-[10px] font-black uppercase tracking-widest shadow-[2px_2px_0_#0f172a] $styles") }}>{{ $status }}</span>
