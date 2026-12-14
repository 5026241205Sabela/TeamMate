@extends('layouts.guest')

@section('content')
    @php
        $openRegisterTab =
            request()->query('tab') === 'register' ||
            old('name') !== null ||
            old('student_id') !== null ||
            old('university') !== null ||
            old('phone') !== null ||
            $errors->hasAny(['name', 'email', 'phone', 'university', 'student_id', 'ktm', 'password_confirmation']);
    @endphp

    {{-- Hero + One-Page Login & Register Command Dock --}}
    <section id="home" class="hero-dark relative isolate overflow-hidden">
        <div class="hero-aurora" aria-hidden="true"></div>
        <div
            class="mx-auto grid max-w-6xl items-start gap-10 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-[1.08fr_0.92fr] lg:gap-14 lg:py-20">
            <div class="min-w-0 lg:sticky lg:top-24">
                <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-sky-100">
                    <span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Mahasiswa terverifikasi KTM
                </p>

                <h1
                    class="max-w-xl text-4xl leading-[1.1] font-extrabold tracking-tight text-balance sm:text-5xl lg:text-6xl lg:leading-[1.05] !text-white">
                    Temukan <span class="text-gradient">Rekan Tim</span> Terbaikmu
                </h1>

                <p class="mt-5 max-w-[54ch] text-base leading-relaxed text-slate-300 sm:text-lg">
                    TeamMate merupakan platform yang mempertemukan mahasiswa dari berbagai jurusan dan perguruan tinggi
                    untuk membentuk tim kompetisi, menemukan rekan dengan keahlian yang sesuai, serta berkolaborasi dalam
                    berbagai perlombaan dan kegiatan akademik.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('register') }}" data-auth-switch="register" class="btn-primary px-6 py-3">
                        Mulai Sekarang
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="#features" class="btn-ghost px-6 py-3">Jelajahi Peluang</a>
                </div>

                {{-- Live Team Roster Blueprint --}}
                <div class="mt-10 rounded-3xl border border-white/10 bg-white p-5 shadow-2xl shadow-black/40 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-semibold text-navy-900">Kompetisi Lomba</span>
                        </div>
                        <span
                            class="rounded-md bg-navy-900 px-2.5 py-1 text-[11px] font-semibold text-white">Teknologi</span>
                    </div>

                    <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div>
                            <h2 class="text-lg font-bold text-navy-900">Hackathon Nasional 2026</h2>
                            <p class="mt-1 text-sm text-slate-600">Mencari 2 anggota: UI/UX Designer &amp; Backend
                                Developer.</p>
                        </div>
                        <span class="shrink-0 font-mono text-xs font-semibold text-sky-700 tabular-nums">3 / 5 slot
                            terisi</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-1.5">
                        @foreach (['Laravel', 'Figma', 'System Design', 'Pitching'] as $skill)
                            <span
                                class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-navy-800">{{ $skill }}</span>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center -space-x-2">
                                @foreach ([['SD', 'bg-navy-900'], ['BS', 'bg-sky-600'], ['RA', 'bg-navy-700']] as [$code, $bg])
                                    <span
                                        class="slot-pop flex size-8 items-center justify-center rounded-full border-2 border-white {{ $bg }} text-[11px] font-bold text-white"
                                        style="--i: {{ $loop->index }}">
                                        {{ $code }}
                                    </span>
                                @endforeach
                                @foreach (range(1, 2) as $open)
                                    <span
                                        class="slot-pop flex size-8 items-center justify-center rounded-full border-2 border-dashed border-sky-400 bg-white text-[11px] font-semibold text-sky-700"
                                        style="--i: {{ 2 + $open }}">
                                        +
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-200">
                            <div class="slot-fill h-full rounded-full bg-sky-500" style="--fill: 0.6"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- One-page Login & Register Panel --}}
            <div id="auth-panel" class="card min-w-0 scroll-mt-24 rounded-3xl p-5 shadow-xl shadow-navy-900/10 sm:p-8" data-auth-tabs
                data-default-tab="{{ $openRegisterTab ? 'register' : 'login' }}">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <x-logo size="sm" />
                    <span class="rounded-md bg-navy-50 px-2.5 py-1 text-xs font-semibold text-navy-800">
                        Portal Mahasiswa
                    </span>
                </div>

                <div role="tablist" aria-label="Pilih Masuk atau Daftar"
                    class="segmented mt-5">
                    <button type="button" role="tab" id="tab-login" aria-controls="panel-login"
                        aria-selected="{{ $openRegisterTab ? 'false' : 'true' }}" data-auth-tab="login"
                        class="segmented-item text-sm">
                        Masuk
                    </button>
                    <button type="button" role="tab" id="tab-register" aria-controls="panel-register"
                        aria-selected="{{ $openRegisterTab ? 'true' : 'false' }}" data-auth-tab="register"
                        class="segmented-item text-sm">
                        Daftar
                    </button>
                </div>

                <x-form.alerts class="mt-5" />

                {{-- Login Form Panel --}}
                <div id="panel-login" role="tabpanel" aria-labelledby="tab-login" data-auth-panel="login"
                    @if ($openRegisterTab) hidden @endif class="mt-6">
                    <div>
                        <h2 class="text-xl font-bold text-navy-900">Masuk ke Akunmu</h2>
                        <p class="mt-1 text-sm text-slate-600">Silakan masuk ke akunmu untuk mengakses halaman utama dan
                            menemukan tim kompetisi yang tersedia.</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4" novalidate>
                        @csrf

                        <x-form.input name="login" label="NIM / Email" type="text"
                            placeholder="Masukkan NIM atau email terdaftar" autocomplete="username" required />
                        <x-form.input id="login-password" name="password" label="Kata Sandi" type="password" placeholder="Masukkan kata sandi"
                            autocomplete="current-password" required />

                        <div class="flex items-center justify-between text-sm">
                            <label for="remember" class="flex cursor-pointer items-center gap-2 text-slate-600">
                                <input id="remember" name="remember" type="checkbox" value="1"
                                    @checked(old('remember')) class="size-4 rounded border-slate-300 accent-navy-900">
                                Ingat saya
                            </label>
                            <a href="{{ route('password.request') }}" class="text-link">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="btn-primary w-full py-3">
                            Masuk
                        </button>
                    </form>

                    <p class="mt-5 text-center text-sm text-slate-600">
                        Belum punya akun mahasiswa?
                        <button type="button" data-auth-switch="register" class="text-link cursor-pointer">Buat akun
                            baru</button>
                    </p>
                </div>

                {{-- Register Form Panel --}}
                <div id="panel-register" role="tabpanel" aria-labelledby="tab-register" data-auth-panel="register"
                    @unless ($openRegisterTab) hidden @endunless class="mt-6">
                    <div>
                        <h2 class="text-xl font-bold text-navy-900">Buat Akun Mahasiswa</h2>
                        <p class="mt-1 text-sm text-slate-600">Daftarkan diri dan lengkapi informasi akademik untuk mulai
                            menemukan rekan tim serta bergabung dalam berbagai kompetisi mahasiswa.</p>
                    </div>

                    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data"
                        class="mt-5 space-y-4" novalidate>
                        @csrf

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-form.input name="name" label="Nama Lengkap" placeholder="Budi Santoso"
                                autocomplete="name" required />
                            <x-form.input name="email" label="Alamat Email" type="email"
                                placeholder="nama@contoh.com" autocomplete="email" required />
                            <x-form.input name="phone" label="Nomor Telepon" type="tel" inputmode="numeric" placeholder="081234567890"
                                autocomplete="tel" required>
                                <x-slot:hint>Angka saja (9–15 digit), tanpa + atau spasi.</x-slot:hint>
                            </x-form.input>
                            <x-form.input name="university" label="Perguruan Tinggi" placeholder="Universitas Indonesia"
                                required />
                            <x-form.input name="student_id" label="NIM" inputmode="numeric" placeholder="2201234567" required>
                                <x-slot:hint>Angka saja (6–20 digit).</x-slot:hint>
                            </x-form.input>
                            <x-form.input name="ktm" label="Unggah KTM" type="file" accept=".pdf,.jpg,.jpeg,.png"
                                required>
                                <x-slot:hint>Format PDF, JPG, atau PNG. Maks. 2 MB.</x-slot:hint>
                            </x-form.input>
                            <x-form.input id="register-password" name="password" label="Kata Sandi" type="password"
                                placeholder="Minimal 8 karakter" autocomplete="new-password" required />
                            <x-form.input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password"
                                placeholder="Ulangi kata sandi" autocomplete="new-password" required />
                        </div>

                        <button type="submit" class="btn-primary w-full py-3">
                            Daftar &amp; Masuk
                        </button>
                    </form>

                    <p class="mt-5 text-center text-sm text-slate-600">
                        Sudah punya akun?
                        <button type="button" data-auth-switch="login" class="text-link cursor-pointer">Masuk
                            sekarang</button>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="border-b border-slate-200/80 bg-white py-16 sm:py-20" aria-labelledby="steps-heading">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 id="steps-heading" class="text-center text-3xl font-extrabold text-navy-900 sm:text-4xl">Tiga Langkah Menuju Tim</h2>
            <ol class="mt-10 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Daftar &amp; verifikasi', 'Isi data akademik dan unggah KTM. Admin memeriksa datamu, lalu kamu mengaktifkan akun lewat email.'],
                    ['Cari atau buat lowongan', 'Jelajahi postingan kompetisi yang sedang aktif, atau terbitkan sendiri kebutuhan anggota timmu.'],
                    ['Bentuk tim &amp; bertanding', 'Kirim permintaan bergabung, terima anggota yang cocok, dan siapkan kompetisi bersama.'],
                ] as [$stepTitle, $stepText])
                    <li class="card card-interactive scroll-reveal">
                        <span class="step-number" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 text-lg font-bold text-navy-900">{!! $stepTitle !!}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $stepText }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Features (Editorial Hairline Ledger — no generic icon card grid) --}}
    <section id="features" class="scroll-mt-20 py-16 sm:py-24">
        <div class="mx-auto max-w-6xl space-y-10 px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-navy-900">Fitur Unggulan</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Platform kolaborasi mahasiswa yang memudahkan pencarian rekan tim, pembentukan tim kompetisi, dan proses
                    rekrutmen anggota berdasarkan keahlian serta kebutuhan masing-masing tim.
                </p>
            </div>

            @php
                $features = [
                    [
                        'key' => 'teammates',
                        'title' => 'Cari Rekan Tim',
                        'description' =>
                            'Temukan rekan satu tim berdasarkan keahlian, universitas, dan posisi yang dibutuhkan untuk mengikuti kompetisi.',
                    ],
                    [
                        'key' => 'competitions',
                        'title' => 'Ikuti Kompetisi',
                        'description' =>
                            'Jelajahi berbagai peluang kompetisi aktif di bidang teknologi, bisnis, desain, dan sosial yang sesuai dengan minat dan kemampuanmu.',
                    ],
                    [
                        'key' => 'team',
                        'title' => 'Bangun Timmu',
                        'description' =>
                            'Publikasikan kebutuhan anggota tim dengan informasi lengkap, poster kompetisi, kriteria kandidat, serta pengelolaan status rekrutmen.',
                    ],
                    [
                        'key' => 'connect',
                        'title' => 'Perluas Koneksi',
                        'description' =>
                            'Bangun koneksi dan kolaborasi dengan mahasiswa dari berbagai jurusan dan perguruan tinggi untuk memperluas jaringan serta mengembangkan potensi bersama.',
                    ],
                ];
            @endphp

            <ul class="grid gap-4 sm:grid-cols-2">
                @foreach ($features as $feature)
                    <li class="card card-interactive scroll-reveal">
                        <div>
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-sky-100 to-navy-100 text-brand">
                                @switch($feature['key'])
                                    @case('teammates')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="10.5" cy="10.5" r="5.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4.2-4.2" />
                                            <circle cx="10.5" cy="9" r="1.6" fill="#38bdf8" stroke="none" />
                                            <path stroke-linecap="round" d="M7.8 13.4c.7-1.1 1.7-1.6 2.7-1.6s2 .5 2.7 1.6" />
                                        </svg>
                                        @break
                                    @case('competitions')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 6H4.5a1.5 1.5 0 0 0-1.5 1.5V9a3 3 0 0 0 3 3H7M17 6h2.5A1.5 1.5 0 0 1 21 7.5V9a3 3 0 0 1-3 3h-1" />
                                            <circle cx="12" cy="8.5" r="1.4" fill="#38bdf8" stroke="none" />
                                        </svg>
                                        @break
                                    @case('team')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <rect x="3" y="4" width="14" height="16" rx="2.5" />
                                            <path stroke-linecap="round" d="M7 9h6M7 13h4" />
                                            <circle cx="18" cy="16" r="3.5" fill="#eef3fb" stroke="#2160f5" />
                                            <path stroke-linecap="round" d="M18 14.4v3.2M16.4 16h3.2" stroke="#0284c7" />
                                        </svg>
                                        @break
                                    @default
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="9" cy="8" r="3" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19a5.5 5.5 0 0 1 11 0" />
                                            <circle cx="16.5" cy="9.5" r="2.5" stroke="#0284c7" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 14.5A4.5 4.5 0 0 1 21 19" stroke="#0284c7" />
                                        </svg>
                                @endswitch
                            </span>
                            <h3 class="mt-5 text-base font-bold text-navy-900">{{ $feature['title'] }}</h3>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- About TeamMate --}}
    <section id="about" class="scroll-mt-20 border-t border-slate-200/80 bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-6xl items-start gap-12 px-4 sm:px-6 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-navy-900">Tentang TeamMate</h2>
                <p class="mt-4 max-w-[62ch] leading-relaxed text-slate-600">
                    Banyak mahasiswa memiliki ide dan semangat untuk berkompetisi, namun kesulitan menemukan rekan tim
                    dengan keahlian yang saling melengkapi. TeamMate hadir sebagai wadah untuk mempertemukan mahasiswa
                    lintas jurusan dan universitas agar dapat membentuk tim yang solid.
                </p>
                <p class="mt-4 max-w-[62ch] leading-relaxed text-slate-600">
                    Tujuan kami adalah mendorong kolaborasi, meningkatkan partisipasi mahasiswa dalam kompetisi, dan
                    membantu setiap mahasiswa berkembang bersama tim yang tepat.
                </p>
            </div>

            <dl class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-page">
                @foreach ([
                    ['cross', 'Kolaborasi Lintas Disiplin', 'Menghubungkan mahasiswa dari berbagai bidang, seperti teknik, bisnis, desain, dan riset, untuk membentuk tim dengan kompetensi yang saling melengkapi.'],
                    ['ktm', 'Verifikasi Kartu Tanda Mahasiswa', 'Mewajibkan setiap pendaftar mencantumkan NIM dan mengunggah Kartu Tanda Mahasiswa (KTM) sebagai upaya menjaga keamanan dan kredibilitas komunitas.'],
                    ['status', 'Manajemen Status Lowongan', 'Memungkinkan ketua tim mengelola status rekrutmen secara fleksibel dengan pilihan Masih Mencari, Pendaftaran Ditutup, dan Tim Terbentuk sesuai perkembangan kebutuhan tim.'],
                ] as [$pillarIcon, $term, $detail])
                    <div class="flex items-start gap-3.5 p-5">
                        <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-lg bg-white text-brand ring-1 ring-slate-200">
                            @if ($pillarIcon === 'cross')
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="6" cy="6" r="2.5" />
                                    <circle cx="18" cy="6" r="2.5" />
                                    <circle cx="12" cy="18" r="2.5" />
                                    <path stroke-linecap="round" d="M8.5 6h7M7.3 8.2l3.4 7.6M16.7 8.2l-3.4 7.6" />
                                </svg>
                            @elseif ($pillarIcon === 'ktm')
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                </svg>
                            @else
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h10M4 12h16M4 17h12" />
                                    <circle cx="17" cy="7" r="2" fill="#38bdf8" stroke="none" />
                                </svg>
                            @endif
                        </span>
                        <div>
                            <dt class="text-sm font-bold text-navy-900">{{ $term }}</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-600">{{ $detail }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Closing call to action --}}
    <section class="px-4 py-14 sm:px-6 sm:py-20" aria-labelledby="cta-heading">
        <div class="hero-dark scroll-reveal relative isolate mx-auto max-w-6xl overflow-hidden rounded-3xl px-6 py-12 text-center sm:px-12 sm:py-16">
            <div class="hero-aurora" aria-hidden="true"></div>
            <h2 id="cta-heading" class="text-3xl font-extrabold !text-white sm:text-4xl">Tim juara dimulai dari satu ajakan</h2>
            <p class="mx-auto mt-3 max-w-xl text-slate-300">Buat akunmu dan temukan rekan yang keahliannya melengkapi punyamu.</p>
            <a href="{{ route('register') }}" class="btn-primary mt-7 px-7 py-3">Daftar Gratis</a>
        </div>
    </section>
@endsection
