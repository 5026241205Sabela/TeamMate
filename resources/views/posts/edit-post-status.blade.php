@extends('layouts.app')

@section('title', 'Edit Post | TeamMate')

@section('content')
    @php
        $posterUrl = $post->posterUrl();
        $currentStatus = old('status', $post->post_status);
    @endphp

    <header class="page-header">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2160f5] hover:underline">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            <span>Back to My Posts</span>
        </a>
        <h1 class="mt-1.5">Edit Post</h1>
        <p>Update the recruitment status for your post.</p>
    </header>

    <section class="page-body">
        <div class="mx-auto max-w-3xl space-y-6">
            <x-form.alerts />

            <div class="card flex items-center gap-4 p-5">
                @if ($posterUrl)
                    <img
                        class="size-20 shrink-0 rounded-xl border border-slate-200 object-cover"
                        src="{{ $posterUrl }}"
                        alt="Poster {{ $post->title }}"
                    >
                @else
                    <div class="flex size-20 shrink-0 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400">
                        <svg class="size-6 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2.5" />
                            <circle cx="8.5" cy="9.5" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                        </svg>
                    </div>
                @endif

                <div class="min-w-0">
                    <span class="rounded-md bg-navy-50 px-2.5 py-0.5 text-xs font-semibold text-[#2160f5]">
                        {{ $post->category?->category_name ?? 'Uncategorized' }}
                    </span>
                    <h2 class="mt-1.5 truncate text-base font-bold text-navy-900">{{ $post->title }}</h2>
                    <p class="mt-0.5 font-mono text-xs text-slate-500 tabular-nums">
                        Created {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                    </p>
                </div>
            </div>

            <form
                class="card space-y-4 p-6"
                method="POST"
                action="{{ route('posts.update-status', $post->post_id) }}"
            >
                @csrf
                @method('PATCH')

                <h2 class="text-base font-bold text-navy-900">Post Status</h2>

                @php
                    $options = [
                        ['value' => 'active', 'title' => 'Still Looking', 'desc' => 'Your post remains visible and open for applications.'],
                        ['value' => 'closed', 'title' => 'Done Accepting', 'desc' => 'Stop receiving new applications while keeping the post visible.'],
                        ['value' => 'completed', 'title' => 'Found a TeamMate', 'desc' => 'Mark your team as complete. This post will be automatically deleted after 2 days.'],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach ($options as $opt)
                        @php
                            $isSelected = $currentStatus === $opt['value'];
                        @endphp
                        <label
                            data-status-option
                            class="flex cursor-pointer items-start gap-3.5 rounded-2xl border-2 p-4 transition {{ $isSelected ? 'border-[#2160f5] bg-navy-50/70' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                        >
                            <input
                                type="radio"
                                name="status"
                                value="{{ $opt['value'] }}"
                                @checked($isSelected)
                                @if ($loop->first) required @endif
                                class="mt-1 size-4 shrink-0 accent-[#2160f5]"
                            >
                            <div>
                                <div class="text-sm font-bold text-navy-900">{{ $opt['title'] }}</div>
                                <div class="mt-0.5 text-xs leading-relaxed text-slate-600">{{ $opt['desc'] }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('status')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('posts.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const statusOptions = document.querySelectorAll('[data-status-option]');

        statusOptions.forEach((option) => {
            option.querySelector('input')?.addEventListener('change', () => {
                statusOptions.forEach((item) => {
                    item.classList.remove('border-[#2160f5]', 'bg-navy-50/70');
                    item.classList.add('border-slate-200', 'bg-white');
                });
                option.classList.remove('border-slate-200', 'bg-white');
                option.classList.add('border-[#2160f5]', 'bg-navy-50/70');
            });
        });
    </script>
@endpush
