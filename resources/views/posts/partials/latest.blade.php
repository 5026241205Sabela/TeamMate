@forelse ($posts as $post)
    @php
        $categoryName = $post->category?->category_name ?? 'Tanpa Kategori';
        $authorName = $post->account?->full_name ?? 'Mahasiswa TeamMate';
        $universityName = $post->account?->university ?? 'Perguruan Tinggi';
        $postedTime = $post->date_created ? $post->date_created->diffForHumans() : 'Baru saja';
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
        <div class="relative">
        {{-- Uniform h-44 Poster / Fallback Cover Slot (keeps every card row equal height) --}}
        <a
            href="{{ route('posts.show', $post->post_id) }}"
            class="flex h-44 w-full shrink-0 items-center justify-center overflow-hidden {{ $posterUrl ? 'bg-ink' : 'cover cover-'.((int) $post->category_id % 4) }}"
        >
            @if ($posterUrl)
                <img
                    src="{{ $posterUrl }}"
                    alt="{{ $post->title }}"
                    class="size-full object-cover transition duration-300 hover:scale-[1.02]"
                    loading="lazy"
                    onerror="this.hidden=true;this.nextElementSibling?.classList.replace('hidden','flex');"
                >
                <div class="hidden size-full flex-col items-center justify-center gap-2 text-white cover-{{ (int) $post->category_id % 4 }}">
                    <svg class="size-8 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                    </svg>
                    <span class="text-[11px] font-semibold tracking-wider uppercase">{{ $categoryName }}</span>
                </div>
            @else
                <div class="flex flex-col items-center gap-2 text-white">
                    <svg class="size-8 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                    </svg>
                    <span class="text-[11px] font-semibold tracking-wider uppercase">{{ $categoryName }}</span>
                </div>
            @endif
        </a>

            <span class="pointer-events-none absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-navy-900 shadow-sm">
                <span class="size-1.5 rounded-full {{ $remaining === 0 ? 'bg-amber-500' : 'bg-emerald-500' }}" aria-hidden="true"></span>
                {{ $remaining === 0 ? 'Kuota Penuh' : 'Masih Mencari' }}
            </span>
            <span class="pointer-events-none absolute top-3 right-3 max-w-[50%] truncate rounded-full bg-ink/85 px-2.5 py-1 text-xs font-semibold text-white">
                {{ $categoryName }}
            </span>
        </div>

        {{-- Structured Card Body (Uniform Vertical Rhythm Across All Cards) --}}
        <div class="flex flex-1 flex-col justify-between p-5">
            <div>
                <div class="flex min-h-[2.75rem] items-start justify-between gap-3">
                    <h3 class="line-clamp-2 text-base leading-snug font-bold text-navy-900" title="{{ $post->title }}">
                        <a href="{{ route('posts.show', $post->post_id) }}" class="hover:text-brand">
                            {{ $post->title }}
                        </a>
                    </h3>
                </div>

                <p class="mt-1.5 line-clamp-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600">
                    {{ $post->description ?: 'Belum ada deskripsi tambahan.' }}
                </p>

                <div class="mt-3.5 min-h-[5.25rem]">
                    @if ($criteriaTags !== [])
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($criteriaTags as $tag)
                                <span class="rounded-lg border border-slate-200 bg-page px-2.5 py-1 text-xs font-medium text-navy-800">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-slate-100 bg-page px-3.5 py-2.5 text-xs leading-relaxed text-slate-700">
                            <span class="font-semibold text-navy-900">Kriteria:</span>
                            <p class="mt-0.5 line-clamp-2">{{ $post->member_criteria ?: 'Terbuka untuk mahasiswa berkomitmen dari berbagai jurusan.' }}</p>
                        </div>
                    @endif
                </div>

                {{-- Overlapping Teammate Avatars + Open Slot Circles + Fill Progress Bar --}}
                <x-post-slots :post="$post" show-header class="mt-4 pt-1" />
            </div>

            <div class="mt-4 pt-3">
                @if ($authorProfileUrl)
                    <a
                        href="{{ $authorProfileUrl }}"
                        class="group flex items-center gap-3 border-t border-slate-100 pt-3.5"
                    >
                        <x-avatar :account="$post->account" size="sm" class="transition group-hover:ring-2 group-hover:ring-brand" />
                        <div class="min-w-0 flex-1 text-xs">
                            <p class="truncate font-semibold text-navy-900 transition group-hover:text-brand">{{ $authorName }}</p>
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
                        class="btn-primary w-full px-3 text-xs"
                    >
                        Lihat Detail
                    </a>

                    @if ((int) auth()->id() === (int) $post->account_id)
                        <a
                            href="{{ route('posts.show', $post->post_id) }}"
                            class="btn w-full px-3 text-xs"
                            title="Kelola postinganmu"
                        >
                            Milikmu
                        </a>
                    @elseif ($remaining > 0)
                        <a
                            href="{{ route('join-requests.create', $post->post_id) }}"
                            class="btn-success w-full px-3 text-xs"
                        >
                            Gabung
                        </a>
                    @else
                        <span class="inline-flex min-h-10 w-full items-center justify-center rounded-xl bg-slate-100 px-3 text-xs font-semibold text-slate-500">
                            Kuota Penuh
                        </span>
                    @endif
                </div>

            </div>
        </div>
    </article>
@empty
    <div class="empty-state col-span-full">
        <p class="text-lg font-semibold text-navy-900">Tidak ada postingan kompetisi yang cocok</p>
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">
            Coba ubah kata kunci pencarian atau kategori filter, atau buat postingan baru untuk merekrut anggota tim.
        </p>
        <a href="{{ route('posts.create') }}" class="btn-primary mt-5">
            Buat Postingan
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
                    class="btn"
                >
                    Sebelumnya
                </button>

                {{-- Nomor halaman --}}
                @for ($page = 1; $page <= $posts->lastPage(); $page++)
                    <button
                        type="button"
                        data-feed-page="{{ $page }}"
                        @if ($page === $posts->currentPage()) aria-current="page" @endif
                        class="min-h-10 min-w-10 cursor-pointer rounded-xl border px-3 text-sm font-semibold transition
                            {{ $page === $posts->currentPage()
                                ? 'border-brand bg-brand text-white'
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
                    class="btn"
                >
                    Berikutnya
                </button>

            </div>
        </nav>
    @endif
</div>
