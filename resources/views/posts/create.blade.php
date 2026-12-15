@extends('layouts.app') // menggunakan layout utama aplikasi untuk halaman ini

@section('title', 'Buat Postingan Kompetisi | TeamMate') // mengatur judul halaman untuk SEO dan tampilan browser

@section('content') // memulai bagian konten utama halaman
    <header class="page-header">
        <h1>Buat Postingan Kompetisi</h1>
        <p>Isi detail kompetisi untuk merekrut rekan tim.</p>
    </header>

    <div class="page-body">
        <x-form.alerts class="mb-6" />
        data yang dikirimkan dari form akan diproses oleh route 'posts.store' yang mengarah ke method store pada CompetitionPostController
        <form class="mx-auto max-w-3xl" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <section class="form-card">
                <div class="field-group">
                    <label class="field-label" for="title">
                        Judul Kompetisi <span class="required">*</span> // field judul kompetisi yang wajib diisi
                    </label>
                    <input
                        class="form-control"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        placeholder="mis. Kompetisi Business Case Nasional 2026"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title') <div class="error-text">{{ $message }}</div> @enderror // menampilkan pesan kesalahan jika validasi judul gagal
                </div>

                <div class="field-group">
                    <label class="field-label" for="category_id">
                        Kategori Kompetisi <span class="required">*</span>
                    </label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category) // menampilkan daftar kategori yang tersedia dari database
                            <option
                                value="{{ $category->category_id }}"
                                @selected(old('category_id') == $category->category_id)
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
                    >{{ old('description') }}</textarea>
                    @error('description') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </section>

            <section class="form-card">
                <div class="field-group">
                    <label class="field-label" for="poster">
                        Poster Kompetisi <span class="required">*</span>
                    </label>

                    <label class="upload-box" for="poster"> // area untuk mengunggah poster kompetisi
                        <span class="upload-icon">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                                <circle cx="8.5" cy="9.5" r="1.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-4.5-4.5L7 20" />
                            </svg>
                        </span>
                        <span class="upload-main" id="upload-label">Klik untuk menambahkan gambar poster</span>
                        <span class="upload-help">PNG, JPG, atau WEBP &mdash; maksimal 2 MB</span>
                        <input
                            class="file-input"
                            type="file"
                            id="poster"
                            name="poster"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            required
                        >
                    </label>
                    // menampilkan pratinjau poster yang diunggah jika ada file yang dipilih
                    <div id="poster-preview-wrap" hidden class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span id="poster-file-meta" class="truncate font-mono text-xs font-medium text-slate-600"></span>
                            <button type="button" id="poster-clear-btn" class="text-xs font-semibold text-red-600 hover:underline">
                                Hapus Poster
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
                                <button type="button" data-member-preset="{{ $preset }}" aria-pressed="{{ (int) old('needed_members', 3) === $preset ? 'true' : 'false' }}" class="chip min-h-11 tabular-nums">
                                    {{ $preset }} Orang
                                </button>
                            @endforeach
                        </div>
                        // input field untuk memasukkan jumlah anggota secara manual jika preset tidak sesuai
                        <input
                            class="form-control shrink-0 text-center font-mono font-bold tabular-nums"
                            style="width: 5.5rem;"
                            aria-label="Jumlah anggota"
                            type="number"
                            id="needed_members"
                            name="needed_members"
                            min="1"
                            max="10"
                            value="{{ old('needed_members', 3) }}"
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
                    >{{ old('member_criteria') }}</textarea>
                    @error('member_criteria') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </section>
            // tombol aksi untuk membatalkan atau mengirimkan form
            <div class="form-actions">
                <a href="{{ route('home') }}" class="btn">Batal</a>
                <button type="submit" class="btn-primary">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Submit</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script> // elemen-elemen DOM yang digunakan untuk pratinjau poster dan input jumlah anggota
    const posterInput = document.getElementById('poster');
    const previewWrap = document.getElementById('poster-preview-wrap');
    const previewSlot = document.getElementById('poster-preview-slot');
    const previewMeta = document.getElementById('poster-file-meta');
    const clearButton = document.getElementById('poster-clear-btn');
    const uploadLabel = document.getElementById('upload-label');
    let activeObjectUrl = null;

    function resetPosterPreview() { // fungsi untuk mereset pratinjau poster ketika file dihapus atau tidak ada file yang dipilih
        if (activeObjectUrl) { // jika ada URL objek aktif, batalkan URL tersebut untuk membebaskan memori
            URL.revokeObjectURL(activeObjectUrl);
            activeObjectUrl = null;
        }
        previewSlot.innerHTML = ''; // hapus konten pratinjau
        previewMeta.textContent = ''; // hapus metadata file
        previewWrap.hidden = true; // sembunyikan area pratinjau
        uploadLabel.textContent = 'Klik untuk menambahkan gambar poster';
    }

    posterInput?.addEventListener('change', function () { // event listener untuk menangani perubahan pada input file poster
        const file = this.files && this.files[0];

        if (!file) {
            resetPosterPreview();
            return;
        }

        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
        }

        uploadLabel.textContent = file.name; // tampilkan nama dan size file yang dipilih pada label upload
        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        previewMeta.textContent = `${file.name} (${sizeKb} KB)`;

        if (file.type.startsWith('image/')) { // jika file yang dipilih adalah gambar, buat URL objek untuk menampilkan pratinjau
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

    clearButton?.addEventListener('click', () => { // event listener untuk tombol hapus poster, menghapus file yang dipilih dan mereset pratinjau
        if (posterInput) {
            posterInput.value = '';
        }
        resetPosterPreview();
    });

    const membersInput = document.getElementById('needed_members'); // elemen input untuk jumlah anggota yang dibutuhkan
    const memberPresets = document.querySelectorAll('[data-member-preset]'); // tombol preset jumlah anggota yang tersedia
    const syncMemberPresets = () => {
        const current = Number(membersInput?.value || 0); // ambil nilai saat ini dari input jumlah anggota, default ke 0 jika tidak ada
        memberPresets.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(Number(btn.dataset.memberPreset) === current));
        });
    };

    memberPresets.forEach((btn) => {
        btn.addEventListener('click', () => { // event listener untuk tombol preset jumlah anggota, mengubah nilai input sesuai preset yang dipilih
            if (membersInput) {
                membersInput.value = btn.dataset.memberPreset;
                syncMemberPresets();
            }
        });
    });

    membersInput?.addEventListener('input', () => { // event listener untuk input jumlah anggota, memastikan nilai tetap dalam batas 1-10 dan menyinkronkan tombol preset
        if (membersInput.value !== '') {
            const parsed = parseInt(membersInput.value, 10);
            if (!Number.isNaN(parsed)) {
                if (parsed > 10) {
                    membersInput.value = '10'; // jika nilai melebihi 10, setel ke 10
                } else if (parsed < 1) {
                    membersInput.value = '1'; // jika nilai kurang dari 1, setel ke 1
                }
            }
        }
        syncMemberPresets();
    });
</script>
@endpush
