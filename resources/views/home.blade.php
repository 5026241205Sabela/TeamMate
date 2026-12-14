@extends('layouts.app')

@section('title', 'Beranda | TeamMate')

@section('content')
    <header class="page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1>Temukan Rekan Tim Lombamu</h1>
            <p>Jelajahi lowongan tim yang sedang aktif dan terhubung dengan mahasiswa yang mencari rekan.</p>
        </div>
        <div class="flex w-fit items-baseline gap-2 rounded-2xl border border-slate-200 bg-page px-4 py-2.5 sm:block sm:text-right">
            <strong class="block text-2xl leading-tight font-bold text-navy-900 tabular-nums">{{ $posts->total() }}</strong>
            <small class="text-xs font-medium text-slate-500">Postingan aktif</small>
        </div>
    </header>

    <div class="page-body space-y-6">
        @if (session('success') || session('info') || session('error') || $errors->any())
            <x-form.alerts />
        @endif

        {{-- Search & Category Filter Command Bar --}}
        <form
            id="feed-filter-form"
            data-feed-filter
            action="{{ route('posts.latest') }}"
            method="GET"
            class="card space-y-4 p-4 sm:p-5"
        >
            <div class="grid gap-4 md:grid-cols-[1fr_14rem] xl:grid-cols-[1fr_14rem_auto] md:items-end">
                <div>
                    <label for="filter-keyword" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Kata Kunci
                    </label>
                    <input
                        id="filter-keyword"
                        name="q"
                        type="search"
                        placeholder="Cari lomba, topik, atau keahlian..."
                        class="form-input"
                    >
                </div>

                <div>
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Kategori Kompetisi
                    </label>
                    <select id="filter-category" name="category_id" class="form-input">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-2 xl:col-span-1">
                    <button type="submit" class="btn-primary min-h-11 flex-1 px-6 xl:flex-none">
                        Cari
                    </button>
                    <button type="reset" data-feed-reset class="btn min-h-11">
                        Reset
                    </button>
                </div>
            </div>

            @if ($categories->isNotEmpty())
                <div class="-mx-4 flex gap-2 overflow-x-auto border-t border-slate-100 px-4 pt-3.5 sm:mx-0 sm:flex-wrap sm:px-0" role="group" aria-label="Filter cepat kategori">
                    <button type="button" data-category-pill="" aria-pressed="true" class="chip">Semua</button>
                    @foreach ($categories as $category)
                        <button type="button" data-category-pill="{{ $category->category_id }}" aria-pressed="false" class="chip">
                            {{ $category->category_name }}
                        </button>
                    @endforeach
                </div>
            @endif
        </form>

        {{-- Lowongan Tim Terbaru Feed with Shimmer Skeleton --}}
        <section aria-labelledby="active-posts-heading">
            <div class="mb-4 flex items-center justify-between">
                <h2 id="active-posts-heading" class="text-lg font-bold text-navy-900">Lowongan Tim Terbaru</h2>
                <span data-feed-count class="text-xs font-semibold text-slate-500 tabular-nums">{{ $posts->total() }} postingan aktif</span>
            </div>

            <div data-feed-url="{{ route('posts.latest') }}" aria-live="polite" aria-busy="false">
                <div data-feed-skeleton hidden class="grid items-stretch gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    <x-post-skeleton />
                    <x-post-skeleton />
                    <x-post-skeleton />
                </div>

                <div data-feed-target class="grid items-stretch gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @include('posts.partials.latest', ['posts' => $posts])
                </div>
            </div>
        </section>
    </div>
@endsection
