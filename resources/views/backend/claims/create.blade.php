<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Klaim — {{ $item->title }} | SEEKLY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF6E8; color: #1E293B; }
        .font-display { font-family: 'League Spartan', sans-serif; }
        .seekly-card { background: #FFFFFF; border: 2px solid #1E293B; border-radius: 16px; box-shadow: 4px 4px 0 #1E293B; }
        .seekly-input { width: 100%; background: #FFFFFF; border: 2px solid #1E293B; border-radius: 12px; padding: 10px 14px; font-size: 14px; }
        .seekly-input:focus { outline: none; box-shadow: 0 0 0 3px rgba(200, 109, 45, 0.25); }
        .seekly-btn-primary { background: #C86D2D; color: #FFFFFF; border: 2px solid #1E293B; border-radius: 9999px; font-weight: 600; box-shadow: 3px 3px 0 #1E293B; transition: transform .1s ease; }
        .seekly-btn-primary:hover { transform: translate(-1px, -1px); }
        .seekly-btn-secondary { background: #FFFFFF; color: #1E293B; border: 2px solid #1E293B; border-radius: 9999px; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    {{-- Header SEEKLY --}}
    <header class="bg-[#FAF6E8] border-b-2 border-slate-900">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-display font-extrabold text-xl tracking-tight text-slate-900">
                    <span class="w-8 h-8 rounded-lg bg-[#C86D2D] border-2 border-slate-900 flex items-center justify-center text-white text-sm">Q</span>
                    <span>SEEKLY</span>
                </a>
                <nav class="hidden md:flex items-center gap-5 text-sm font-medium text-slate-700">
                    <a href="{{ url('/dashboard') }}" class="hover:text-slate-900">Beranda</a>
                    <a href="{{ route('items.index') }}" class="hover:text-slate-900">Katalog</a>
                    <a href="{{ route('items.index') }}" class="hover:text-slate-900">Laporan Saya</a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-white border-2 border-slate-900 text-xs font-semibold">
                    {{ auth()->user()->name }}
                </span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-800 hover:underline">
            &larr; Kembali ke detail barang
        </a>

        <div class="mt-4">
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Ajukan Klaim</h1>
            <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                Buktikan barang ini milikmu. Jawab pertanyaan dari penemu dan lampirkan bukti. Admin memeriksa klaimmu, lalu kamu mengambil barangnya di PJ.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 border-2 border-red-700 p-4 text-sm text-red-800">
                <p class="font-semibold mb-1">Ada isian yang perlu diperbaiki:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf

            {{-- Kolom Kiri: 3 Langkah Form Klaim --}}
            <div class="lg:col-span-8 space-y-5">
                {{-- Langkah 1: Pertanyaan Verifikasi --}}
                <section class="seekly-card p-6">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#FDEBD6] border-2 border-slate-900 flex items-center justify-center text-xs font-bold">1</span>
                        <h2 class="font-display text-xl font-bold text-slate-900">Jawab pertanyaan verifikasi</h2>
                        <span class="px-2.5 py-0.5 rounded-full border border-slate-900 bg-slate-100 text-[11px] font-semibold">Privat</span>
                    </div>

                    <div class="mt-4 rounded-xl bg-[#FAF6E8] border-2 border-slate-900 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pertanyaan dari penemu</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $item->verification_question }}</p>
                    </div>

                    <div class="mt-4">
                        <label for="answer" class="block text-sm font-semibold text-slate-900 mb-1.5">
                            Jawabanmu <span class="text-red-600">*</span>
                        </label>
                        <textarea id="answer" name="answer" rows="3" required
                            placeholder="Jawab sejelas mungkin. Jawaban ini hanya dilihat Admin."
                            class="seekly-input">{{ old('answer') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1.5">Admin membandingkan jawabanmu dengan jawaban dari penemu.</p>
                    </div>
                </section>

                {{-- Langkah 2: Bukti Kepemilikan (Maks 3 Foto) --}}
                <section class="seekly-card p-6">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#FDEBD6] border-2 border-slate-900 flex items-center justify-center text-xs font-bold">2</span>
                        <h2 class="font-display text-xl font-bold text-slate-900">Bukti kepemilikan</h2>
                        <span class="px-2.5 py-0.5 rounded-full border border-slate-900 bg-slate-100 text-[11px] font-semibold">Privat</span>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Foto bukti</label>
                        <div class="flex flex-wrap items-center gap-3" id="proof-preview-grid">
                            <label for="proof_images" class="w-28 h-28 rounded-xl border-2 border-dashed border-slate-900 bg-[#FAF6E8] hover:bg-[#FDEBD6] cursor-pointer flex flex-col items-center justify-center text-center p-2 transition">
                                <span class="text-xl font-bold leading-none">+</span>
                                <span class="text-xs font-semibold mt-1">Tambah foto</span>
                            </label>
                        </div>
                        <input id="proof_images" name="proof_images[]" type="file" accept="image/png,image/jpeg" multiple class="hidden">
                        <p class="text-xs text-slate-500 mt-2">
                            Mis. foto lamamu bersama barang ini, nota pembelian, atau kotak kemasan. JPG/PNG, maks. 2 MB, hingga 3 foto.
                        </p>
                    </div>

                    <div class="mt-4">
                        <label for="notes" class="block text-sm font-semibold text-slate-900 mb-1.5">
                            Keterangan tambahan <span class="font-normal text-slate-500">(opsional)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="2"
                            placeholder="Mis. kapan dan di mana terakhir kamu memakainya, ciri lain yang belum disebut."
                            class="seekly-input">{{ old('notes') }}</textarea>
                    </div>
                </section>

                {{-- Langkah 3: Kontak yang Bisa Dihubungi --}}
                <section class="seekly-card p-6">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#FDEBD6] border-2 border-slate-900 flex items-center justify-center text-xs font-bold">3</span>
                        <h2 class="font-display text-xl font-bold text-slate-900">Kontak yang bisa dihubungi</h2>
                        <span class="px-2.5 py-0.5 rounded-full border border-slate-900 bg-slate-100 text-[11px] font-semibold">Privat</span>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-semibold text-slate-900 mb-2">
                            WhatsApp atau ID LINE <span class="text-red-600">*</span>
                        </label>
                        <input type="hidden" name="contact_type" id="contact_type" value="{{ old('contact_type', 'whatsapp') }}">
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <div class="inline-flex rounded-xl border-2 border-slate-900 overflow-hidden shrink-0">
                                <button type="button" data-type="whatsapp" class="contact-tab px-4 py-2 text-xs font-semibold bg-slate-900 text-white">
                                    WhatsApp
                                </button>
                                <button type="button" data-type="line" class="contact-tab px-4 py-2 text-xs font-semibold bg-white text-slate-800">
                                    ID LINE
                                </button>
                            </div>
                            <input type="text" id="contact_value" name="contact_value" required
                                value="{{ old('contact_value', $defaultWhatsapp) }}"
                                placeholder="0812-3456-7890"
                                class="seekly-input">
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">Terisi dari Profil. Dipakai Admin kalau perlu menanyakan klaimmu.</p>
                    </div>
                </section>

                {{-- Pernyataan Wajib & Tombol Submit --}}
                <div class="pt-1 space-y-4">
                    <label class="flex items-start gap-2.5 cursor-pointer text-sm text-slate-800">
                        <input type="checkbox" name="agreement" value="1" required {{ old('agreement') ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 rounded border-2 border-slate-900 accent-[#C86D2D]">
                        <span>Saya menyatakan barang ini milik saya dan data yang saya isi benar. <span class="text-red-600">*</span></span>
                    </label>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('items.show', $item) }}" class="seekly-btn-secondary px-5 py-2.5 text-sm">
                            Batal
                        </a>
                        <button type="submit" class="seekly-btn-primary px-6 py-2.5 text-sm cursor-pointer">
                            Kirim klaim
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Ringkasan Barang yang Diklaim --}}
            <aside class="lg:col-span-4 seekly-card p-5 space-y-4">
                <h2 class="font-display text-lg font-bold text-slate-900">Barang yang diklaim</h2>

                <div class="flex items-start gap-3.5">
                    <div class="w-20 h-20 rounded-xl border-2 border-slate-900 bg-[#FDEBD6] overflow-hidden shrink-0 flex items-center justify-center">
                        @if (! empty($item->image_path ?? $item->photo ?? null))
                            <img src="{{ asset('storage/' . ($item->image_path ?? $item->photo)) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-xs font-bold text-slate-600">FOTO</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap gap-1.5 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FDE08D] border border-slate-900 text-[11px] font-semibold">Temuan</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#A8C677] border border-slate-900 text-[11px] font-semibold">Bisa diklaim</span>
                        </div>
                        <h3 class="font-bold text-slate-900 leading-snug">{{ $item->title }}</h3>
                        <ul class="mt-2 space-y-1 text-xs text-slate-600">
                            <li>Kategori: {{ $item->category }}</li>
                            <li>Lokasi: {{ $item->location }}</li>
                            <li>Ditemukan: {{ $item->created_at->translatedFormat('j M Y') }}</li>
                        </ul>
                    </div>
                </div>

                <div class="rounded-xl border-2 border-dashed border-slate-900 bg-[#FAF6E8] p-4 space-y-2.5">
                    <p class="text-xs font-bold text-slate-900">Setelah dikirim</p>
                    <ol class="space-y-2 text-xs text-slate-700">
                        <li class="flex items-start gap-2">
                            <span class="w-5 h-5 rounded-full bg-white border border-slate-900 flex items-center justify-center text-[11px] font-bold shrink-0">1</span>
                            <span>Admin memeriksa jawaban dan buktimu.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-5 h-5 rounded-full bg-white border border-slate-900 flex items-center justify-center text-[11px] font-bold shrink-0">2</span>
                            <span>Kamu dapat notifikasi: disetujui atau ditolak.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-5 h-5 rounded-full bg-white border border-slate-900 flex items-center justify-center text-[11px] font-bold shrink-0">3</span>
                            <span>Kalau disetujui, ambil barangnya di PJ (Resepsionis, Gedung Ki Hadjar) dengan membawa KTM.</span>
                        </li>
                    </ol>
                </div>
            </aside>
        </form>
    </main>

    <script>
        (function () {
            const typeInput = document.getElementById('contact_type');
            const valueInput = document.getElementById('contact_value');
            const defaults = {
                whatsapp: @json($defaultWhatsapp),
                line: @json($defaultLine),
            };

            document.querySelectorAll('.contact-tab').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.dataset.type;
                    typeInput.value = selected;
                    document.querySelectorAll('.contact-tab').forEach((b) => {
                        const active = b.dataset.type === selected;
                        b.classList.toggle('bg-slate-900', active);
                        b.classList.toggle('text-white', active);
                        b.classList.toggle('bg-white', !active);
                        b.classList.toggle('text-slate-800', !active);
                    });
                    valueInput.placeholder = selected === 'line' ? 'ID LINE kamu' : '0812-3456-7890';
                    if (defaults[selected]) {
                        valueInput.value = defaults[selected];
                    }
                });
            });

            const fileInput = document.getElementById('proof_images');
            const grid = document.getElementById('proof-preview-grid');
            fileInput?.addEventListener('change', () => {
                grid.querySelectorAll('.preview-thumb').forEach((el) => el.remove());
                const files = Array.from(fileInput.files || []).slice(0, 3);
                files.forEach((file) => {
                    const url = URL.createObjectURL(file);
                    const box = document.createElement('div');
                    box.className = 'preview-thumb w-28 h-28 rounded-xl border-2 border-slate-900 overflow-hidden bg-white';
                    box.innerHTML = `<img src="${url}" alt="Preview bukti" class="w-full h-full object-cover">`;
                    grid.prepend(box);
                });
            });
        })();
    </script>
</body>
</html>