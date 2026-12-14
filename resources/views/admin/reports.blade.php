@extends('layouts.app')

@section('title', 'Laporan Masuk | Admin TeamMate')

@section('content')
    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1>Laporan &amp; Moderasi Postingan</h1>
            <p>Tinjau laporan pelanggaran dari pengguna, hapus postingan bermasalah beserta notifikasi pemilik, atau pertahankan postingan.</p>
        </div>

        <p class="text-xs font-medium text-slate-500 tabular-nums">
            <strong class="font-bold text-navy-900">{{ $pendingPostsCount }}</strong> postingan menunggu moderasi
        </p>
    </header>

    <div class="page-body space-y-6">
        @if (session('success') || session('info') || session('error') || $errors->any())
            <x-form.alerts />
        @endif

        {{-- Queue Tabs --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <nav aria-label="Filter status laporan" class="segmented sm:inline-flex">
                <a
                    href="{{ route('admin.reports.index', ['tab' => 'pending']) }}"
                    class="segmented-item" @if ($tab === 'pending') aria-current="page" @endif
                >
                    <span>Menunggu</span>
                    <span class="count-pill">
                        {{ $pendingPostsCount }}
                    </span>
                </a>

                <a
                    href="{{ route('admin.reports.index', ['tab' => 'history']) }}"
                    class="segmented-item" @if ($tab === 'history') aria-current="page" @endif
                >
                    <span>Riwayat Dipertahankan</span>
                    <span class="count-pill">
                        {{ $dismissedReportsCount }}
                    </span>
                </a>
            </nav>
        </div>

        @if ($tab === 'pending')
            <div class="space-y-4">
                @forelse ($reportedPosts as $post)
                    @php
                        $posterUrl = $post->posterUrl();
                    @endphp

                    <article class="card overflow-hidden p-0">
                        <div class="grid lg:grid-cols-[16rem_1fr] lg:divide-x lg:divide-slate-200">
                            <div class="flex flex-col justify-between bg-slate-50/70 p-5">
                                @if ($posterUrl)
                                    <img
                                        src="{{ $posterUrl }}"
                                        alt="Poster {{ $post->title }}"
                                        class="h-36 w-full rounded-xl border border-slate-200 object-cover"
                                    >
                                @else
                                    <div class="flex h-36 flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-slate-300 bg-white text-slate-400">
                                        <svg class="size-7 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="16" rx="2.5" />
                                            <circle cx="8.5" cy="9.5" r="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                                        </svg>
                                        <span class="text-[11px] font-semibold tracking-wide uppercase">Tanpa Poster</span>
                                    </div>
                                @endif

                                <div class="mt-4 space-y-1 text-xs text-slate-600">
                                    <p class="font-semibold text-navy-900">{{ $post->account?->full_name ?? '-' }}</p>
                                    <p>{{ $post->account?->university ?? '-' }}</p>
                                    <p class="font-mono">{{ $post->account?->nim ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="flex flex-col justify-between p-5 sm:p-6">
                                <div>
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <span class="rounded-md bg-navy-900 px-2.5 py-1 text-[11px] font-semibold text-white">
                                                {{ $post->category?->category_name ?? 'Tanpa Kategori' }}
                                            </span>
                                            <h2 class="mt-2 text-lg font-bold text-navy-900">{{ $post->title }}</h2>
                                        </div>

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">
                                            {{ $post->reports->count() }} Laporan Masuk
                                        </span>
                                    </div>

                                    <p class="mt-2 line-clamp-2 text-sm text-slate-600">
                                        {{ $post->description ?: 'Tidak ada deskripsi tambahan.' }}
                                    </p>

                                    <div class="mt-4 space-y-2.5 border-t border-slate-100 pt-4">
                                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Rincian Laporan</p>
                                        @foreach ($post->reports as $report)
                                            <div class="rounded-xl border border-red-100 bg-red-50/50 p-3 text-xs">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <span class="font-bold text-red-900">{{ \App\Models\Report::REASONS[$report->reason] ?? $report->reason }}</span>
                                                    <span class="font-mono text-slate-500 tabular-nums">
                                                        {{ $report->report_date ? $report->report_date->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                                                    </span>
                                                </div>
                                                <p class="mt-1 text-slate-700">{{ $report->description ?: '-' }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                                    <form method="POST" action="{{ route('admin.reports.keep-post', $post->post_id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-secondary text-xs">
                                            Pertahankan Postingan
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reports.remove-post', $post->post_id) }}"
                                        onsubmit="return confirm('Yakin hapus postingan ini? Pemilik akan menerima notifikasi penghapusan.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn-danger-solid text-xs"
                                        >
                                            Hapus Postingan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <p class="text-lg font-semibold text-navy-900">Tidak ada laporan postingan yang menunggu moderasi</p>
                        <p class="mt-1 text-sm text-slate-600">Semua laporan sudah ditinjau dan diputuskan.</p>
                    </div>
                @endforelse
            </div>
        @else
            <div class="space-y-3">
                @forelse ($dismissedReports as $report)
                    <div class="card flex flex-wrap items-start justify-between gap-4 p-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                    Dipertahankan</span>
                                <span class="text-xs font-bold text-navy-900">{{ \App\Models\Report::REASONS[$report->reason] ?? $report->reason }}</span>
                            </div>
                            <p class="mt-2 text-sm font-semibold text-navy-900">
                                Postingan: {{ $report->post?->title ?? 'Postingan telah dihapus' }}
                            </p>
                            <p class="mt-1 text-xs text-slate-600">{{ $report->description ?: '-' }}</p>
                        </div>

                        <span class="font-mono text-xs text-slate-500 tabular-nums">
                            {{ $report->report_date ? $report->report_date->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">
                        <p class="text-lg font-semibold text-navy-900">Belum ada riwayat laporan yang dipertahankan</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
@endsection
