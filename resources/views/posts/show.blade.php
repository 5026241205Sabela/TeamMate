
@extends('layouts.app')

@section('title', $post->title.' | TeamMate')

@section('content')
    @php
        $categoryName = $post->category?->category_name ?? 'Tanpa Kategori';
        $authorName = $post->account?->full_name ?? 'Mahasiswa TeamMate';
        $universityName = $post->account?->university ?? 'Perguruan Tinggi';
        $posterUrl = $post->posterUrl();
        $authorProfileUrl = $post->account ? route('profiles.show', $post->account->account_id) : null;
    @endphp

    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ $isOwner ? route('posts.index') : route('home') }}" class="back-link">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                <span>{{ $isOwner ? 'Kembali ke Postingan Saya' : 'Kembali ke Beranda' }}</span>
            </a>
            <h1 class="break-words">{{ $post->title }}</h1>
            <p class="mt-0.5 text-left flex flex-wrap items-center gap-2">
                <span class="rounded-md bg-navy-50 px-2 py-0.5 text-xs font-semibold text-navy-900">{{ $categoryName }}</span>
                <span>
                    Diposting oleh
                    @if ($authorProfileUrl)
                        <a href="{{ $authorProfileUrl }}" class="font-semibold text-navy-900 hover:text-brand hover:underline">{{ $authorName }}</a>
                    @else
                        <strong class="font-semibold text-navy-900">{{ $authorName }}</strong>
                    @endif
                    ({{ $universityName }})
                </span>
            </p>
        </div>

        <x-status-badge :status="$post->post_status" class="shrink-0" />
    </header>

    <div class="page-body space-y-6">
        <x-form.alerts />

        @if ($post->post_status === 'completed' && $post->deletion_schedule)
            <div role="status" class="flex items-start gap-2.5 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-3.5 text-sm text-navy-900">
                <svg class="mt-0.5 size-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                </svg>
                <span>
                    Status postingan adalah <strong>Tim Terbentuk</strong>. Postingan ini dijadwalkan terhapus otomatis pada
                    <strong class="font-mono">{{ $post->deletion_schedule->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong>.
                </span>
            </div>
        @endif

        <article class="card overflow-hidden p-0 lg:grid lg:grid-cols-[minmax(0,1.08fr)_minmax(0,1fr)] lg:items-stretch">
            {{-- Left: IG-style Poster Stage --}}
            @if ($posterUrl)
                <div class="group relative flex items-center justify-center bg-ink lg:min-h-[36rem] lg:border-r lg:border-slate-200">
                    <img
                        src="{{ $posterUrl }}"
                        alt="Poster {{ $post->title }}"
                        class="max-h-[32rem] w-full object-contain lg:h-full lg:max-h-[42rem]"
                    >
                    <a
                        href="{{ $posterUrl }}"
                        target="_blank"
                        rel="noopener"
                        aria-label="Lihat poster ukuran penuh"
                        class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-lg bg-ink/80 px-2.5 py-1.5 text-xs font-semibold text-white ring-1 ring-white/15 backdrop-blur-xs transition hover:bg-ink"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                        </svg>
                        <span>Poster Penuh</span>
                    </a>
                </div>
            @else
                <div class="flex min-h-[18rem] flex-col items-center justify-center gap-3 border-b border-slate-200 bg-slate-100/80 p-8 text-center text-slate-400 lg:min-h-[36rem] lg:border-r lg:border-b-0">
                    <svg class="size-10 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                    </svg>
                    <span class="text-xs font-semibold tracking-wider uppercase">{{ $categoryName }} &middot; Poster tidak tersedia di perangkat ini</span>
                </div>
            @endif

            {{-- Right: Structured Details Panel --}}
            <div class="flex min-w-0 flex-col bg-white lg:max-h-[42rem]">
                {{-- Top Author Header Bar --}}
                <div class="flex items-center justify-between gap-3 border-b border-slate-200/80 px-5 py-4 sm:px-6">
                    @if ($authorProfileUrl)
                        <a
                            href="{{ $authorProfileUrl }}"
                            class="group flex min-w-0 items-center gap-3 rounded-xl transition focus-visible:outline-2 focus-visible:outline-brand"
                        >
                            <x-avatar :account="$post->account" size="md" class="transition group-hover:ring-2 group-hover:ring-brand" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-navy-900 transition group-hover:text-brand">{{ $authorName }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $universityName }}</p>
                            </div>
                        </a>
                    @else
                        <div class="flex min-w-0 items-center gap-3">
                            <x-avatar :account="$post->account" size="md" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-navy-900">{{ $authorName }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $universityName }}</p>
                            </div>
                        </div>
                    @endif

                    <span class="shrink-0 rounded-md bg-navy-50 px-2.5 py-1 text-xs font-semibold text-brand">
                        {{ $categoryName }}
                    </span>
                </div>

                {{-- Middle Scrollable Post Body --}}
                <div class="flex-1 space-y-5 overflow-y-auto px-5 py-5 sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-navy-900">{{ $post->title }}</h2>
                        <p class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ trim($post->description ?: 'Tidak ada deskripsi tambahan.') }}</p>
                    </div>

                    {{-- Live Team Quota & Slot Progress --}}
                    <div class="rounded-xl border border-slate-200/90 bg-page p-4">
                        <x-post-slots :post="$post" show-header />
                    </div>

                    <div class="rounded-xl border border-slate-200/90 bg-navy-50/50 p-4">
                        <div class="flex items-center gap-2 text-navy-900">
                            <svg class="size-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                            </svg>
                            <h3 class="text-xs font-bold tracking-wider uppercase">Kriteria Calon Anggota Tim</h3>
                        </div>

                        @php($criteriaTags = $post->criteriaTags())
                        @if ($criteriaTags !== [])
                            <div class="mt-2.5 flex flex-wrap gap-1.5">
                                @foreach ($criteriaTags as $tag)
                                    <span class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-navy-800">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ trim($post->member_criteria ?: 'Terbuka untuk mahasiswa berkomitmen dari berbagai jurusan.') }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5 font-medium">
                            <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <span>Tanggal Dibuat</span>
                        </span>
                        <time class="font-mono font-semibold text-navy-900 tabular-nums">
                            {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                        </time>
                    </div>
                </div>

                {{-- Bottom Pinned Action Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-2.5 border-t border-slate-200/80 bg-slate-50/70 px-5 py-4 sm:px-6">
                    @if ($isOwner)
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('join-requests.index', ['post_id' => $post->post_id]) }}" class="btn-secondary text-xs">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6M16 11h6" />
                                </svg>
                                <span>Permintaan ({{ $post->join_requests_count }})</span>
                            </a>
                            <a href="{{ route('posts.edit', $post->post_id) }}" class="btn-primary text-xs">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                                <span>Ubah Status</span>
                            </a>
                        </div>

                        <button type="button" data-open-delete-dialog class="btn-danger text-xs">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14" />
                            </svg>
                            <span>Hapus</span>
                        </button>
                    @else
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($existingRequest && $existingRequest->request_status === 'declined')
                                @if ($post->post_status === 'active' && $post->remainingSlots() > 0)
                                    <a href="{{ route('join-requests.create', $post->post_id) }}" class="btn-success text-xs">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                                        </svg>
                                        <span>Ajukan Kembali</span>
                                    </a>
                                @else
                                    <span class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-500">
                                        Pendaftaran Ditutup
                                    </span>
                                @endif

                            @elseif ($existingRequest)
                                <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700">
                                    <svg class="size-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                                    </svg>
                                    <span>Permintaan Terkirim ({{ ['pending' => 'Menunggu', 'accepted' => 'Diterima'][$existingRequest->request_status] ?? $existingRequest->request_status }})</span>
                                </span>

                            @elseif ($post->post_status === 'active' && $post->remainingSlots() > 0)
                                <a href="{{ route('join-requests.create', $post->post_id) }}" class="btn-success text-xs">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                                    </svg>
                                    <span>Gabung</span>
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-500">
                                    {{ $post->remainingSlots() <= 0 ? 'Kuota Penuh' : 'Pendaftaran Ditutup' }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('reports.create', $post->post_id) }}" class="btn-danger text-xs">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7" />
                            </svg>
                            <span>Laporkan</span>
                        </a>
                    @endif
                </div>
            </div>
        </article>
    </div>

    @if ($isOwner)
        <dialog id="delete-post-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl backdrop:bg-navy-900/50">
            <h2 class="text-lg font-bold text-navy-900">Hapus Postingan?</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Postingan <strong>{{ $post->title }}</strong> beserta seluruh permintaan bergabung dan laporannya akan dihapus permanen.
            </p>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-close-delete-dialog class="btn-secondary">
                    Batal
                </button>
                <form method="POST" action="{{ route('posts.destroy', $post->post_id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger-solid">
                        Confirm Deletion
                    </button>
                </form>
            </div>
        </dialog>

        @push('scripts')
            <script>
                const deleteDialog = document.getElementById('delete-post-dialog');

                document.querySelector('[data-open-delete-dialog]')?.addEventListener('click', () => {
                    deleteDialog?.showModal();
                });

                document.querySelector('[data-close-delete-dialog]')?.addEventListener('click', () => {
                    deleteDialog?.close();
                });
            </script>
        @endpush
    @endif
@endsection
