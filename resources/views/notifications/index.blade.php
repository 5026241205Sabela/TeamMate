@extends('layouts.app')

@section('title', 'Notifications | TeamMate')

@section('content')
    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1>Notifications</h1>
            <p>Updates regarding your competition posts and join requests.</p>
        </div>

        <p class="text-xs font-semibold text-slate-500 tabular-nums">
            <strong class="font-bold text-navy-900">{{ $notifications->count() }}</strong> notifications
        </p>
    </header>

    <div class="page-body space-y-3">
        @forelse ($notifications as $notification)
            <article class="card flex flex-col justify-between gap-2 p-5 sm:flex-row sm:items-center">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-navy-50 text-[#2160f5]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 1 1-6 0" />
                        </svg>
                    </span>
                    <p class="text-sm leading-relaxed text-navy-900">{{ $notification->message }}</p>
                </div>
                <span class="shrink-0 font-mono text-xs text-slate-500 tabular-nums">
                    {{ $notification->time_created ? $notification->time_created->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                </span>
            </article>
        @empty
            <div class="card p-10 text-center">
                <p class="text-base font-bold text-navy-900">Belum ada notifikasi</p>
                <p class="mt-1 text-sm text-slate-600">Informasi penting seputar tim dan postingan kamu akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
@endsection
