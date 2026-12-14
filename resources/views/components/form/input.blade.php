@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
@endphp

<div>
    <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-navy-900">{{ $label }}</label>

    <div class="relative">
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if (! in_array($type, ['password', 'file']))
                value="{{ old($name) }}"
            @endif
            @if ($hasError)
                aria-invalid="true"
                aria-describedby="{{ $inputId }}-error"
            @endif
            {{ $attributes->class([
                'form-input',
                'form-input-error' => $hasError,
                'form-file' => $type === 'file',
                'pr-12' => $type === 'password',
            ]) }}
        >

        @if ($type === 'password')
            <button
                type="button"
                data-password-toggle
                aria-controls="{{ $inputId }}"
                aria-pressed="false"
                aria-label="Tampilkan kata sandi"
                title="Tampilkan kata sandi"
                class="absolute inset-y-1 right-1 inline-flex w-9 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-navy-900"
            >
                <svg data-eye-show class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <svg data-eye-hide class="hidden size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58A3 3 0 0 0 13.42 13.42M9.88 5.09A9.77 9.77 0 0 1 12 4.88c6 0 9.75 7.12 9.75 7.12a17.6 17.6 0 0 1-3.16 4.19M6.53 6.53A17.7 17.7 0 0 0 2.25 12s3.75 7.12 9.75 7.12c1.61 0 3.1-.41 4.43-1.1" />
                </svg>
            </button>
        @endif
    </div>

    @isset($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endisset

    @error($name)
        <p id="{{ $inputId }}-error" role="alert" class="mt-1.5 flex items-start gap-1 text-xs font-medium text-red-600">
            <svg class="mt-0.5 size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>

