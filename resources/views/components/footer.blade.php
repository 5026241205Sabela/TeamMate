<footer class="border-t border-slate-200 bg-ink text-slate-300">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <a href="{{ auth()->check() ? route('home') : route('landing') }}" aria-label="Beranda TeamMate">
                <x-logo theme="dark" />
            </a>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">
                Platform kolaborasi terverifikasi KTM yang mempertemukan mahasiswa lintas jurusan untuk membentuk tim kompetisi dan riset akademik.
            </p>
        </div>

        <div>
            <h3 class="text-xs font-semibold tracking-wider text-sky-300 uppercase">Navigasi</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('landing') }}" class="transition-colors hover:text-white">Beranda</a></li>
                <li><a href="{{ route('landing') }}#features" class="transition-colors hover:text-white">Fitur</a></li>
                <li><a href="{{ route('landing') }}#about" class="transition-colors hover:text-white">Tentang</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-xs font-semibold tracking-wider text-sky-300 uppercase">Akun</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @auth
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-white">Aplikasi</a></li>
                    <li><a href="{{ route('posts.create') }}" class="transition-colors hover:text-white">Buat Postingan</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="transition-colors hover:text-white">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="transition-colors hover:text-white">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} TeamMate. Hak cipta dilindungi.
    </div>
</footer>
