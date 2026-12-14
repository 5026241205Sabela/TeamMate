
@php
    $applicant = $joinRequest->account;
    $name = $applicant->full_name ?? 'Tidak diketahui';
    $applicantProfileUrl = $applicant ? route('profiles.show', $applicant->account_id) : null;
    $status = $joinRequest->request_status;
    $postRemaining = $joinRequest->post?->remainingSlots() ?? 1;
    $postAccepted = $joinRequest->post?->acceptedMembersCount() ?? 0;
    $postNeeded = $joinRequest->post?->neededMembers() ?? 1;
@endphp

<article class="card p-4 sm:p-5">
    <div class="flex items-start gap-3 sm:gap-4">
        @if ($applicantProfileUrl)
            <a href="{{ $applicantProfileUrl }}" class="shrink-0 rounded-full" tabindex="-1" aria-hidden="true">
                <x-avatar :account="$applicant" size="md" :tone="$isPending ? 'blue' : 'slate'" />
            </a>
        @else
            <x-avatar :account="$applicant" size="md" :tone="$isPending ? 'blue' : 'slate'" />
        @endif

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <h3 class="text-sm font-bold text-navy-900">
                    @if ($applicantProfileUrl)
                        <a href="{{ $applicantProfileUrl }}" class="hover:text-brand hover:underline">{{ $name }}</a>
                    @else
                        {{ $name }}
                    @endif
                </h3>
                <span @class([
                    'rounded-full px-2.5 py-1 text-[11px] font-bold',
                    'bg-amber-50 text-amber-800' => $status === 'pending',
                    'bg-emerald-50 text-emerald-800' => $status === 'accepted',
                    'bg-red-50 text-red-700' => $status === 'declined',
                ])>{{ ['pending' => 'Menunggu', 'accepted' => 'Diterima', 'declined' => 'Ditolak'][$status] ?? $status }}</span>
            </div>

            <p class="mt-0.5 text-left text-xs break-words text-slate-500">
                {{ $applicant->email ?? '-' }}
                @if ($applicant && $applicant->nim)
                    &middot; NIM: {{ $applicant->nim }}
                @endif
            </p>

            <p class="mt-2 text-left text-xs font-semibold text-brand">
                Postingan: {{ $joinRequest->post->title ?? '-' }}
                <span class="ml-1 font-mono text-[11px] tabular-nums {{ $postRemaining === 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                    ({{ $postAccepted }}/{{ $postNeeded }} terisi &middot; sisa {{ $postRemaining }})
                </span>
            </p>

            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500">
                @if ($joinRequest->requirementFile)
                    <a href="{{ route('join-requests.file', $joinRequest->request_id) }}" target="_blank" rel="noopener" class="inline-flex max-w-full items-center gap-1.5 rounded-lg border border-slate-200 bg-page px-2.5 py-1.5 font-semibold text-brand hover:border-sky-300">
                        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span class="truncate">{{ $joinRequest->requirementFile->file_name }}</span>
                    </a>
                @endif

                <span class="font-mono tabular-nums">
                    Dikirim {{ $joinRequest->request_date ? $joinRequest->request_date->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                </span>
            </div>

            @if ($isPending)
                <div class="mt-4 flex flex-wrap items-start gap-2 border-t border-slate-100 pt-4 sm:justify-end">

                    {{-- Tolak Permintaan --}}
                    <details class="flex-1 sm:flex-none"
                        @if (old('request_status') === 'declined' && (string) old('rejection_request_id') === (string) $joinRequest->request_id) open @endif>

                        <summary class="btn-danger w-full cursor-pointer list-none text-xs sm:min-w-28 [&::-webkit-details-marker]:hidden">
                            Tolak
                        </summary>

                        <form method="POST"
                            action="{{ route('join-requests.update-status', $joinRequest->request_id) }}"
                            class="mt-3 space-y-2 sm:w-80">

                            @csrf
                            @method('PATCH')

                            @if (isset($filteredPost) && $filteredPost)
                                <input type="hidden" name="post_id"
                                    value="{{ $filteredPost->post_id }}">
                            @endif

                            <input type="hidden" name="request_status"
                                value="declined">

                            <input type="hidden" name="rejection_request_id"
                                value="{{ $joinRequest->request_id }}">

                            <label for="reason-{{ $joinRequest->request_id }}"
                                class="block text-xs font-semibold text-navy-900">
                                Alasan Penolakan
                            </label>

                            <textarea
                                id="reason-{{ $joinRequest->request_id }}"
                                name="rejection_reason"
                                rows="3"
                                maxlength="500"
                                required
                                placeholder="Masukkan alasan penolakan..."
                                class="w-full rounded-xl border border-slate-200 bg-white p-3 text-xs text-navy-900 outline-none focus:border-sky-400"
                            >{{ (string) old('rejection_request_id') === (string) $joinRequest->request_id ? old('rejection_reason') : '' }}</textarea>

                            <button type="submit"
                                class="btn-danger w-full text-xs">
                                Konfirmasi Penolakan
                            </button>

                        </form>
                    </details>

                    {{-- Terima Permintaan --}}
                    @if ($postRemaining <= 0)
                        <span class="inline-flex min-h-10 flex-1 items-center justify-center rounded-xl bg-slate-100 px-4 text-xs font-semibold text-slate-500 sm:flex-none">
                            Kuota Penuh
                        </span>
                    @else
                        <form method="POST"
                            action="{{ route('join-requests.update-status', $joinRequest->request_id) }}"
                            class="flex-1 sm:flex-none">

                            @csrf
                            @method('PATCH')

                            @if (isset($filteredPost) && $filteredPost)
                                <input type="hidden" name="post_id"
                                    value="{{ $filteredPost->post_id }}">
                            @endif

                            <input type="hidden" name="request_status"
                                value="accepted">

                            <button type="submit"
                                class="btn-success w-full text-xs sm:min-w-28">
                                Terima
                            </button>
                        </form>
                    @endif

                </div>
            @endif
        </div>
    </div>
</article>
