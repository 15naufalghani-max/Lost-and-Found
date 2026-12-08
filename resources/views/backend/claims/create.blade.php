@extends('layouts.app')

@section('title', 'Ajukan Klaim — ' . $item->title)

@section('content')
<div class="site-container" style="padding-top: 2rem; padding-bottom: 3rem; max-width: 720px;">
    <a href="{{ route('items.show', $item) }}" style="font-size: 0.9rem; text-decoration: underline;">&larr; Kembali ke Detail Barang</a>

    @if (session('error'))
        <div class="notice" style="margin-top: 1rem;">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <section class="card" style="padding: 1.75rem; margin-top: 1rem;">
        <span class="tag tag--olive">Verifikasi Kepemilikan</span>
        <h1 style="font-size: 1.45rem; font-weight: 700; margin-top: 0.5rem;">Ajukan Klaim: {{ $item->title }}</h1>
        <p class="eyebrow" style="margin-top: 0.25rem;">{{ $item->category }} · {{ $item->location }}</p>

        @if ($item->verification_question)
            <div class="notice" style="margin-top: 1rem;">
                <p><strong>Pertanyaan Verifikasi dari Penemu:</strong> {{ $item->verification_question }}</p>
            </div>
        @else
            <div class="notice" style="margin-top: 1rem;">
                <p><strong>Petunjuk Verifikasi:</strong> Sebutkan ciri khusus yang hanya diketahui pemilik sah (misalnya isi di dalam barang, stiker, goresan, wallpaper/lockscreen, atau merek spesifik).</p>
            </div>
        @endif

        <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" style="margin-top: 1.25rem; display: grid; gap: 1rem;">
            @csrf
            <div>
                <label for="answer" style="display: block; font-weight: 600; font-size: 0.92rem; margin-bottom: 0.35rem;">
                    Jawaban Verifikasi / Ciri Kepemilikan <span style="color: #b91c1c;">*</span>
                </label>
                <textarea id="answer" name="answer" rows="4" required
                    placeholder="Jelaskan ciri spesifik barang Anda secara rinci..."
                    style="width: 100%; border: 1.5px solid #1c1917; border-radius: 0.75rem; padding: 0.65rem 0.85rem; font-size: 0.92rem;">{{ old('answer') }}</textarea>
                @error('answer')
                    <p style="color: #b91c1c; font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" style="display: block; font-weight: 600; font-size: 0.92rem; margin-bottom: 0.35rem;">
                    Catatan Tambahan (Opsional)
                </label>
                <textarea id="notes" name="notes" rows="2"
                    placeholder="Contoh: perkiraan jam tertinggal atau informasi tambahan untuk verifikator..."
                    style="width: 100%; border: 1.5px solid #1c1917; border-radius: 0.75rem; padding: 0.65rem 0.85rem; font-size: 0.92rem;">{{ old('notes') }}</textarea>
                @error('notes')
                    <p style="color: #b91c1c; font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="proof_image" style="display: block; font-weight: 600; font-size: 0.92rem; margin-bottom: 0.35rem;">
                    Foto Bukti Kepemilikan (Opsional, Privat, Maks. 2 MB)
                </label>
                <input id="proof_image" type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" style="font-size: 0.9rem;">
                @error('proof_image')
                    <p style="color: #b91c1c; font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.25rem;">
                <button type="submit" class="btn btn--primary">Kirim Pengajuan Klaim</button>
                <a href="{{ route('items.show', $item) }}" class="btn btn--secondary">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection
