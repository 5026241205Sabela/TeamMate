@extends('layouts.app')

@section('title', 'Join Requests | TeamMate')

@push('styles')
<style>
    .requests-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .total-box {
        text-align: right;
    }

    .total-box strong {
        display: block;
        font-size: 26px;
        line-height: 1.1;
        color: #172033;
    }

    .total-box small {
        color: #64748b;
        font-size: 12px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 14px;
        font-weight: 700;
        margin: 4px 0 14px;
        color: #172033;
    }

    .count-badge {
        background: #fff0ca;
        color: #bd7a00;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
    }

    .request-card {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin-bottom: 14px;
    }

    .request-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #2160f5;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 13px;
        font-weight: 700;
    }

    .request-avatar.reviewed {
        background: #475569;
    }

    .request-info {
        flex: 1;
        min-width: 0;
    }

    .request-info strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
        color: #172033;
    }

    .request-details {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 6px;
        line-height: 1.5;
    }

    .post-reference {
        color: #2160f5;
        font-size: 12px;
        font-weight: 600;
        margin-top: 4px;
    }

    .request-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin: 10px 0 13px;
        font-size: 12px;
        color: #64748b;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .file-name {
        color: #2160f5;
        font-weight: 500;
    }

    .request-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }

    .btn-action {
        padding: 8px 16px;
        min-width: 80px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        font-family: inherit;
    }

    .btn-decline {
        background: #fff1f1;
        color: #d23c47;
        border: 1px solid #ffcccc;
    }

    .btn-accept {
        background: #08a546;
        color: white;
    }

    .btn-action:hover {
        opacity: 0.9;
    }

    .status-pill {
        font-size: 11px;
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pill.pending {
        background: #fff7e5;
        color: #c77d00;
    }

    .status-pill.accepted {
        background: #e6f9ec;
        color: #139447;
    }

    .status-pill.declined {
        background: #fff1f1;
        color: #d23c47;
    }

    .reviewed-heading {
        margin-top: 32px;
    }

    .empty-box {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 28px;
        border-radius: 16px;
        color: #64748b;
        text-align: center;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
    <header class="page-header requests-header">
        <div>
            <h1>Join Requests</h1>
            <p>Review and manage incoming applications for your competition posts.</p>
        </div>

        <div class="total-box">
            <strong>{{ $totalApplicants }}</strong>
            <small>Total applicants</small>
        </div>
    </header>

    <div class="page-body">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (isset($filteredPost) && $filteredPost)
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-3 text-sm text-navy-900">
                <div class="flex flex-wrap items-center gap-2">
                    <span>Menampilkan pelamar untuk postingan: <strong>{{ $filteredPost->title }}</strong></span>
                    <span class="rounded-md bg-white px-2.5 py-0.5 font-mono text-xs font-semibold text-sky-700 ring-1 ring-sky-200 tabular-nums">
                        {{ $filteredPost->acceptedMembersCount() }} / {{ $filteredPost->neededMembers() }} slot terisi
                        (sisa {{ $filteredPost->remainingSlots() }})
                    </span>
                </div>
                <a href="{{ route('join-requests.index') }}" class="text-xs font-semibold text-[#2160f5] hover:underline">
                    Show all posts
                </a>
            </div>
        @endif

        <h2 class="section-title">
            <span class="count-badge">{{ $pendingRequests->count() }}</span>
            Pending Review
        </h2>

        @forelse ($pendingRequests as $joinRequest)
            @php
                $name = $joinRequest->account->full_name ?? 'Unknown';
                $applicantProfileUrl = $joinRequest->account ? route('profiles.show', $joinRequest->account->account_id) : null;
            @endphp

            <div class="request-card">
                @if ($applicantProfileUrl)
                    <a href="{{ $applicantProfileUrl }}">
                        <x-avatar :account="$joinRequest->account" size="md" tone="blue" />
                    </a>
                @else
                    <x-avatar :account="$joinRequest->account" size="md" tone="blue" />
                @endif

                <div class="request-info">
                    <strong>
                        @if ($applicantProfileUrl)
                            <a href="{{ $applicantProfileUrl }}" class="hover:text-[#2160f5] hover:underline">{{ $name }}</a>
                        @else
                            {{ $name }}
                        @endif
                    </strong>

                    <div class="request-details">
                        {{ $joinRequest->account->email ?? '-' }}
                        @if ($joinRequest->account && $joinRequest->account->nim)
                            &nbsp;&middot;&nbsp; NIM: {{ $joinRequest->account->nim }}
                        @endif
                    </div>

                    @php
                        $postRemaining = $joinRequest->post?->remainingSlots() ?? 1;
                        $postAccepted = $joinRequest->post?->acceptedMembersCount() ?? 0;
                        $postNeeded = $joinRequest->post?->neededMembers() ?? 1;
                    @endphp
                    <div class="post-reference">
                        Post: {{ $joinRequest->post->title ?? '-' }}
                        <span class="ml-1.5 font-mono text-[11px] font-semibold tabular-nums {{ $postRemaining === 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                            ({{ $postAccepted }}/{{ $postNeeded }} terisi &middot; sisa {{ $postRemaining }})
                        </span>
                    </div>

                    <div class="request-meta">
                        @if ($joinRequest->requirementFile)
                            <div class="meta-item">
                                <svg class="size-3.5 text-[#2160f5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                </svg>
                                <a href="{{ route('join-requests.file', $joinRequest->request_id) }}" target="_blank" rel="noopener" class="file-name hover:underline">
                                    {{ $joinRequest->requirementFile->file_name }}
                                </a>
                            </div>
                        @endif

                        <div class="meta-item font-mono tabular-nums">
                            <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <span>
                                Applied {{ $joinRequest->request_date ? $joinRequest->request_date->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="request-actions">
                        <form method="POST" action="{{ route('join-requests.update-status', $joinRequest->request_id) }}">
                            @csrf
                            @method('PATCH')
                            @if (isset($filteredPost) && $filteredPost)
                                <input type="hidden" name="post_id" value="{{ $filteredPost->post_id }}">
                            @endif
                            <input type="hidden" name="request_status" value="declined">
                            <button type="submit" class="btn-action btn-decline">Decline</button>
                        </form>

                        @if ($postRemaining > 0)
                            <form method="POST" action="{{ route('join-requests.update-status', $joinRequest->request_id) }}">
                                @csrf
                                @method('PATCH')
                                @if (isset($filteredPost) && $filteredPost)
                                    <input type="hidden" name="post_id" value="{{ $filteredPost->post_id }}">
                                @endif
                                <input type="hidden" name="request_status" value="accepted">
                                <button type="submit" class="btn-action btn-accept">Accept</button>
                            </form>
                        @else
                            <span class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Kuota Penuh
                            </span>
                        @endif
                    </div>
                </div>

                <span class="status-pill pending">Pending</span>
            </div>
        @empty
            <div class="empty-box">
                No pending join requests.
            </div>
        @endforelse

        <h2 class="section-title reviewed-heading">
            Reviewed
        </h2>

        @forelse ($reviewedRequests as $joinRequest)
            @php
                $name = $joinRequest->account->full_name ?? 'Unknown';
                $applicantProfileUrl = $joinRequest->account ? route('profiles.show', $joinRequest->account->account_id) : null;
                $status = $joinRequest->request_status;
            @endphp

            <div class="request-card">
                @if ($applicantProfileUrl)
                    <a href="{{ $applicantProfileUrl }}">
                        <x-avatar :account="$joinRequest->account" size="md" tone="slate" />
                    </a>
                @else
                    <x-avatar :account="$joinRequest->account" size="md" tone="slate" />
                @endif

                <div class="request-info">
                    <strong>
                        @if ($applicantProfileUrl)
                            <a href="{{ $applicantProfileUrl }}" class="hover:text-[#2160f5] hover:underline">{{ $name }}</a>
                        @else
                            {{ $name }}
                        @endif
                    </strong>

                    <div class="request-details">
                        {{ $joinRequest->account->email ?? '-' }}
                        @if ($joinRequest->account && $joinRequest->account->nim)
                            &nbsp;&middot;&nbsp; NIM: {{ $joinRequest->account->nim }}
                        @endif
                    </div>

                    @php
                        $postRemaining = $joinRequest->post?->remainingSlots() ?? 1;
                        $postAccepted = $joinRequest->post?->acceptedMembersCount() ?? 0;
                        $postNeeded = $joinRequest->post?->neededMembers() ?? 1;
                    @endphp
                    <div class="post-reference">
                        Post: {{ $joinRequest->post->title ?? '-' }}
                        <span class="ml-1.5 font-mono text-[11px] font-semibold tabular-nums {{ $postRemaining === 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                            ({{ $postAccepted }}/{{ $postNeeded }} terisi &middot; sisa {{ $postRemaining }})
                        </span>
                    </div>

                    <div class="request-meta">
                        @if ($joinRequest->requirementFile)
                            <div class="meta-item">
                                <svg class="size-3.5 text-[#2160f5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                </svg>
                                <a href="{{ route('join-requests.file', $joinRequest->request_id) }}" target="_blank" rel="noopener" class="file-name hover:underline">
                                    {{ $joinRequest->requirementFile->file_name }}
                                </a>
                            </div>
                        @endif

                        <div class="meta-item font-mono tabular-nums">
                            <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <span>
                                Applied {{ $joinRequest->request_date ? $joinRequest->request_date->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <span class="status-pill {{ $status }}">
                    {{ ucfirst($status) }}
                </span>
            </div>
        @empty
            <div class="empty-box">
                No reviewed requests yet.
            </div>
        @endforelse
    </div>
@endsection
