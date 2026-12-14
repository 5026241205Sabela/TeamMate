@extends('layouts.app')

@section('title', 'Notifikasi | TeamMate')

@section('content')
    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1>Notifikasi</h1>
            <p>Kabar terbaru tentang postingan kompetisi dan permintaan bergabung.</p>
        </div>

        <p class="text-xs font-semibold text-slate-500 tabular-nums">
            <strong class="font-bold text-navy-900">{{ $notifications->count() }}</strong> notifikasi
        </p>
    </header>

    <div class="page-body">
      <div class="mx-auto max-w-3xl space-y-3">
        @forelse ($notifications as $notification)
            <article class="card flex flex-col justify-between gap-2 p-4 sm:flex-row sm:items-center sm:gap-4 sm:p-5">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-navy-50 text-brand">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 1 1-6 0" />
                        </svg>
                    </span>
                    <p class="text-sm leading-relaxed text-navy-900">{{ $notification->message }}</p>
                </div>
                <span class="shrink-0 pl-11 sm:pl-0 font-mono text-xs text-slate-500 tabular-nums">
                    {{ $notification->time_created ? $notification->time_created->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                </span>
            </article>
        @empty
            <div class="empty-state">
                <p class="text-base font-bold text-navy-900">Belum ada notifikasi</p>
                <p class="mt-1 text-sm text-slate-600">Informasi penting seputar tim dan postingan kamu akan tampil di sini.</p>
            </div>
        @endforelse
      </div>
    </div>
@endsection
