@forelse ($posts as $post)
    @php
        $categoryName = $post->category?->category_name ?? 'Uncategorized';
        $authorName = $post->account?->full_name ?? 'TeamMate Student';
        $universityName = $post->account?->university ?? 'University';
        $postedTime = $post->date_created ? $post->date_created->diffForHumans() : 'Just now';
        $posterUrl = $post->posterUrl();
        $authorProfileUrl = $post->account ? route('profiles.show', $post->account->account_id) : null;
        $needed = $post->neededMembers();
        $accepted = $post->acceptedMembersCount();
        $remaining = $post->remainingSlots();
        $criteriaTags = $post->criteriaTags();
    @endphp

    <article
        class="card card-interactive reveal-in flex h-full flex-col overflow-hidden p-0"
        style="--i: {{ $loop->index }}"
        data-post-card
    >
        {{-- Top Dispatch Header Strip (Matches Reference Blueprint Card) --}}
        <div class="flex items-center justify-between gap-2 border-b border-slate-200/80 bg-[#f6f8fc] px-5 py-3">
            <div class="flex items-center gap-2">
                <span class="size-2 rounded-full {{ $remaining === 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                <span class="text-xs font-semibold text-navy-900">
                    {{ $remaining === 0 ? 'Kuota Penuh' : 'Still Looking' }}
                </span>
            </div>
            <span class="rounded-md bg-navy-900 px-2.5 py-1 text-[11px] font-semibold text-white">
                {{ $categoryName }}
            </span>
        </div>

        {{-- Uniform h-40 Poster / Fallback Cover Slot (keeps every card row equal height) --}}
        <a
            href="{{ route('posts.show', $post->post_id) }}"
            class="relative flex h-40 w-full shrink-0 items-center justify-center overflow-hidden border-b border-slate-100 {{ $posterUrl ? 'bg-[#0b1528]' : 'bg-slate-100/80' }}"
        >
            @if ($posterUrl)
                <img
                    src="{{ $posterUrl }}"
                    alt="{{ $post->title }}"
                    class="size-full object-cover transition duration-300 hover:scale-[1.02]"
                    loading="lazy"
                    onerror="this.style.display='none'"
                >
            @else
                <div class="flex flex-col items-center gap-1.5 text-slate-400">
                    <svg class="size-8 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                    </svg>
                    <span class="text-[11px] font-semibold tracking-wider uppercase">{{ $categoryName }}</span>
                </div>
            @endif
        </a>

        {{-- Structured Card Body (Uniform Vertical Rhythm Across All Cards) --}}
        <div class="flex flex-1 flex-col justify-between p-5">
            <div>
                <div class="flex min-h-[2.75rem] items-start justify-between gap-3">
                    <h3 class="line-clamp-2 text-base leading-snug font-bold text-navy-900" title="{{ $post->title }}">
                        <a href="{{ route('posts.show', $post->post_id) }}" class="hover:text-[#2160f5]">
                            {{ $post->title }}
                        </a>
                    </h3>
                    <span class="shrink-0 pt-0.5 font-mono text-xs font-semibold tabular-nums {{ $remaining === 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                        {{ $accepted }} / {{ $needed }} slot terisi
                    </span>
                </div>

                <p class="mt-1.5 line-clamp-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600">
                    {{ $post->description ?: 'No additional description provided.' }}
                </p>

                <div class="mt-3.5 h-[4.5rem] overflow-hidden">
                    @if ($criteriaTags !== [])
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($criteriaTags as $tag)
                                <span class="rounded-lg border border-slate-200 bg-[#f6f8fc] px-2.5 py-1 text-xs font-medium text-navy-800">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="h-full rounded-xl border border-slate-100 bg-[#f6f8fc] px-3.5 py-2.5 text-xs leading-relaxed text-slate-700">
                            <span class="font-semibold text-navy-900">Kriteria:</span>
                            <p class="mt-0.5 line-clamp-2">{{ $post->member_criteria ?: 'Terbuka untuk mahasiswa berkomitmen dari berbagai jurusan.' }}</p>
                        </div>
                    @endif
                </div>

                {{-- Overlapping Teammate Avatars + Open Slot Circles + Fill Progress Bar --}}
                <x-post-slots :post="$post" class="mt-4 pt-1" />
            </div>

            <div class="mt-4 pt-3">
                @if ($authorProfileUrl)
                    <a
                        href="{{ $authorProfileUrl }}"
                        class="group flex items-center gap-3 border-t border-slate-100 pt-3.5"
                    >
                        <x-avatar :account="$post->account" size="sm" class="transition group-hover:ring-2 group-hover:ring-[#2160f5]" />
                        <div class="min-w-0 flex-1 text-xs">
                            <p class="truncate font-semibold text-navy-900 transition group-hover:text-[#2160f5]">{{ $authorName }}</p>
                            <p class="truncate text-slate-500">{{ $universityName }} &middot; {{ $postedTime }}</p>
                        </div>
                    </a>
                @else
                    <div class="flex items-center gap-3 border-t border-slate-100 pt-3.5">
                        <x-avatar :account="$post->account" size="sm" />
                        <div class="min-w-0 flex-1 text-xs">
                            <p class="truncate font-semibold text-navy-900">{{ $authorName }}</p>
                            <p class="truncate text-slate-500">{{ $universityName }} &middot; {{ $postedTime }}</p>
                        </div>
                    </div>
                @endif


                <div class="mt-3.5 grid grid-cols-2 gap-2">
                    <a
                        href="{{ route('posts.show', $post->post_id) }}"
                        class="btn-primary w-full px-3 py-2 text-xs"
                    >
                        View Details
                    </a>

                    @if ((int) auth()->id() === (int) $post->account_id)
                        <a
                            href="{{ route('posts.show', $post->post_id) }}"
                            class="btn w-full bg-slate-50 px-3 py-2 text-xs text-slate-700"
                            title="Manage your post"
                        >
                            My Post
                        </a>
                    @elseif ($remaining > 0)
                        <a
                            href="{{ route('join-requests.create', $post->post_id) }}"
                            class="btn-primary w-full border-emerald-600 bg-emerald-600 px-3 py-2 text-xs hover:border-emerald-700 hover:bg-emerald-700"
                        >
                            Apply
                        </a>
                    @else
                        <span class="btn w-full cursor-not-allowed bg-slate-100 px-3 py-2 text-xs text-slate-500">
                            Kuota Penuh
                        </span>
                    @endif
                </div>

            </div>
        </div>
    </article>
