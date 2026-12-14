@props([
    'name',
    'label',
    'type' => 'text',
])

@php
    $hasError = $errors->has($name);
@endphp

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-navy-900">{{ $label }}</label>

    <div class="relative">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if (! in_array($type, ['password', 'file']))
                value="{{ old($name) }}"
            @endif
            @if ($hasError)
                aria-invalid="true"
                aria-describedby="{{ $name }}-error"
            @endif
            {{ $attributes->class([
                'form-input',
                'form-input-error' => $hasError,
                'form-file' => $type === 'file',
                'pr-24' => $type === 'password',
            ]) }}
        >

        @if ($type === 'password')
            <button type="button" data-password-toggle aria-controls="{{ $name }}" aria-pressed="false" class="absolute inset-y-1 right-1 cursor-pointer rounded-lg px-2.5 text-xs font-semibold text-brand hover:bg-navy-50">Lihat</button>
        @endif
    </div>

    @isset($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endisset

    @error($name)
        <p id="{{ $name }}-error" role="alert" class="mt-1.5 flex items-start gap-1 text-xs font-medium text-red-600">
            <svg class="mt-0.5 size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>

