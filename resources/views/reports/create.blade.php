@extends('layouts.app')

@section('title', 'Laporkan Postingan | TeamMate')

@section('content')
    <header class="page-header">
        <a href="{{ route('posts.show', $post->post_id) }}" class="back-link">
            &larr; Kembali ke Postingan
        </a>
        <h1>Laporkan Postingan</h1>
        <p>Bantu jaga TeamMate tetap aman dengan melaporkan postingan yang melanggar ketentuan komunitas.</p>
    </header>

    <div class="page-body">
        <div class="card mx-auto max-w-xl p-6 sm:p-8">
            <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                <span class="text-xs font-semibold text-slate-500 uppercase">Postingan yang dilaporkan</span>
                <p class="mt-1 text-left font-bold text-navy-900">{{ $post->title }}</p>
            </div>

            <x-form.alerts />

            <form action="{{ route('reports.store', $post->post_id) }}" method="POST" class="mt-4 space-y-5">
                @csrf

                <div>
                    <label for="reason" class="mb-1.5 block text-sm font-semibold text-navy-900">
                        Alasan Laporan <span class="text-red-500">*</span>
                    </label>

                    <select name="reason" id="reason" required class="form-input">
                        <option value="">Pilih alasan...</option>
                        @foreach (\App\Models\Report::REASONS as $value => $label)
                            <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    @error('reason')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-navy-900">
                        Penjelasan <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Jelaskan mengapa kamu melaporkan postingan ini..."
                        maxlength="2000"
                        required
                        class="form-input"
                    >{{ old('description') }}</textarea>

                    <p id="description-required-msg" class="mt-1.5 text-xs font-medium text-amber-700">
                        Isi penjelasan terlebih dahulu
                    </p>

                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('home') }}" class="btn">
                        Batal
                    </a>

                    <button type="submit" id="submitBtn" disabled class="btn-primary">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const reasonInput = document.getElementById('reason');
        const descriptionInput = document.getElementById('description');
        const submitBtn = document.getElementById('submitBtn');
        const descriptionWarning = document.getElementById('description-required-msg');

        function syncReportFormState() {
            const hasDescription = descriptionInput.value.trim() !== '';
            const hasReason = reasonInput.value !== '';

            descriptionWarning.hidden = hasDescription;
            submitBtn.disabled = !(hasReason && hasDescription);
        }

        reasonInput?.addEventListener('change', syncReportFormState);
        descriptionInput?.addEventListener('input', syncReportFormState);

        syncReportFormState();
    </script>
@endpush
