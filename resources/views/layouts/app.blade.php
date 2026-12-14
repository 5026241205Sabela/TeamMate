<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'TeamMate')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-page font-sans text-slate-800 antialiased">
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold">Lewati ke konten</a>
@php
    $currentAccount = auth()->user();
    $accountName = $currentAccount?->full_name ?? 'Mahasiswa';
    $notificationCount = 0;

    if ($currentAccount && ! $currentAccount->isAdmin() && method_exists($currentAccount, 'notifications')) {
        try {
            $notificationCount = $currentAccount->notifications()
                ->where('is_read', false)
                ->count();
        } catch (\Throwable) {
            $notificationCount = 0;
        }
    }

    $initials = collect(explode(' ', trim($accountName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'TM';
@endphp

<div>
    <aside id="app-sidebar" class="sidebar">
        <div class="brand">
            <a href="{{ $currentAccount?->isAdmin() ? route('admin.verifications.index') : route('home') }}" aria-label="Beranda TeamMate" class="rounded-lg">
                <x-logo theme="dark" />
            </a>
        </div>

        <nav class="sidebar-nav" aria-label="Navigasi utama">
            @if ($currentAccount?->isAdmin())
                @php
                    $activeStatus = request()->query('status', 'all');
                    $adminPendingAccountsCount = $pendingCount ?? 0;
                    $adminPendingReportsCount = $pendingPostsCount ?? 0;

                    try {
                        if (! isset($pendingCount)) {
                            $adminPendingAccountsCount = \App\Models\Account::query()
                                ->where('role', '!=', 'admin')
                                ->where('verification_status', 'pending')
                                ->count();
                        }

                        if (! isset($pendingPostsCount)) {
                            $adminPendingReportsCount = \App\Models\Post::query()
                                ->whereHas('reports', fn (\Illuminate\Database\Eloquent\Builder $query) => $query->where('report_status', 'pending'))
                                ->count();
                        }
                    } catch (\Throwable) {
                        $adminPendingAccountsCount = 0;
                        $adminPendingReportsCount = 0;
                    }
                @endphp

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'all' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'all']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Semua <span class="nav-extra">Pendaftar</span></span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'pending' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'pending']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>
                    <span>Menunggu <span class="nav-extra">Ditinjau</span></span>
                    @if ($adminPendingAccountsCount > 0)
                        <span class="notification-badge">{{ $adminPendingAccountsCount }}</span>
                    @endif
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'approved' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'approved']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                    </svg>
                    <span>Disetujui <span class="nav-extra">(Valid)</span></span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'rejected' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9l-6 6M9 9l6 6" />
                    </svg>
                    <span>Ditolak <span class="nav-extra">(Tidak Valid)</span></span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                    <span>Laporan <span class="nav-extra">Masuk</span></span>
                    @if ($adminPendingReportsCount > 0)
                        <span class="notification-badge">{{ $adminPendingReportsCount }}</span>
                    @endif
                </a>
            @else
                <a class="create-link" href="{{ route('posts.create') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Buat <span class="nav-extra">Postingan</span></span>
                </a>

                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5z" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a class="nav-link {{ request()->routeIs('posts.index', 'posts.edit') || (request()->routeIs('posts.show') && ($isOwner ?? false)) ? 'active' : '' }}" href="{{ route('posts.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.5h9M7.5 12h9M7.5 15.5h5.5" />
                    </svg>
                    <span>Postingan <span class="nav-extra">Saya</span></span>
                </a>

                <a class="nav-link {{ request()->routeIs('join-requests.*') ? 'active' : '' }}" href="{{ route('join-requests.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h5.5l1.5 2.5h4L15.5 13H21" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 4h13L21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-6l2.5-9z" />
                    </svg>
                    <span>Permintaan</span>
                </a>

                <form method="POST" action="{{ route('notifications.read') }}" class="notification-form" data-no-loading>
                    @csrf
                    <button type="submit" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" title="Notifikasi">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 9.5a6.5 6.5 0 1 1 13 0v3.8c0 .8.4 1.5 1 2L21 16.8H3l1.5-1.5c.6-.5 1-1.2 1-2V9.5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 17a2.5 2.5 0 0 0 5 0" />
                        </svg>
                        <span>Notifikasi</span>
                        @if ($notificationCount > 0)
                            <span class="notification-badge">{{ $notificationCount }}</span>
                        @endif
                    </button>
                </form>
            @endif
        </nav>

        <div class="profile-block">
            <a
                href="{{ $currentAccount?->isAdmin() ? route('admin.verifications.index') : route('profile.show') }}"
                class="profile {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                title="Buka detail & pengaturan profil"
            >
                @if ($currentAccount?->profilePhotoUrl())
                    <img
                        src="{{ $currentAccount->profilePhotoUrl() }}"
                        alt="Foto profil {{ $accountName }}"
                        class="profile-avatar"
                    >
                @else
                    <span class="profile-avatar">{{ $initials }}</span>
                @endif
                <span class="profile-text min-w-0">
                    <span class="block truncate text-[13px] font-semibold text-white">{{ $accountName }}</span>
                    <span class="block truncate text-xs text-slate-400">{{ $currentAccount?->nim ?? $currentAccount?->email ?? 'Anggota Aktif' }}</span>
                </span>
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}" data-no-loading onsubmit="return ! matchMedia('(max-width: 1023px)').matches || confirm('Keluar dari akun?')">
                    @csrf
                    <button type="submit" class="logout-link" title="Keluar">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                        </svg>
                        <span class="logout-text">Keluar</span>
                    </button>
                </form>
            @else
                <a class="logout-link" href="{{ route('landing') }}">
                    <span>Ke Halaman Depan</span>
                </a>
            @endauth
        </div>
    </aside>

    <main id="main-content" class="main-content">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
