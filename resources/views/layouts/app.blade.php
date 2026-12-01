<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TeamMate')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #0b1528;
            --navy-border: #1e2d47;
            --blue: #2160f5;
            --page: #f6f8fc;
            --text: #172033;
            --muted: #8b98ad;
            --line: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: var(--font-sans);
            color: var(--text);
            background: var(--page);
        }

        .app-shell { min-height: 100vh; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            width: 256px;
            color: #fff;
            background: var(--navy);
            border-right: 1px solid var(--navy-border);
        }

        .brand {
            display: flex;
            align-items: center;
            min-height: 80px;
            padding: 0 22px;
            border-bottom: 1px solid var(--navy-border);
            color: #fff;
            text-decoration: none;
        }

        .sidebar-nav { padding: 18px 12px; }

        .create-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin: 0 4px 16px;
            padding: 12px;
            border-radius: 12px;
            color: white;
            background: var(--blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: transform 180ms cubic-bezier(0.16, 1, 0.3, 1), background-color 180ms, box-shadow 180ms;
        }

        .create-link:hover {
            background: #1b52d4;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -8px rgba(33, 96, 245, 0.65);
        }

        .create-link:active {
            transform: scale(0.97);
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 4px 0;
            padding: 11px 13px;
            border-radius: 11px;
            color: #9aa8bd;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 180ms, color 180ms;
        }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        .sidebar-nav .nav-link.active {
            color: white;
            background: var(--blue);
            font-weight: 600;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .notification-badge {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: #f43f46;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .nav-spacer { flex: 1; }

        .profile-block {
            padding: 20px 16px 24px;
            border-top: 1px solid var(--navy-border);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .avatar {
            display: grid;
            place-items: center;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: white;
            background: #079b72;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-name { font-size: 13px; line-height: 1.4; font-weight: 600; color: #fff; }
        .profile-meta { color: #91a0b5; font-size: 12px; margin-top: 2px; }

        .logout-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #9aa8bd;
            text-decoration: none;
            font: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: color 150ms;
        }

        .logout-link:hover { color: #fff; }

        .main-content {
            min-height: 100vh;
            margin-left: 256px;
        }

        .page-header {
            padding: 24px 32px 22px;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .page-header h1 {
            margin: 0 0 6px;
            font-family: var(--font-display);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.25;
            color: #0f1f3d;
        }

        .page-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .page-body {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 32px;
        }

        .form-card {
            margin-bottom: 24px;
            padding: 25px 24px 27px;
            border-radius: 17px;
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 1px 2px rgba(15, 31, 61, 0.04);
        }

        .field-label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #0f1f3d;
        }

        .required { color: #ef4444; }

        .form-control {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 11px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            color: #1e293b;
            background: #fff;
            font: inherit;
            font-size: 14px;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.16);
        }

        .form-control::placeholder { color: #94a3b8; }
        select.form-control { color: #1e293b; }
        textarea.form-control { min-height: 108px; resize: vertical; line-height: 1.6; }

        .field-group { margin-bottom: 19px; }
        .field-group:last-child { margin-bottom: 0; }

        .upload-box {
            display: flex;
            min-height: 164px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            padding: 20px;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            color: #334155;
            background: #f8fafc;
            transition: border-color 180ms, background-color 180ms;
        }

        .upload-box:hover {
            border-color: #2160f5;
            background: #eef3fb;
        }

        .upload-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            color: #2160f5;
            background: #e0ecff;
        }

        .upload-main { font-size: 14px; font-weight: 600; color: #0f1f3d; }
        .upload-help { color: #64748b; font-size: 12px; }
        .file-input { display: none; }

        .error-text {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
            font-weight: 500;
        }

        .alert {
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success { color: #166534; background: #dcfce7; border: 1px solid #bbf7d0; }
        .alert-error { color: #991b1b; background: #fee2e2; border: 1px solid #fecaca; }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-bottom: 20px;
        }

        .mobile-logout { display: none; }

        @media (max-width: 760px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .brand { min-height: 62px; justify-content: space-between; padding: 0 16px; }
            .mobile-logout { display: inline-flex; }
            .sidebar-nav { display: flex; flex-wrap: nowrap; align-items: center; gap: 6px; overflow-x: auto; padding: 10px 12px; }
            .sidebar-nav .nav-link { display: inline-flex; flex-shrink: 0; margin: 0; padding: 8px 12px; white-space: nowrap; }
            .sidebar-nav .create-link { flex-shrink: 0; margin: 0; padding: 8px 14px; white-space: nowrap; }
            .nav-spacer, .profile-block { display: none; }
            .main-content { margin-left: 0; }
            .page-header { padding: 20px 16px; }
            .page-header h1 { font-size: 21px; }
            .page-body { padding: 20px 14px; }
            .form-card { padding: 20px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $currentAccount = auth()->user();
    $accountName = $currentAccount?->full_name ?? 'Student Member';
    $notificationCount = 0;

    if ($currentAccount && method_exists($currentAccount, 'notifications')) {
        try {
            $notificationCount = $currentAccount->notifications()->count();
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

<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <a href="{{ $currentAccount?->isAdmin() ? route('admin.verifications.index') : route('home') }}" aria-label="TeamMate Home" class="text-white no-underline">
                <x-logo theme="dark" />
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="mobile-logout">
                    @csrf
                    <button type="submit" class="logout-link">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            @endauth
        </div>

        <nav class="sidebar-nav" aria-label="Sidebar Navigation">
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
                    <span>Semua Pendaftar</span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'pending' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'pending']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>
                    <span>Menunggu Review</span>
                    @if ($adminPendingAccountsCount > 0)
                        <span class="notification-badge">{{ $adminPendingAccountsCount }}</span>
                    @endif
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'approved' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'approved']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                    </svg>
                    <span>Disetujui (Valid)</span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.verifications.*') && $activeStatus === 'rejected' ? 'active' : '' }}" href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9l-6 6M9 9l6 6" />
                    </svg>
                    <span>Ditolak (Tidak Valid)</span>
                </a>

                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                    <span>Report List</span>
                    @if ($adminPendingReportsCount > 0)
                        <span class="notification-badge">{{ $adminPendingReportsCount }}</span>
                    @endif
                </a>
            @else
                <a class="create-link" href="{{ route('posts.create') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Create Post</span>
                </a>

                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5z" />
                    </svg>
                    <span>Home</span>
                </a>

                <a class="nav-link {{ request()->routeIs('posts.index', 'posts.edit') || (request()->routeIs('posts.show') && ($isOwner ?? false)) ? 'active' : '' }}" href="{{ route('posts.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="4" width="16" height="16" rx="2.5" />
                        <path stroke-linecap="round" d="M8 9h8M8 13h8M8 17h5" />
                    </svg>
                    <span>My Posts</span>
                </a>

                <a class="nav-link {{ request()->routeIs('join-requests.*') ? 'active' : '' }}" href="{{ route('join-requests.index') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6M16 11h6" />
                    </svg>
                    <span>Requests</span>
                </a>

                <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}" title="Notifications">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 1 1-6 0" />
                    </svg>
                    <span>Notifications</span>
                    @if ($notificationCount > 0)
                        <span class="notification-badge">{{ $notificationCount }}</span>
                    @endif
                </a>

                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}" title="Profile">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 1 0-16 0" />
                    </svg>
                    <span>Profile</span>
                </a>
            @endif
        </nav>

        <div class="nav-spacer"></div>

        <div class="profile-block">
            <div class="profile">
                <div class="avatar">{{ $initials }}</div>
                <div>
                    <div class="profile-name">{{ $accountName }}</div>
                    <div class="profile-meta">{{ $currentAccount?->nim ?? $currentAccount?->email ?? 'Active Member' }}</div>
                </div>
            </div>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-link">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <a class="logout-link" href="{{ route('landing') }}">
                    <span>Back to Landing</span>
                </a>
            @endauth
        </div>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
