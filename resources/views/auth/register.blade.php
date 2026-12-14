@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <section class="relative isolate overflow-hidden px-4 py-8 sm:py-16">
        <div class="hero-backdrop" aria-hidden="true"></div>
        <div class="card mx-auto max-w-2xl rounded-3xl shadow-xl shadow-navy-900/5 p-5 sm:p-10">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-navy-900 sm:text-3xl">Buat akunmu</h1>
                <p class="mt-2 text-sm text-slate-600">Bergabung dengan TeamMate dan mulai temukan rekan timmu.</p>
            </div>

            <x-form.alerts class="mt-6" />

            <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="mt-8 space-y-5" novalidate>
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form.input name="name" label="Nama Lengkap" placeholder="Budi Santoso" autocomplete="name" required />
                    <x-form.input name="email" label="Alamat Email" type="email" placeholder="nama@contoh.com" autocomplete="email" required />
                    <x-form.input name="phone" label="Nomor Telepon" type="tel" inputmode="numeric" placeholder="081234567890" autocomplete="tel" required>
                        <x-slot:hint>Angka saja (9–15 digit), tanpa + atau spasi.</x-slot:hint>
                    </x-form.input>
                    <x-form.input name="university" label="Perguruan Tinggi" placeholder="Universitas Indonesia" required />
                    <x-form.input name="student_id" label="NIM" inputmode="numeric" placeholder="2201234567" required>
                        <x-slot:hint>Angka saja (6–20 digit).</x-slot:hint>
                    </x-form.input>
                    <x-form.input name="ktm" label="Unggah KTM" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <x-slot:hint>Format PDF, JPG, atau PNG. Maksimal 2 MB.</x-slot:hint>
                    </x-form.input>
                    <x-form.input name="password" label="Kata Sandi" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required />
                    <x-form.input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" placeholder="Ulangi kata sandi" autocomplete="new-password" required />
                </div>

                <button type="submit" class="btn-primary w-full py-3">Daftar</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-link">Masuk</a>
            </p>
        </div>
    </section>
@endsection

