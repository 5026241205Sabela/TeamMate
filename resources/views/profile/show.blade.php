@extends('layouts.app')

@section('title', ($isOwnProfile ? 'Profile' : $account->full_name).' | TeamMate')

@section('content')
    @php
        $hasPhoto = $account->hasProfilePhoto();
        $photoUrl = $account->profilePhotoUrl();
        $backUrl = route('home');
    @endphp

    <header class="page-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            @unless ($isOwnProfile)
                <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2160f5] hover:underline">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                    </svg>
                    <span>Kembali ke Home</span>
                </a>
            @endunless
            <h1 class="{{ $isOwnProfile ? '' : 'mt-1.5' }}">
                {{ $isOwnProfile ? 'Student Profile' : 'Profil Mahasiswa' }}
            </h1>
            <p>
                {{ $isOwnProfile
                    ? 'Kelola foto profil, identitas akademik terverifikasi, dan ringkasan postingan kompetisi kamu.'
                    : 'Informasi mahasiswa terverifikasi dan daftar lowongan kompetisi aktif.' }}
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-100 px-3.5 py-1.5 text-xs font-bold text-emerald-900">
            <span class="size-2 rounded-full bg-emerald-600"></span>
            Akun Aktif &amp; Terverifikasi
        </span>
    </header>

    <div class="page-body space-y-6">
        <x-form.alerts
        :error-message="$errors->has('linkedin_url')
        ? 'Terdapat kesalahan pada input LinkedIn. Silakan periksa kembali.'
        : ($errors->has('profile_photo')
            ? 'Terdapat kesalahan pada input foto profil. Silakan periksa kembali.'
            : null)"
        />

        {{-- Profile Hero Card --}}
        <section class="card overflow-hidden p-0">
            <div
                class="pb-8 sm:pb-10"
                style="
                    padding-top: 2.5rem;
                    padding-inline: clamp(2rem, 5vw, 4rem);
                    padding-bottom: 2.5rem;
                "
            >
                {{-- Avatar + Name + Stats Row --}}
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:gap-6">
                        <div class="relative ml-4 sm:ml-6 w-fit">
                            <button
                                type="button"
                                id="profile-avatar-trigger"
                                data-photo-url="{{ $photoUrl ?? '' }}"
                                @disabled(! $hasPhoto)
                                aria-label="Lihat foto profil {{ $account->full_name }}"
                                class="block rounded-full bg-white p-1 shadow-sm ring-1 ring-slate-200 transition {{ $hasPhoto ? 'cursor-pointer hover:ring-2 hover:ring-[#2160f5]' : 'cursor-default' }}"
                            >
                                <span id="profile-avatar-frame" class="block overflow-hidden rounded-full">
                                    <x-avatar :account="$account" size="profile" />
                                </span>
                            </button>
                        </div>

                        <div class="pb-1">
                            <h2 class="text-xl font-bold text-navy-900 sm:text-2xl">{{ $account->full_name }}</h2>
                            <p class="mt-0.5 flex items-center gap-1.5 text-sm text-slate-600">
                                <svg class="size-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 10v6M2 10l10-5 10 5-10 5-10-5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
                                </svg>
                                <span>{{ $account->university ?: 'Universitas belum diisi' }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-7 border-t border-slate-100 pt-5 sm:border-0 sm:pt-0">
                        <div>
                            <p class="font-mono text-xl font-bold text-navy-900 tabular-nums">{{ $activePostsCount }}</p>
                            <p class="text-xs font-medium text-slate-500">Lowongan Aktif</p>
                        </div>
                        <div class="h-8 w-px bg-slate-200"></div>
                        <div>
                            <p class="font-mono text-xl font-bold text-navy-900 tabular-nums">{{ $totalPostsCount }}</p>
                            <p class="text-xs font-medium text-slate-500">Total Postingan</p>
                        </div>
                    </div>
                </div>

                {{-- Upload / Replace / Remove Profile Photo Controls (Own Profile Only) --}}
                @if ($isOwnProfile)
                    <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50/80 p-5 sm:p-6">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-navy-900">Foto Profil</h3>
                                <p id="profile-photo-hint" class="mt-0.5 text-xs text-slate-500">
                                    Format JPG, PNG, atau WEBP (maks. 2 MB). Foto akan tampil di sidebar, postingan, dan halaman profilmu.
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <form
                                    method="POST"
                                    action="{{ route('profile.photo.update') }}"
                                    enctype="multipart/form-data"
                                    class="flex flex-wrap items-center gap-2.5"
                                >
                                    @csrf
                                    <input
                                        id="profile-photo-input"
                                        name="profile_photo"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="sr-only"
                                    >
                                    <label for="profile-photo-input" class="btn-secondary cursor-pointer text-xs">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12" />
                                        </svg>
                                        <span>{{ $hasPhoto ? 'Ganti Foto' : 'Upload Foto' }}</span>
                                    </label>

                                    <button
                                        id="profile-photo-submit"
                                        type="submit"
                                        disabled
                                        class="btn-primary text-xs disabled:cursor-not-allowed disabled:opacity-45"
                                    >
                                        Simpan Foto
                                    </button>
                                </form>

                                @if ($hasPhoto)
                                    <form method="POST" action="{{ route('profile.photo.destroy') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger bg-white text-xs">
                                            Hapus Foto
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Verified Academic & Contact Details --}}
                <dl
                    class="mt-8 grid border-t border-slate-100 pt-8 text-sm"
                    style="
                        grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr));
                        column-gap: 2.5rem;
                        row-gap: 2rem;
                    "
                >
                    <div>
                        <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Email Address</dt>
                        <dd class="mt-1 font-semibold text-navy-900 break-all">
                            <a href="mailto:{{ $account->email }}" class="hover:text-[#2160f5] hover:underline">
                                {{ $account->email }}
                            </a>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Phone Number</dt>
                        <dd class="mt-1 font-mono font-semibold text-navy-900 tabular-nums">
                            {{ $account->phone_number ?: '-' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Universitas</dt>
                        <dd class="mt-1 font-semibold text-navy-900">
                            {{ $account->university ?: '-' }}
                        </dd>
                    </div>

                    {{-- LinkedIn Profile --}}
                    <div>
                        <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            LinkedIn
                        </dt>

                        <dd class="mt-1">
                            @if ($isOwnProfile)
                                <form
                                    method="POST"
                                    action="{{ route('profile.linkedin.update') }}"
                                    class="space-y-2"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex flex-col gap-2 sm:flex-row">
                                        <input
                                            type="url"
                                            name="linkedin_url"
                                            id="linkedin_url"
                                            value="{{ old('linkedin_url', $account->linkedin_url) }}"
                                            placeholder="https://www.linkedin.com/in/username/"
                                            maxlength="2048"
                                            class="form-input min-w-0 flex-1 text-sm"
                                            autocomplete="url"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-primary shrink-0 text-xs"
                                        >
                                            Simpan
                                        </button>
                                    </div>

                                    @error('linkedin_url')
                                        <p class="text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    @if (filled($account->linkedin_url))
                                        <a
                                            href="{{ $account->linkedin_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-block text-xs font-semibold text-[#0A66C2] hover:underline"
                                        >
                                            Lihat profil LinkedIn ↗
                                        </a>
                                    @endif
                                </form>

                            @elseif (filled($account->linkedin_url))
                                <a
                                    href="{{ $account->linkedin_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-sm font-semibold text-[#0A66C2] hover:underline break-all"
                                >
                                    Lihat profil LinkedIn ↗
                                </a>

                            @else
                                <span class="text-sm text-slate-500">
                                    Belum dicantumkan
                                </span>
                            @endif
                        </dd>
                    </div>

                    @if ($isOwnProfile)
                        <div>
                            <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">NIM Mahasiswa</dt>
                            <dd class="mt-1 font-mono font-semibold text-navy-900 tabular-nums">
                                {{ $account->nim ?: '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Email Verified At</dt>
                            <dd class="mt-1 font-mono font-semibold text-navy-900 tabular-nums">
                                {{ $account->email_verified_at ? $account->email_verified_at->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : '-' }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </section>

        {{-- Member's Competition Posts --}}
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-navy-900">
                        {{ $isOwnProfile ? 'Postingan Kompetisi Kamu' : 'Postingan Aktif dari '.$account->full_name }}
                    </h2>
                    <p class="text-xs text-slate-500">
                        {{ $isOwnProfile
                            ? 'Daftar seluruh lowongan tim yang pernah kamu publikasikan.'
                            : 'Lowongan tim kompetisi yang sedang terbuka dari mahasiswa ini.' }}
                    </p>
                </div>

                @if ($isOwnProfile)
                    <a href="{{ route('posts.index') }}" class="text-xs font-semibold text-[#2160f5] hover:underline">
                        Kelola di My Posts &rarr;
                    </a>
                @endif
            </div>

            @if ($posts->isEmpty())
                <div class="card p-8 text-center">
                    <p class="text-sm font-semibold text-navy-900">
                        {{ $isOwnProfile ? 'Kamu belum membuat postingan kompetisi.' : 'Belum ada postingan aktif dari mahasiswa ini.' }}
                    </p>
                    @if ($isOwnProfile)
                        <a href="{{ route('posts.create') }}" class="btn-primary mt-4 text-xs">
                            Create Post
                        </a>
                    @endif
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($posts as $post)
                        @php
                            $posterUrl = $post->posterUrl();
                            $statusBadge = match ($post->post_status) {
                                'active' => ['label' => 'Still Looking', 'classes' => 'bg-[#e6f9ec] text-[#139447]', 'dot' => 'bg-[#139447]'],
                                'closed' => ['label' => 'Done Accepting', 'classes' => 'bg-amber-50 text-amber-800', 'dot' => 'bg-amber-600'],
                                'completed' => ['label' => 'Found a TeamMate', 'classes' => 'bg-sky-50 text-sky-900', 'dot' => 'bg-[#2160f5]'],
                                default => ['label' => ucfirst($post->post_status), 'classes' => 'bg-slate-100 text-slate-700', 'dot' => 'bg-slate-500'],
                            };
                        @endphp

                        <article class="card flex flex-row items-start gap-4 p-4">
                            @if ($posterUrl)
                                <a
                                    href="{{ route('posts.show', $post->post_id) }}"
                                    class="block aspect-[4/5] w-20 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-[#0b1528]"
                                >
                                    <img
                                        src="{{ $posterUrl }}"
                                        alt="Poster {{ $post->title }}"
                                        class="size-full object-contain"
                                        loading="lazy"
                                    >
                                </a>
                            @else
                                <a
                                    href="{{ route('posts.show', $post->post_id) }}"
                                    class="flex aspect-[4/5] w-20 shrink-0 flex-col items-center justify-center gap-1 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400"
                                >
                                    <svg class="size-5 stroke-[1.6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                                        <circle cx="8.5" cy="9.5" r="1.5" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                                    </svg>
                                </a>
                            @endif

                            <div class="min-w-0 flex-1 space-y-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-md bg-navy-900 px-2 py-0.5 text-[11px] font-semibold text-white">
                                        {{ $post->category?->category_name ?? 'Uncategorized' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-bold {{ $statusBadge['classes'] }}">
                                        <span class="size-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                        {{ $statusBadge['label'] }}
                                    </span>
                                    <span class="font-mono text-[11px] font-semibold text-sky-700 tabular-nums">
                                        {{ $post->acceptedMembersCount() }}/{{ $post->neededMembers() }} slot
                                    </span>
                                </div>

                                <h3 class="line-clamp-2 text-sm font-bold text-navy-900">
                                    <a href="{{ route('posts.show', $post->post_id) }}" class="hover:text-[#2160f5]">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <span class="font-mono text-[11px] text-slate-500 tabular-nums">
                                        {{ $post->date_created ? $post->date_created->timezone('Asia/Jakarta')->format('d M Y') : '-' }}
                                    </span>
                                    <a href="{{ route('posts.show', $post->post_id) }}" class="text-xs font-semibold text-[#2160f5] hover:underline">
                                        Lihat Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Social-style Profile Photo Lightbox --}}
    <dialog
        id="profile-photo-lightbox"
        aria-label="Foto profil {{ $account->full_name }}"
        class="m-auto w-full max-w-md border-0 bg-transparent p-4 outline-none backdrop:bg-[#0b1528]/85 backdrop:backdrop-blur-xs"
    >
        <div class="relative overflow-hidden rounded-2xl bg-[#0b1528] shadow-2xl ring-1 ring-white/15">
            <button
                type="button"
                data-close-photo-lightbox
                aria-label="Tutup foto profil"
                class="absolute top-3 right-3 z-10 flex size-9 cursor-pointer items-center justify-center rounded-full bg-[#0b1528]/80 text-white ring-1 ring-white/20 backdrop-blur-xs transition hover:bg-[#0b1528]"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>

            <div id="profile-lightbox-stage" class="flex min-h-[16rem] items-center justify-center bg-[#0b1528]">
                @if ($photoUrl)
                    <img
                        src="{{ $photoUrl }}"
                        alt="Foto profil {{ $account->full_name }}"
                        class="max-h-[75vh] w-full object-contain"
                    >
                @endif
            </div>
        </div>
    </dialog>

    @push('scripts')
        <script>
            (() => {
                const avatarTrigger = document.getElementById('profile-avatar-trigger');
                const lightbox = document.getElementById('profile-photo-lightbox');
                const lightboxStage = document.getElementById('profile-lightbox-stage');
                const closeLightboxBtn = document.querySelector('[data-close-photo-lightbox]');

                const openLightbox = () => {
                    const url = avatarTrigger?.dataset.photoUrl;

                    if (!url || !lightbox || !lightboxStage) {
                        return;
                    }

                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = @js('Foto profil '.$account->full_name);
                    img.className = 'max-h-[75vh] w-full object-contain';
                    lightboxStage.replaceChildren(img);
                    lightbox.showModal();
                };

                avatarTrigger?.addEventListener('click', openLightbox);
                closeLightboxBtn?.addEventListener('click', () => lightbox?.close());
                lightbox?.addEventListener('click', (event) => {
                    if (event.target === lightbox) {
                        lightbox.close();
                    }
                });

                @if ($isOwnProfile)
                    const photoInput = document.getElementById('profile-photo-input');
                    const photoSubmit = document.getElementById('profile-photo-submit');
                    const photoHint = document.getElementById('profile-photo-hint');
                    const avatarFrame = document.getElementById('profile-avatar-frame');
                    let previewObjectUrl = null;

                    photoInput?.addEventListener('change', () => {
                        const file = photoInput.files?.[0];

                        if (previewObjectUrl) {
                            URL.revokeObjectURL(previewObjectUrl);
                            previewObjectUrl = null;
                        }

                        if (!file) {
                            if (photoSubmit) {
                                photoSubmit.disabled = true;
                            }
                            return;
                        }

                        previewObjectUrl = URL.createObjectURL(file);

                        if (avatarFrame) {
                            const img = document.createElement('img');
                            img.src = previewObjectUrl;
                            img.alt = 'Preview foto profil baru';
                            img.className = 'aspect-square shrink-0 rounded-full object-cover ring-1 ring-slate-200/80';

                            img.style.width = 'clamp(5.5rem, 10vw, 7.5rem)';
                            img.style.height = 'clamp(5.5rem, 10vw, 7.5rem)';
                            avatarFrame.replaceChildren(img);
                        }

                        if (avatarTrigger) {
                            avatarTrigger.dataset.photoUrl = previewObjectUrl;
                            avatarTrigger.disabled = false;
                            avatarTrigger.classList.remove('cursor-default');
                            avatarTrigger.classList.add('cursor-pointer', 'hover:ring-2', 'hover:ring-[#2160f5]');
                        }

                        if (photoHint) {
                            photoHint.textContent = `File siap disimpan: ${file.name} (${(file.size / 1024).toFixed(0)} KB). Klik "Simpan Foto" untuk menerapkan.`;
                        }

                        if (photoSubmit) {
                            photoSubmit.disabled = false;
                        }
                    });
                @endif
            })();
        </script>
    @endpush
@endsection
