
@props([
    'account' => null,
    'size' => 'md',
    'tone' => 'emerald',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'size-8 text-xs',
        'lg' => 'size-14 text-base',
        'xl' => 'size-24 text-2xl',
        'profile' => 'aspect-square text-3xl',
        default => 'size-10 text-xs',
    };

    // Responsive size khusus foto profil utama
    $sizeStyle = $size === 'profile'
        ? 'width: clamp(5.5rem, 10vw, 7.5rem); height: clamp(5.5rem, 10vw, 7.5rem);'
        : null;

    $toneClasses = match ($tone) {
        'blue' => 'bg-[#2160f5] text-white',
        'slate' => 'bg-slate-600 text-white',
        default => 'bg-[#079b72] text-white',
    };

    $photoUrl = $account?->profilePhotoUrl();
    $name = $account?->full_name ?? 'TeamMate Student';
    $initials = $account?->initials() ?? 'TM';
@endphp

@if ($photoUrl)
    <img
        src="{{ $photoUrl }}"
        alt="Foto profil {{ $name }}"
        @if ($sizeStyle)
            style="{{ $sizeStyle }}"
        @endif
        {{ $attributes->class("{$sizeClasses} shrink-0 rounded-full object-cover ring-1 ring-slate-200/80") }}
        loading="lazy"
    >
@else
    <span
        @if ($sizeStyle)
            style="{{ $sizeStyle }}"
        @endif
        {{ $attributes->class("flex {$sizeClasses} {$toneClasses} shrink-0 items-center justify-center rounded-full font-bold select-none") }}
        aria-hidden="true"
    >
        {{ $initials }}
    </span>
@endif
