@extends('layouts.app')

@section('title', 'Permintaan Bergabung | TeamMate')

@section('content')
    <header class="page-header flex items-center justify-between gap-4">
        <div>
            <h1>Permintaan Bergabung</h1>
            <p>Tinjau dan kelola permintaan bergabung pada postingan kompetisimu.</p>
        </div>

        <div class="shrink-0 rounded-2xl border border-slate-200 bg-page px-4 py-2.5 text-right">
            <strong class="block text-2xl leading-tight font-bold text-navy-900 tabular-nums">{{ $totalApplicants }}</strong>
            <small class="text-xs font-medium text-slate-500">Total pendaftar</small>
        </div>
    </header>

    <div class="page-body">
        <x-form.alerts :error-message="$errors->first()" class="mb-5" />

        @if (isset($filteredPost) && $filteredPost)
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-3 text-sm text-navy-900">
                <div class="flex flex-wrap items-center gap-2">
                    <span>Menampilkan pelamar untuk postingan: <strong>{{ $filteredPost->title }}</strong></span>
                    <span class="rounded-md bg-white px-2.5 py-0.5 font-mono text-xs font-semibold text-sky-700 ring-1 ring-sky-200 tabular-nums">
                        {{ $filteredPost->acceptedMembersCount() }} / {{ $filteredPost->neededMembers() }} slot terisi
                        (sisa {{ $filteredPost->remainingSlots() }})
                    </span>
                </div>
                <a href="{{ route('join-requests.index') }}" class="text-xs font-semibold text-brand hover:underline">
                    Tampilkan semua postingan
                </a>
            </div>
        @endif

        <h2 class="mb-3 flex items-center gap-2 text-base font-bold text-navy-900">
            Menunggu Ditinjau
            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800 tabular-nums">{{ $pendingRequests->count() }}</span>
        </h2>

        <div class="space-y-3">
            @forelse ($pendingRequests as $joinRequest)
                @include('posts.partials.join-request-card', ['joinRequest' => $joinRequest, 'isPending' => true])
            @empty
                <div class="empty-state">Belum ada permintaan yang menunggu.</div>
            @endforelse
        </div>

        <h2 class="mt-8 mb-3 text-base font-bold text-navy-900">Sudah Ditinjau</h2>

        <div class="space-y-3">
            @forelse ($reviewedRequests as $joinRequest)
                @include('posts.partials.join-request-card', ['joinRequest' => $joinRequest, 'isPending' => false])
            @empty
                <div class="empty-state">Belum ada permintaan yang ditinjau.</div>
            @endforelse
        </div>
    </div>
@endsection
