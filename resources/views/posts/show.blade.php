@extends('layouts.app')

@section('title', $post->title.' | TeamMate')

@section('content')
    @php
        $categoryName = $post->category?->category_name ?? 'Uncategorized';
        $authorName = $post->account?->full_name ?? 'TeamMate Student';
        $universityName = $post->account?->university ?? 'University';
        $posterUrl = $post->posterUrl();
        $authorInitials = collect(explode(' ', trim($authorName)))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'TM';
        $statusMeta = match ($post->post_status) {
            'active' => ['label' => 'Still Looking', 'bg' => 'bg-[#e6f9ec] text-[#139447]', 'dot' => 'bg-[#139447]'],
            'closed' => ['label' => 'Done Accepting', 'bg' => 'bg-amber-50 text-amber-800', 'dot' => 'bg-amber-600'],
            'completed' => ['label' => 'Found a TeamMate', 'bg' => 'bg-sky-50 text-sky-900', 'dot' => 'bg-[#2160f5]'],
            default => ['label' => ucfirst($post->post_status), 'bg' => 'bg-slate-100 text-slate-700', 'dot' => 'bg-slate-500'],
        };
    @endphp

    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ $isOwner ? route('posts.index') : route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2160f5] hover:underline">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                <span>{{ $isOwner ? 'Back to My Posts' : 'Back to Home' }}</span>
            </a>
            <h1 class="mt-1.5">{{ $post->title }}</h1>
            <p class="mt-0.5 flex flex-wrap items-center gap-2">
                <span class="rounded-md bg-navy-50 px-2 py-0.5 text-xs font-semibold text-navy-900">{{ $categoryName }}</span>
                <span>Diposting oleh <strong class="font-semibold text-navy-900">{{ $authorName }}</strong> ({{ $universityName }})</span>
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold {{ $statusMeta['bg'] }}">
            <span class="size-2 rounded-full {{ $statusMeta['dot'] }}"></span>
            {{ $statusMeta['label'] }}
        </span>
    </header>

    <div class="page-body space-y-6">
        <x-form.alerts />

        @if ($post->post_status === 'completed' && $post->deletion_schedule)
            <div role="status" class="flex items-start gap-2.5 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-3.5 text-sm text-navy-900">
                <svg class="mt-0.5 size-4 shrink-0 text-[#2160f5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                </svg>
                <span>
                    Status postingan adalah <strong>Found a TeamMate</strong>. Postingan ini dijadwalkan terhapus otomatis pada
                    <strong class="font-mono">{{ $post->deletion_schedule->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong>.
                </span>
            </div>
        @endif

        <article class="card overflow-hidden p-0">
            @if ($posterUrl)
                <div class="relative flex items-center justify-center border-b border-slate-200 bg-slate-100/80 p-4 sm:p-6">
                    <img
                        src="{{ $posterUrl }}"
                        alt="Poster {{ $post->title }}"
                        class="max-h-[28rem] w-auto max-w-full rounded-xl border border-slate-200/80 bg-white object-contain shadow-xs"
                    >
                </div>
            @else
                <div class="flex h-44 flex-col items-center justify-center gap-2 border-b border-slate-200 bg-slate-100/70 text-slate-400">
                    <svg class="size-10 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                    </svg>
                    <span class="text-xs font-semibold tracking-wider uppercase">{{ $categoryName }} &middot; Poster tidak tersedia di perangkat ini</span>
                </div>
            @endif

            <div class="space-y-6 p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-center gap-3.5">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#079b72] text-xs font-bold text-white">
                            {{ $authorInitials }}
                        </span>
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Pembuat Postingan</p>
                            <p class="text-sm font-bold text-navy-900">{{ $authorName }}</p>
                            <p class="text-xs text-slate-600">{{ $universityName }}</p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right">
                        <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Tanggal Dibuat</p>
                        <p class="mt-0.5 font-mono text-sm font-semibold text-navy-900 tabular-nums">
                            {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                        </p>
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-bold tracking-wider text-slate-500 uppercase">Deskripsi Kompetisi</h2>
                    <p class="mt-2 max-w-[70ch] whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ trim($post->description ?: 'Tidak ada deskripsi tambahan.') }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-navy-50/50 p-5">
                    <div class="flex items-center gap-2 text-navy-900">
                        <svg class="size-4 text-[#2160f5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                        </svg>
                        <h2 class="text-sm font-bold">Kriteria Calon Anggota Tim</h2>
                    </div>
                    <p class="mt-2 max-w-[70ch] whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ trim($post->member_criteria ?: 'Terbuka untuk mahasiswa berkomitmen dari berbagai jurusan.') }}</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                    @if ($isOwner)
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('join-requests.index', ['post_id' => $post->post_id]) }}" class="btn-secondary">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6M16 11h6" />
                                </svg>
                                <span>Requests ({{ $post->join_requests_count }})</span>
                            </a>
                            <a href="{{ route('posts.edit', $post->post_id) }}" class="btn-primary">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                                <span>Edit Status</span>
                            </a>
                        </div>

                        <button type="button" data-open-delete-dialog class="btn-danger">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14" />
                            </svg>
                            <span>Delete</span>
                        </button>
                    @else
                        <div class="flex flex-wrap items-center gap-3">
                            @if ($existingRequest)
                                <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700">
                                    <svg class="size-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                                    </svg>
                                    <span>Application Submitted ({{ ucfirst($existingRequest->request_status) }})</span>
                                </span>
                            @elseif ($post->post_status === 'active')
                                <a href="{{ route('join-requests.create', $post->post_id) }}" class="btn-primary border-emerald-600 bg-emerald-600 hover:border-emerald-700 hover:bg-emerald-700">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                                    </svg>
                                    <span>Apply</span>
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-500">
                                    Pendaftaran Ditutup
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('reports.create', $post->post_id) }}" class="btn-danger bg-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7" />
                            </svg>
                            <span>Report</span>
                        </a>
                    @endif
                </div>
            </div>
        </article>
    </div>

    @if ($isOwner)
        <dialog id="delete-post-dialog" class="m-auto w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl backdrop:bg-navy-900/50">
            <h2 class="text-lg font-bold text-navy-900">Hapus Postingan?</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Postingan <strong>{{ $post->title }}</strong> beserta seluruh permintaan bergabung dan laporannya akan dihapus permanen.
            </p>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-close-delete-dialog class="btn-secondary">
                    Cancel
                </button>
                <form method="POST" action="{{ route('posts.destroy', $post->post_id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                        Confirm Delete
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
