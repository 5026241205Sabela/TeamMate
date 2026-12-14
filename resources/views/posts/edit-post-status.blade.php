@extends('layouts.app')

@section('title', 'Ubah Postingan | TeamMate')

@section('content')
    @php
        $posterUrl = $post->posterUrl();
        $currentStatus = old('status', $post->post_status);
    @endphp

    <header class="page-header">
        <a href="{{ route('posts.index') }}" class="back-link">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            <span>Kembali ke Postingan Saya</span>
        </a>
        <h1>Ubah Postingan</h1>
        <p>Perbarui status rekrutmen postinganmu.</p>
    </header>

    <section class="page-body">
        <div class="mx-auto max-w-3xl space-y-6">
            <x-form.alerts />

            <div class="card flex items-center gap-4 p-5">
                @if ($posterUrl)
                    <img
                        class="size-20 shrink-0 rounded-xl border border-slate-200 object-cover"
                        src="{{ $posterUrl }}"
                        alt="Poster {{ $post->title }}"
                    >
                @else
                    <div class="flex size-20 shrink-0 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400">
                        <svg class="size-6 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2.5" />
                            <circle cx="8.5" cy="9.5" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                        </svg>
                    </div>
                @endif

                <div class="min-w-0">
                    <span class="rounded-md bg-navy-50 px-2.5 py-0.5 text-xs font-semibold text-brand">
                        {{ $post->category?->category_name ?? 'Tanpa Kategori' }}
                    </span>
                    <h2 class="mt-1.5 truncate text-base font-bold text-navy-900">{{ $post->title }}</h2>
                    <p class="mt-0.5 font-mono text-xs text-slate-500 tabular-nums">
                        Dibuat {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                    </p>
                </div>
            </div>

            <form
                class="card space-y-4 p-6"
                method="POST"
                action="{{ route('posts.update-status', $post->post_id) }}"
            >
                @csrf
                @method('PATCH')

                <h2 class="text-base font-bold text-navy-900">Status Postingan</h2>

                @php
                    $isQuotaFull = $post->remainingSlots() <= 0;
                    $options = [
                        [
                            'value' => 'active',
                            'title' => 'Masih Mencari',
                            'desc' => $isQuotaFull && $post->post_status !== 'active'
                                ? "Kuota anggota sudah penuh ({$post->acceptedMembersCount()}/{$post->neededMembers()}), sehingga status tidak dapat dibuka kembali."
                                : 'Postingan tetap tampil dan menerima permintaan bergabung.',
                            'disabled' => $isQuotaFull && $post->post_status !== 'active',
                        ],
                        [
                            'value' => 'closed',
                            'title' => 'Pendaftaran Ditutup',
                            'desc' => 'Berhenti menerima permintaan baru, tetapi postingan tetap tampil.',
                            'disabled' => false,
                        ],
                        [
                            'value' => 'completed',
                            'title' => 'Tim Terbentuk',
                            'desc' => 'Tandai tim sudah lengkap. Postingan akan terhapus otomatis setelah 2 hari.',
                            'disabled' => false,
                        ],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach ($options as $opt)
                        @php
                            $isSelected = $currentStatus === $opt['value'];
                            $isDisabled = $opt['disabled'];
                        @endphp
                        <label
                            @class([
                                'flex items-start gap-3.5 rounded-2xl border-2 p-4 transition',
                                'cursor-not-allowed border-slate-200 bg-slate-50 opacity-60' => $isDisabled,
                                'cursor-pointer border-slate-200 bg-white hover:border-slate-300 has-checked:border-brand has-checked:bg-navy-50/70' => ! $isDisabled,
                            ])
                        >
                            <input
                                type="radio"
                                name="status"
                                value="{{ $opt['value'] }}"
                                @checked($isSelected)
                                @disabled($isDisabled)
                                @if (! $isDisabled) required @endif
                                class="mt-1 size-4 shrink-0 accent-brand"
                            >
                            <div>
                                <div class="text-sm font-bold text-navy-900">{{ $opt['title'] }}</div>
                                <div class="mt-0.5 text-xs leading-relaxed text-slate-600">{{ $opt['desc'] }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('status')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('posts.index') }}" class="btn">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </section>
@endsection
