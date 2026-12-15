
@extends('layouts.app')

@section('title', 'Edit Postingan | TeamMate')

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
        <h1>Edit Postingan</h1>
        <p>Perbarui informasi dan status postingan kompetisimu.</p>
    </header>

    <div class="page-body">
        <x-form.alerts class="mb-6" />

        <form
            id="edit-post-form"
            class="mx-auto max-w-3xl"
            action="{{ route('posts.update', $post->post_id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PATCH')

            <section class="form-card">
                <div class="field-group">
                    <label class="field-label" for="title">
                        Judul Kompetisi <span class="required">*</span>
                    </label>
                    <input
                        class="form-control"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        placeholder="mis. Kompetisi Business Case Nasional 2026"
                        value="{{ old('title', $post->title) }}"
                        required
                    >
                    @error('title') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="category_id">
                        Kategori Kompetisi <span class="required">*</span>
                    </label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->category_id }}"
                                @selected(old('category_id', $post->category_id) == $category->category_id)
                            >
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <div class="error-text">Belum ada kategori di database. Tambahkan kategori terlebih dahulu.</div>
                    @endif
                    @error('category_id') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="description">
                        Deskripsi Kompetisi <span class="required">*</span>
                    </label>
                    <textarea
                        class="form-control"
                        id="description"
                        name="description"
                        placeholder="Ceritakan kompetisinya, rekan yang kamu cari, dan detail penting lainnya..."
                        required
                    >{{ old('description', $post->description) }}</textarea>
                    @error('description') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </section>

            <section class="form-card">
                <div class="field-group">
                    <label class="field-label" for="poster">
                        Poster Kompetisi
                    </label>

                    @if ($posterUrl)
                        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="mb-2 text-xs font-semibold text-slate-600">Poster saat ini</p>
                            <div class="flex justify-center overflow-hidden rounded-lg bg-white p-2">
                                <img
                                    src="{{ $posterUrl }}"
                                    alt="Poster {{ $post->title }}"
                                    class="max-h-60 w-auto max-w-full rounded-lg object-contain"
                                >
                            </div>
                        </div>
                    @endif

                    <label class="upload-box" for="poster">
                        <span class="upload-icon">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                                <circle cx="8.5" cy="9.5" r="1.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                            </svg>
                        </span>
                        <span class="upload-main" id="upload-label">Klik untuk mengganti poster</span>
                        <span class="upload-help">PNG, JPG, atau WEBP &mdash; maksimal 2 MB. Kosongkan jika tidak ingin mengganti poster.</span>
                        <input
                            class="file-input"
                            type="file"
                            id="poster"
                            name="poster"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >
                    </label>

                    <div id="poster-preview-wrap" hidden class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span id="poster-file-meta" class="truncate font-mono text-xs font-medium text-slate-600"></span>
                            <button type="button" id="poster-clear-btn" class="text-xs font-semibold text-red-600 hover:underline">
                                Batalkan Poster Baru
                            </button>
                        </div>
                        <div id="poster-preview-slot" class="flex justify-center overflow-hidden rounded-lg bg-white p-2"></div>
                    </div>

                    @error('poster') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </section>

            <section class="form-card space-y-6">
                <div class="field-group mb-0">
                    <label class="field-label" for="needed_members">
                        Jumlah Anggota yang Dibutuhkan <span class="required">*</span>
                    </label>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Pilih cepat jumlah anggota">
                            @foreach ([1, 2, 3, 4, 5] as $preset)
                                <button
                                    type="button"
                                    data-member-preset="{{ $preset }}"
                                    aria-pressed="{{ (int) old('needed_members', $post->needed_members) === $preset ? 'true' : 'false' }}"
                                    class="chip min-h-11 tabular-nums"
                                >
                                    {{ $preset }} Orang
                                </button>
                            @endforeach
                        </div>

                        <input
                            class="form-control shrink-0 text-center font-mono font-bold tabular-nums"
                            style="width: 5.5rem;"
                            aria-label="Jumlah anggota"
                            type="number"
                            id="needed_members"
                            name="needed_members"
                            min="1"
                            max="10"
                            value="{{ old('needed_members', $post->needed_members) }}"
                            required
                        >
                    </div>

                    @error('needed_members') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field-group mb-0 border-t border-slate-100 pt-5">
                    <label class="field-label" for="member_criteria">Kriteria Anggota Tim</label>
                    <textarea
                        class="form-control"
                        id="member_criteria"
                        name="member_criteria"
                        placeholder="Pisahkan keahlian dengan koma agar tampil rapi sebagai tag (mis. UI/UX Designer, Laravel, Pitching) atau tulis kriteria lengkap..."
                    >{{ old('member_criteria', $post->member_criteria) }}</textarea>
                    @error('member_criteria') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </section>

            {{-- Status Postingan --}}
            <section class="form-card space-y-4">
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
            </section>

            <div class="form-actions">
                <a href="{{ route('posts.index') }}" class="btn">Batal</a>
                <button type="submit" id="submit-edit-btn" class="btn-primary">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

        {{-- Modal Konfirmasi Edit --}}
        <div
            id="confirm-edit-modal"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4"
        >
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex justify-center">
                    <div class="flex size-14 items-center justify-center rounded-full bg-blue-50">
                        <svg
                            class="size-7 text-blue-600"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8v4m0 4h.01M10.3 3.9 2.6 17.5A2 2 0 0 0 4.3 20.5h15.4a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                            />
                        </svg>
                    </div>
                </div>

                <div class="text-center">
                    <h2 class="text-lg font-bold text-navy-900">Simpan Perubahan?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Apakah kamu yakin ingin menyimpan perubahan pada postingan ini?
                    </p>
                </div>

                <div class="mt-6 flex justify-center gap-3">
                    <button type="button" id="cancel-edit-btn" class="btn">
                        Batal
                    </button>
                    <button type="button" id="confirm-edit-btn" class="btn-primary">
                        Ya, Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Elemen-elemen DOM untuk pratinjau poster
    const posterInput = document.getElementById('poster');
    const previewWrap = document.getElementById('poster-preview-wrap');
    const previewSlot = document.getElementById('poster-preview-slot');
    const previewMeta = document.getElementById('poster-file-meta');
    const clearButton = document.getElementById('poster-clear-btn');
    const uploadLabel = document.getElementById('upload-label');
    let activeObjectUrl = null;

    function resetPosterPreview() {
        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
            activeObjectUrl = null;
        }

        previewSlot.innerHTML = '';
        previewMeta.textContent = '';
        previewWrap.hidden = true;
        uploadLabel.textContent = 'Klik untuk mengganti poster';
    }

    posterInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) {
            resetPosterPreview();
            return;
        }

        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
            activeObjectUrl = null;
        }

        uploadLabel.textContent = file.name;

        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        previewMeta.textContent = `${file.name} (${sizeKb} KB)`;

        if (file.type.startsWith('image/')) {
            activeObjectUrl = URL.createObjectURL(file);

            const img = document.createElement('img');
            img.src = activeObjectUrl;
            img.alt = `Pratinjau ${file.name}`;
            img.className = 'max-h-60 w-auto max-w-full rounded-lg object-contain';

            previewSlot.innerHTML = '';
            previewSlot.appendChild(img);
            previewWrap.hidden = false;
        }
    });

    clearButton?.addEventListener('click', () => {
        if (posterInput) {
            posterInput.value = '';
        }

        resetPosterPreview();
    });

    // Elemen input dan tombol preset jumlah anggota
    const membersInput = document.getElementById('needed_members');
    const memberPresets = document.querySelectorAll('[data-member-preset]');

    const syncMemberPresets = () => {
        const current = Number(membersInput?.value || 0);

        memberPresets.forEach((btn) => {
            btn.setAttribute(
                'aria-pressed',
                String(Number(btn.dataset.memberPreset) === current)
            );
        });
    };

    memberPresets.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (membersInput) {
                membersInput.value = btn.dataset.memberPreset;
                syncMemberPresets();
            }
        });
    });

    membersInput?.addEventListener('input', () => {
        if (membersInput.value !== '') {
            const parsed = parseInt(membersInput.value, 10);

            if (!Number.isNaN(parsed)) {
                if (parsed > 10) {
                    membersInput.value = '10';
                } else if (parsed < 1) {
                    membersInput.value = '1';
                }
            }
        }

        syncMemberPresets();
    });

    // Modal konfirmasi sebelum menyimpan perubahan postingan
    const editForm = document.getElementById('edit-post-form');
    const confirmModal = document.getElementById('confirm-edit-modal');
    const cancelEditBtn = document.getElementById('cancel-edit-btn');
    const confirmEditBtn = document.getElementById('confirm-edit-btn');

    let editConfirmed = false;

    // Tampilkan modal ketika form akan disubmit
    editForm?.addEventListener('submit', function (event) {
        if (!editConfirmed) {
            event.preventDefault();

            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
        }
    });

    // Tutup modal ketika pengguna memilih Batal
    cancelEditBtn?.addEventListener('click', function () {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
    });

    // Lanjutkan submit ketika pengguna memilih Ya, Simpan
    confirmEditBtn?.addEventListener('click', function () {
        editConfirmed = true;
        editForm.requestSubmit();
    });
</script>
@endpush