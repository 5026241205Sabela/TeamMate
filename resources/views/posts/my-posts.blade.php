@extends('layouts.app')

@section('title', 'Postingan Saya | TeamMate')

@section('content')
    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1>Postingan Saya</h1>
            <p>Kelola dan perbarui lowongan tim kompetisimu.</p>
        </div>

        <a href="{{ route('posts.create') }}" class="btn-primary w-full text-xs sm:w-fit">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Buat Postingan</span>
        </a>
    </header>

    <section class="page-body space-y-5">
        <x-form.alerts />

        @if ($posts->isEmpty())
            <div class="card flex flex-col items-center p-12 text-center">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-navy-50 text-brand ring-1 ring-navy-100">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="4" width="16" height="16" rx="2.5" />
                        <path stroke-linecap="round" d="M8 9h8M8 13h8M8 17h5" />
                    </svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-navy-900">Belum Ada Postingan</h2>
                <p class="mt-1 max-w-sm text-sm text-slate-600">Kamu belum membuat postingan kompetisi. Terbitkan satu untuk mulai mencari rekan tim.</p>
                <a href="{{ route('posts.create') }}" class="btn-primary mt-5">
                    Buat Postingan
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($posts as $post)
                    @php
                        $posterUrl = $post->posterUrl();
                    @endphp

                    <article class="card card-interactive flex flex-row items-start gap-3 p-4 sm:items-center sm:gap-5 sm:p-5">
                        @if ($posterUrl)
                            <a
                                href="{{ route('posts.show', $post->post_id) }}"
                                class="block aspect-[4/5] w-20 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-ink sm:w-24"
                            >
                                <img
                                    src="{{ $posterUrl }}"
                                    alt="Poster {{ $post->title }}"
                                    class="size-full object-contain"
                                    loading="lazy"
                                >
                            </a>
                        @else
                            <div class="flex aspect-[4/5] w-20 shrink-0 flex-col items-center justify-center gap-1 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400 sm:w-24">
                                <svg class="size-6 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2.5" />
                                    <circle cx="8.5" cy="9.5" r="1.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                                </svg>
                                <span class="text-[10px] font-semibold tracking-wide uppercase">Tanpa Poster</span>
                            </div>
                        @endif

                        <div class="flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md bg-navy-900 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                        {{ $post->category?->category_name ?? 'Tanpa Kategori' }}
                                    </span>
                                    <x-status-badge :status="$post->post_status" />
                                    <span class="font-mono text-xs font-semibold text-sky-700 tabular-nums">
                                        {{ $post->acceptedMembersCount() }} / {{ $post->neededMembers() }} slot terisi
                                    </span>
                                </div>

                                <h3 class="line-clamp-2 text-base font-bold text-navy-900">
                                    <a href="{{ route('posts.show', $post->post_id) }}" class="hover:text-brand">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <x-post-slots :post="$post" class="max-w-md pt-0.5" />

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1.5 font-mono tabular-nums">
                                        <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                                        </svg>
                                        {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                                    </span>

                                    @if ($post->post_status === 'completed' && $post->deletion_schedule)
                                        <span class="font-medium text-brand">
                                            Terhapus otomatis: {{ $post->deletion_schedule->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                <a href="{{ route('posts.show', $post->post_id) }}" class="btn text-xs">
                                    Lihat Detail
                                </a>

                                @if ($post->remainingSlots() > 0)
                                    <a href="{{ route('posts.edit', $post->post_id) }}" class="btn-primary text-xs">
                                        Edit
                                    </a>
                                @else
                                    <span
                                        class="btn text-xs bg-gray-300 text-gray-500 cursor-not-allowed opacity-70"
                                        aria-disabled="true"
                                        title="Postingan tidak dapat diedit karena kuota anggota sudah penuh."
                                    >
                                        Edit
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
