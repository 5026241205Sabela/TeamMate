
@extends('layouts.app')

@section('title', 'Gabung Tim | TeamMate')

@section('content')
    @php
        $categoryName = $post->category?->category_name ?? 'Tanpa Kategori';
        $authorName = $post->account?->full_name ?? 'Mahasiswa TeamMate';
    @endphp

    <header class="page-header">
        <a href="{{ route('posts.show', $post->post_id) }}" class="back-link">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            <span>Kembali ke Detail Postingan</span>
        </a>
        <h1>Formulir Bergabung</h1>
        <p>Kirim permintaan beserta berkas persyaratan (CV atau portofolio) untuk bergabung dengan tim ini.</p>
    </header>

    <div class="page-body">
        <div class="mx-auto max-w-3xl space-y-6">

            <x-form.alerts />

            <div class="card space-y-3 p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="rounded-md bg-navy-900 px-2.5 py-1 text-xs font-semibold text-white">
                        {{ $categoryName }}
                    </span>
                    <span class="text-xs text-slate-500">
                        Diposting oleh
                        <strong class="text-navy-900">{{ $authorName }}</strong>
                    </span>
                </div>

                <h2 class="text-lg font-bold text-navy-900">
                    {{ $post->title }}
                </h2>

                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4 text-xs leading-relaxed text-slate-700">
                    <strong class="font-semibold text-navy-900">Kriteria Tim:</strong>
                    <p class="mt-1">
                        {{ $post->member_criteria ?: 'Terbuka untuk mahasiswa berkomitmen dari berbagai jurusan.' }}
                    </p>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('join-requests.store', $post->post_id) }}"
                enctype="multipart/form-data"
                class="space-y-6"
                novalidate
            >
                @csrf

                <section class="form-card">
                    <h2 class="mb-4 text-base font-bold text-navy-900">
                        Identitas Pendaftar
                    </h2>

                    <dl class="grid gap-4 rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase">Nama Lengkap</dt>
                            <dd class="mt-1 font-semibold text-navy-900">
                                {{ $account->full_name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase">NIM</dt>
                            <dd class="mt-1 font-mono font-semibold text-navy-900">
                                {{ $account->nim ?: '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase">Perguruan Tinggi</dt>
                            <dd class="mt-1 font-semibold text-navy-900">
                                {{ $account->university ?: '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase">Email</dt>
                            <dd class="mt-1 font-semibold break-all text-navy-900">
                                {{ $account->email }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="form-card">
                    <div class="field-group">

                        <label class="field-label" for="requirement_file">
                            Berkas Persyaratan (CV / Portofolio)
                            <span class="required">*</span>
                        </label>

                        <label class="upload-box" for="requirement_file">

                            <span class="upload-icon">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 0 0 2-2V9.414a1 1 0 0 0-.293-.707l-5.414-5.414A1 1 0 0 0 12.586 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6m-3-3 3-3 3 3" />
                                </svg>
                            </span>

                            <span class="upload-main" id="requirement-upload-label">
                                Klik untuk mengunggah berkas
                            </span>

                            <span class="upload-help">
                                PDF, DOC, DOCX, JPG, JPEG, atau PNG — maksimal 5 MB
                            </span>

                            <input
                                class="file-input"
                                type="file"
                                id="requirement_file"
                                name="requirement_file"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                required
                            >

                        </label>

                        <p
                            id="requirement-file-error"
                            class="mt-2 text-sm text-red-500"
                            role="alert"
                            aria-live="polite"
                        >@error('requirement_file'){{ $message }}@enderror</p>

                    </div>
                </section>

                <div class="form-actions">
                    <a href="{{ route('home') }}" class="btn">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                        </svg>
                        <span>Kirim Permintaan</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const fileInput = document.getElementById('requirement_file');
    const fileLabel = document.getElementById('requirement-upload-label');
    const fileError = document.getElementById('requirement-file-error');
    const form = fileInput?.closest('form');

    if (!fileInput || !fileLabel || !fileError || !form) {
        return;
    }

    const allowedExtensions = [
        'pdf',
        'doc',
        'docx',
        'jpg',
        'jpeg',
        'png'
    ];

    const maxSize = 5 * 1024 * 1024; // 5 MB

    function showError(message) {
        fileError.textContent = message;
    }

    function resetFile() {
        fileInput.value = '';
        fileLabel.textContent = 'Klik untuk mengunggah berkas';
    }

    function validateFile(file) {

        if (!file) {
            return 'Silakan unggah berkas persyaratan terlebih dahulu.';
        }

        const extension = file.name.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(extension)) {
            return 'Format berkas harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.';
        }

        if (file.size > maxSize) {
            return 'Ukuran berkas maksimal 5 MB.';
        }

        return null;
    }

    // Validasi ketika pengguna memilih berkas
    fileInput.addEventListener('change', function () {

        fileError.textContent = '';

        const file = this.files[0];

        if (!file) {
            resetFile();
            return;
        }

        const error = validateFile(file);

        if (error) {
            showError(error);
            resetFile();
            return;
        }

        fileLabel.textContent = file.name;
    });

    // Validasi kembali sebelum formulir dikirim
    form.addEventListener('submit', function (event) {

        const file = fileInput.files[0];
        const error = validateFile(file);

        if (error) {
            event.preventDefault();
            showError(error);

            if (file && error !== 'Silakan unggah berkas persyaratan terlebih dahulu.') {
                resetFile();
            }

            return;
        }

        fileError.textContent = '';
    });

});
</script>
@endpush