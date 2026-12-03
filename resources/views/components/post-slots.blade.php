@props([
    'post',
    'showHeader' => false,
    'maxVisible' => 6,
])

@php
    $needed = $post->neededMembers();
    $acceptedRequests = $post->relationLoaded('acceptedJoinRequests')
        ? $post->acceptedJoinRequests
        : collect();
    $acceptedCount = $post->acceptedMembersCount();
    $remaining = $post->remainingSlots();
    $fillPercent = $post->fillPercentage();

    $visibleAccepted = $acceptedRequests->take($maxVisible);
    $remainingCircleBudget = max(0, $maxVisible - $visibleAccepted->count());
    $visibleOpenCount = min($remaining, $remainingCircleBudget);
    $overflowCount = max(0, ($acceptedCount + $remaining) - ($visibleAccepted->count() + $visibleOpenCount));
    $palette = ['bg-navy-900', 'bg-sky-600', 'bg-navy-800', 'bg-[#079b72]'];
@endphp

<div {{ $attributes }}>
    @if ($showHeader)
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-bold tracking-wider text-navy-900 uppercase">Kuota Anggota Tim</span>
            <span class="font-mono text-xs font-semibold tabular-nums {{ $remaining === 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                {{ $acceptedCount }} / {{ $needed }} slot terisi
            </span>
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center -space-x-2">
            @foreach ($visibleAccepted as $acceptedReq)
                @php
                    $member = $acceptedReq->account;
                    $memberName = $member?->full_name ?? 'Anggota Tim';
                    $memberPhoto = $member?->profilePhotoUrl();
                    $memberInitials = $member?->initials() ?? 'TM';
                    $memberUrl = $member ? route('profiles.show', $member->account_id) : null;
                    $bgTone = $palette[$loop->index % count($palette)];
                @endphp

                @if ($memberUrl)
                    <a
                        href="{{ $memberUrl }}"
                        aria-label="{{ $memberName }}"
                        class="relative flex size-8 items-center justify-center overflow-hidden rounded-full border-2 border-white {{ $bgTone }} text-[11px] font-bold text-white transition hover:z-10 hover:scale-105"
                    >
                        @if ($memberPhoto)
                            <img src="{{ $memberPhoto }}" alt="{{ $memberName }}" class="size-full object-cover" loading="lazy">
                        @else
                            {{ $memberInitials }}
                        @endif
                    </a>
                @else
                    <span class="flex size-8 items-center justify-center rounded-full border-2 border-white {{ $bgTone }} text-[11px] font-bold text-white">
                        {{ $memberInitials }}
                    </span>
                @endif
            @endforeach

            @for ($i = 0; $i < $visibleOpenCount; $i++)
                <span
                    class="flex size-8 items-center justify-center rounded-full border-2 border-dashed border-sky-400 bg-white text-[11px] font-semibold text-sky-700"
                    aria-hidden="true"
                >+</span>
            @endfor

            @if ($overflowCount > 0)
                <span class="flex size-8 items-center justify-center rounded-full border-2 border-white bg-slate-100 font-mono text-[10px] font-bold text-slate-600 tabular-nums">
                    +{{ $overflowCount }}
                </span>
            @endif
        </div>

        <span class="text-xs font-semibold tabular-nums {{ $remaining === 0 ? 'text-emerald-700' : 'text-slate-600' }}">
            @if ($remaining === 0)
                Kuota terpenuhi
            @else
                Butuh <strong class="font-mono text-navy-900">{{ $remaining }}</strong> dari <span class="font-mono">{{ $needed }}</span> orang
            @endif
        </span>
    </div>

    <div class="mt-2.5 h-1.5 overflow-hidden rounded-full bg-slate-200">
        <div
            class="h-full rounded-full transition-all duration-300 {{ $remaining === 0 ? 'bg-emerald-500' : 'bg-sky-500' }}"
            style="width: {{ $fillPercent }}%"
        ></div>
    </div>
</div>