@empty
    <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-10 text-center">
        <p class="text-lg font-semibold text-navy-900">Tidak ada postingan kompetisi yang cocok</p>
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">
            Coba ubah kata kunci pencarian atau kategori filter, atau buat postingan baru untuk merekrut anggota tim.
        </p>
        <a href="{{ route('posts.create') }}" class="btn btn-primary mt-5">
            Create Post
        </a>
    </div>
@endforelse


<div class="col-span-full mt-4" data-feed-total="{{ $posts->total() }}">
    @if ($posts->hasPages())
        <nav aria-label="Pagination postingan"
             class="flex flex-wrap items-center justify-between gap-4">

            <p class="text-sm text-slate-500">
                Menampilkan {{ $posts->firstItem() }}
                - {{ $posts->lastItem() }}
                dari {{ $posts->total() }} postingan
            </p>

            <div class="flex flex-wrap items-center gap-2">

                {{-- Previous --}}
                <button
                    type="button"
                    data-feed-page="{{ $posts->currentPage() - 1 }}"
                    @disabled($posts->onFirstPage())
                    class="btn-secondary px-3 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Previous
                </button>

                {{-- Nomor halaman --}}
                @for ($page = 1; $page <= $posts->lastPage(); $page++)
                    <button
                        type="button"
                        data-feed-page="{{ $page }}"
                        aria-current="{{ $page === $posts->currentPage() ? 'page' : 'false' }}"
                        class="rounded-lg border px-4 py-2 text-sm font-semibold transition
                            {{ $page === $posts->currentPage()
                                ? 'border-blue-600 bg-blue-600 text-white'
                                : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100' }}"
                    >
                        {{ $page }}
                    </button>
                @endfor

                {{-- Next --}}
                <button
                    type="button"
                    data-feed-page="{{ $posts->currentPage() + 1 }}"
                    @disabled(! $posts->hasMorePages())
                    class="btn-secondary px-3 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Next
                </button>

            </div>
        </nav>
    @endif
</div>
