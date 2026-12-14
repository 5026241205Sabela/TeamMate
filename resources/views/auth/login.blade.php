@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <section class="relative isolate overflow-hidden px-4 py-8 sm:py-20">
        <div class="hero-backdrop" aria-hidden="true"></div>
        <div class="card mx-auto max-w-md rounded-3xl shadow-xl shadow-navy-900/5 p-5 sm:p-10">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-navy-900 sm:text-3xl">Selamat datang kembali</h1>
                <p class="mt-2 text-sm text-slate-600">Masuk untuk melanjutkan ke TeamMate.</p>
            </div>

            <x-form.alerts class="mt-6" />

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                @csrf

                <x-form.input name="login" label="NIM / Email" type="text" placeholder="Masukkan NIM atau email terdaftar" autocomplete="username" required autofocus />
                <x-form.input name="password" label="Kata Sandi" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required />

                <div class="flex items-center justify-between text-sm">
                    <label for="remember" class="flex cursor-pointer items-center gap-2 text-slate-600">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 accent-navy-900">
                        Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}" class="text-link">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn-primary w-full py-3">Masuk</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-link">Daftar</a>
            </p>
        </div>
    </section>
@endsection

