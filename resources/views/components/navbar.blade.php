<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold">Lewati ke konten</a>

<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6" aria-label="Navigasi utama">
        <a href="{{ auth()->check() ? route('home') : route('landing') }}" aria-label="Beranda TeamMate" class="rounded-lg">
            <x-logo />
        </a>

        <button type="button" data-nav-toggle aria-expanded="false" aria-controls="nav-menu" aria-label="Buka menu navigasi" class="flex size-11 cursor-pointer items-center justify-center rounded-xl border border-slate-200 text-navy-900 hover:bg-slate-100 md:hidden">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div id="nav-menu" class="absolute inset-x-0 top-full flex flex-col gap-1 border-b border-slate-200 bg-white px-4 py-3 shadow-lg max-md:hidden md:static md:flex-row md:items-center md:gap-7 md:border-0 md:bg-transparent md:p-0 md:shadow-none">
            <a href="{{ route('landing') }}" class="nav-link">Beranda</a>
            <a href="{{ route('landing') }}#features" class="nav-link">Fitur</a>
            <a href="{{ route('landing') }}#about" class="nav-link">Tentang</a>
            @auth
                <a href="{{ route('home') }}" class="nav-link">Aplikasi</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2 md:mt-0">
                    @csrf
                    <button type="submit" class="btn-secondary w-full md:w-auto">Keluar</button>
                </form>
            @else
                <span class="hidden h-4 w-px bg-slate-200 md:inline-block" aria-hidden="true"></span>
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary mt-2 md:mt-0">Daftar</a>
            @endauth
        </div>
    </nav>
</header>
