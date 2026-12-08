@extends('layouts.app')

@section('title', 'Ajukan Klaim — ' . $item->title)

@section('content')
<div class="site-container" style="padding-block: 2rem 3.5rem;">
    <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:underline">
        &larr; Kembali ke detail barang
    </a>

    @if (session('error'))
        <div class="notice" style="margin-top: 1rem;">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div style="margin-top: 1rem;">
        <span class="tag tag--olive">Verifikasi Kepemilikan</span>
        <h1 class="section-title" style="margin-top: 0.5rem; font-size: clamp(1.75rem, 3vw, 2.35rem);">
            Ajukan Klaim Barang
        </h1>
        <p class="section-text" style="margin-top: 0.25rem; font-size: 0.92rem;">
            Jawab pertanyaan verifikasi dan lampirkan bukti kepemilikan agar pemilik laporan atau verifikator dapat memverifikasinya.
        </p>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Form Pengajuan Klaim --}}
        <section class="card lg:col-span-8" style="padding: 1.75rem; box-shadow: var(--shadow-card);">
            @if ($item->verification_question)
                <div class="notice" style="margin-top: 0; margin-bottom: 1.25rem;">
                    <div>
                        <p class="eyebrow" style="color: var(--chocolate-800);">Pertanyaan Verifikasi dari Penemu</p>
                        <p style="font-weight: 600; margin-top: 0.2rem;">{{ $item->verification_question }}</p>
                    </div>
                </div>
            @else
                <div class="notice" style="margin-top: 0; margin-bottom: 1.25rem;">
                    <p><strong>Petunjuk Verifikasi:</strong> Jelaskan ciri khusus yang hanya diketahui pemilik sah (misalnya isi barang, stiker, goresan, atau nomor seri).</p>
                </div>
            @endif

            <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="answer" class="block text-sm font-semibold mb-1.5">
                        Jawaban Pertanyaan Verifikasi <span style="color: var(--error);">*</span>
                    </label>
                    <textarea id="answer" name="answer" rows="4" required
                        placeholder="Tulis jawaban dan ciri khusus barangmu secara jelas..."
                        style="width: 100%; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0.75rem 0.9rem; font-size: 0.92rem;">{{ old('answer') }}</textarea>
                    @error('answer')
                        <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold mb-1.5">
                        Keterangan Tambahan <span style="font-weight: 400; color: var(--text-muted);">(opsional)</span>
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                        placeholder="Contoh: perkiraan waktu tertinggal atau detail tambahan lainnya..."
                        style="width: 100%; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0.75rem 0.9rem; font-size: 0.92rem;">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilihan Kontak --}}
                @php($selectedContactType = old('contact_type', 'whatsapp'))
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="contact_type" class="block text-sm font-semibold mb-1.5">
                            Jenis Kontak <span style="color: var(--error);">*</span>
                        </label>
                        <select id="contact_type" name="contact_type"
                            style="width: 100%; height: 44px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.75rem; font-size: 0.9rem;">
                            <option value="whatsapp" @selected($selectedContactType === 'whatsapp')>WhatsApp</option>
                            <option value="line" @selected($selectedContactType === 'line')>ID LINE</option>
                        </select>
                        @error('contact_type')
                            <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="contact_value" class="block text-sm font-semibold mb-1.5">
                            Nomor WhatsApp / ID LINE <span style="color: var(--error);">*</span>
                        </label>
                        <input id="contact_value" name="contact_value" type="text" required
                            value="{{ old('contact_value', $selectedContactType === 'line' ? $defaultLine : $defaultWhatsapp) }}"
                            placeholder="08xxxxxxxxxx atau ID LINE"
                            style="width: 100%; height: 44px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.9rem; font-size: 0.9rem;">
                        <p class="text-xs mt-1" style="color: var(--text-muted);">Privat — hanya dilihat oleh verifikator saat proses serah terima.</p>
                        @error('contact_value')
                            <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Multi-foto Bukti --}}
                <div>
                    <label for="proof_images" class="block text-sm font-semibold mb-1.5">
                        Foto Bukti Kepemilikan <span style="font-weight: 400; color: var(--text-muted);">(opsional, maks. 3 foto, JPG/PNG, maks. 2 MB/foto)</span>
                    </label>
                    <input id="proof_images" type="file" name="proof_images[]" multiple accept="image/jpeg,image/png,image/webp"
                        style="width: 100%; background: var(--beige-200); border: var(--border-dashed); border-radius: var(--radius-md); padding: 0.75rem; font-size: 0.88rem;">
                    <p class="text-xs mt-1" style="color: var(--text-muted);">Contoh: foto nota pembelian, foto barang saat masih kamu pakai, atau tangkapan layar perangkat.</p>
                    @error('proof_images')
                        <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                    @enderror
                    @error('proof_images.*')
                        <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Checkbox Pernyataan --}}
                <div style="background: var(--beige-400); border: 1.5px solid var(--ink); border-radius: var(--radius-md); padding: 0.85rem 1rem;">
                    <label class="flex items-start gap-2.5 text-xs sm:text-sm cursor-pointer">
                        <input type="checkbox" name="agreement" value="1" @checked(old('agreement')) required
                            style="margin-top: 0.2rem; width: 16px; height: 16px;">
                        <span>Saya menyatakan bahwa barang ini benar milik saya dan informasi yang saya berikan dapat dipertanggungjawabkan secara akademik di UPNVJ.</span>
                    </label>
                    @error('agreement')
                        <p class="text-xs font-medium mt-1" style="color: var(--error);">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit" class="btn btn--primary cursor-pointer">
                        Kirim Pengajuan Klaim
                    </button>
                    <a href="{{ route('items.show', $item) }}" class="btn btn--plain">
                        Batal
                    </a>
                </div>
            </form>
        </section>

        {{-- Kolom Kanan: Ringkasan Barang --}}
        <aside class="lg:col-span-4 space-y-4">
            <div class="card" style="padding: 1.25rem; box-shadow: var(--shadow-subtle);">
                <h2 class="font-bold text-base mb-3" style="font-family: var(--font-display); font-size: 1.2rem;">Barang yang Diklaim</h2>
                <div class="flex items-start gap-3">
                    <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 flex items-center justify-center"
                        style="border: var(--border-default); background: var(--peach-200);">
                        @if (! empty($item->image))
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-bold">TEMUAN</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <span class="tag tag--olive" style="font-size: 11px; line-height: 18px;">Temuan</span>
                        <h3 class="font-bold text-sm mt-1">{{ $item->title }}</h3>
                        <p class="text-xs mt-1" style="color: var(--text-soft);">{{ $item->category }}</p>
                        <p class="text-xs" style="color: var(--text-soft);">{{ $item->location }}</p>
                        <p class="text-xs mt-0.5" style="color: var(--text-muted);">Dilaporkan {{ $item->created_at->translatedFormat('j M Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="card" style="padding: 1.25rem; background: var(--peach-50);">
                <h3 class="font-bold text-sm" style="font-family: var(--font-display); font-size: 1.05rem;">Alur Setelah Klaim</h3>
                <p class="text-xs mt-1.5" style="color: var(--text-soft); line-height: 1.55;">
                    Pemilik laporan atau petugas PJ akan mencocokkan jawabanmu. Jika disetujui, kamu akan memperoleh <strong>Kode Klaim</strong> untuk pengambilan barang dengan menunjukkan KTM.
                </p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('contact_type');
    const valueInput = document.getElementById('contact_value');
    if (!typeSelect || !valueInput) return;

    const defaults = {
        whatsapp: @json($defaultWhatsapp),
        line: @json($defaultLine),
    };

    typeSelect.addEventListener('change', () => {
        const chosen = typeSelect.value;
        if (!valueInput.value.trim() || valueInput.value === defaults.whatsapp || valueInput.value === defaults.line) {
            valueInput.value = defaults[chosen] || '';
        }
        valueInput.placeholder = chosen === 'line' ? 'Masukkan ID LINE kamu' : '08xxxxxxxxxx';
    });
});
</script>
@endpush