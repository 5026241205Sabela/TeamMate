@props(['status'])

@php
    [$label, $tone, $dot] = match ($status) {
        'active' => ['Masih Mencari', 'bg-emerald-50 text-emerald-800 ring-emerald-200', 'bg-emerald-500'],
        'closed' => ['Pendaftaran Ditutup', 'bg-amber-50 text-amber-800 ring-amber-200', 'bg-amber-500'],
        'completed' => ['Tim Terbentuk', 'bg-sky-50 text-sky-900 ring-sky-200', 'bg-brand'],
        default => [ucfirst($status), 'bg-slate-100 text-slate-700 ring-slate-200', 'bg-slate-500'],
    };
@endphp

<span {{ $attributes->class("inline-flex w-fit items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold ring-1 {$tone}") }}>
    <span class="size-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $label }}
</span>
