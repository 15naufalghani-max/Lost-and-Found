<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Klaim {{ $claim->claim_code }} — SEEKLY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF6E8; color: #1E293B; }
        .font-display { font-family: 'League Spartan', sans-serif; }
        .seekly-card { background: #FFFFFF; border: 2px solid #1E293B; border-radius: 16px; box-shadow: 4px 4px 0 #1E293B; }
        .seekly-btn-primary { background: #C86D2D; color: #FFFFFF; border: 2px solid #1E293B; border-radius: 9999px; font-weight: 600; box-shadow: 3px 3px 0 #1E293B; }
        .seekly-btn-secondary { background: #FFFFFF; color: #1E293B; border: 2px solid #1E293B; border-radius: 9999px; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    @php
        $isPickedUp = $claim->isPickedUp();
        $isApproved = $claim->isApprovedAwaitingPickup();
        $isRejected = $claim->isRejected();
        $isPending = $claim->isPending();

        if ($isPickedUp) {
            $statusLabel = 'Sudah diambil';
            $statusBadgeClass = 'bg-[#A8C677] text-slate-900';
            $stepLevel = 4;
        } elseif ($isApproved) {
            $statusLabel = 'Disetujui · siap diambil';
            $statusBadgeClass = 'bg-[#A8C677] text-slate-900';
            $stepLevel = 3;
        } elseif ($isRejected) {
            $statusLabel = 'Ditolak';
            $statusBadgeClass = 'bg-red-200 text-red-900';
            $stepLevel = 3;
        } else {
            $statusLabel = 'Menunggu verifikasi Admin';
            $statusBadgeClass = 'bg-[#FDE08D] text-slate-900';
            $stepLevel = 2;
        }
    @endphp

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
            <span class="px-3 py-1 rounded-full bg-white border-2 border-slate-900 text-xs font-semibold">
                {{ auth()->user()->name }}
            </span>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-800 hover:underline">
            &larr; Kembali ke detail barang
        </a>

        @if (session('status'))
            <div class="mt-4 rounded-xl bg-emerald-50 border-2 border-emerald-800 p-3.5 text-sm text-emerald-900 font-medium">
                {{ session('status') }}
            </div>
        @endif

        {{-- Header Status Klaim --}}
        <div class="mt-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full border-2 border-slate-900 text-xs font-bold {{ $statusBadgeClass }}">
                {{ $statusLabel }}
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">
                Klaim: {{ $item->title }}
            </h1>
            <p class="text-sm text-slate-600 mt-0.5">
                Diajukan {{ $claim->created_at->translatedFormat('j M Y') }}
            </p>
        </div>

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Stepper + Ringkasan Klaim --}}
            <div class="lg:col-span-8 space-y-5">
                {{-- Card 4-Step Progress Stepper --}}
                <section class="seekly-card p-6">
                    <div class="grid grid-cols-4 gap-2 text-center relative">
                        {{-- Step 1: Diajukan --}}
                        <div class="flex flex-col items-center">
                            <span class="w-8 h-8 rounded-full bg-[#A8C677] border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">&#10003;</span>
                            <span class="mt-2 text-xs font-semibold text-slate-900">Diajukan</span>
                        </div>

                        {{-- Step 2: Diverifikasi Admin --}}
                        <div class="flex flex-col items-center">
                            @if ($stepLevel >= 3)
                                <span class="w-8 h-8 rounded-full bg-[#A8C677] border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">&#10003;</span>
                            @else
                                <span class="w-8 h-8 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">2</span>
                            @endif
                            <span class="mt-2 text-xs font-semibold text-slate-900">Diverifikasi Admin</span>
                        </div>

                        {{-- Step 3: Disetujui / Ditolak --}}
                        <div class="flex flex-col items-center">
                            @if ($isRejected)
                                <span class="w-8 h-8 rounded-full bg-red-600 text-white border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">&#10005;</span>
                                <span class="mt-2 text-xs font-semibold text-red-700">Ditolak</span>
                            @elseif ($stepLevel >= 3)
                                <span class="w-8 h-8 rounded-full bg-[#A8C677] border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">&#10003;</span>
                                <span class="mt-2 text-xs font-semibold text-slate-900">Disetujui</span>
                            @else
                                <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 border-2 border-slate-300 flex items-center justify-center text-xs font-bold">3</span>
                                <span class="mt-2 text-xs font-medium text-slate-400">Disetujui</span>
                            @endif
                        </div>

                        {{-- Step 4: Diambil di PJ --}}
                        <div class="flex flex-col items-center">
                            @if ($isPickedUp)
                                <span class="w-8 h-8 rounded-full bg-[#A8C677] border-2 border-slate-900 flex items-center justify-center text-xs font-extrabold">&#10003;</span>
                                <span class="mt-2 text-xs font-semibold text-slate-900">Diambil di PJ</span>
                            @else
                                <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 border-2 border-slate-300 flex items-center justify-center text-xs font-bold">4</span>
                                <span class="mt-2 text-xs font-medium text-slate-400">Diambil di PJ</span>
                            @endif
                        </div>
                    </div>

                    {{-- Banner Dinamis Sesuai Status --}}
                    @if ($isPending)
                        <div class="mt-5 rounded-xl bg-[#FAF6E8] border-2 border-slate-900 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-sm text-slate-900">Klaimmu sedang diperiksa Admin.</p>
                                <p class="text-xs text-slate-600 mt-0.5">Kamu akan dapat notifikasi begitu ada keputusan. Belum perlu datang ke PJ.</p>
                            </div>
                            @can('cancel', $claim)
                                <form method="POST" action="{{ route('claims.cancel', $claim) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="seekly-btn-secondary px-4 py-1.5 text-xs cursor-pointer">
                                        Batalkan Klaim
                                    </button>
                                </form>
                            @endcan
                        </div>
                    @elseif ($isApproved)
                        <div class="mt-5 rounded-xl bg-[#EEF6E2] border-2 border-slate-900 p-4 space-y-3">
                            <div>
                                <p class="font-bold text-sm text-slate-900">Klaim disetujui! Ambil barangmu di PJ.</p>
                                <p class="text-xs text-slate-700 mt-1">
                                    Datang ke Resepsionis, Gedung Ki Hadjar (Senin–Jumat, 08.00–16.00). Bawa KTM dan tunjukkan kode klaim ini ke PJ.
                                </p>
                            </div>
                            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-xl bg-white border-2 border-slate-900">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kode Klaim</span>
                                <span class="font-display text-lg font-extrabold text-slate-900">{{ $claim->claim_code }}</span>
                            </div>
                        </div>
                    @elseif ($isRejected)
                        <div class="mt-5 rounded-xl bg-red-50 border-2 border-red-800 p-4 space-y-3">
                            <div>
                                <p class="font-bold text-sm text-red-900">Klaimmu ditolak.</p>
                                <p class="text-xs text-red-800 mt-1">
                                    Alasan dari Admin: "{{ $claim->rejection_reason }}". Kalau barang ini memang milikmu, kamu bisa mengajukan klaim lagi dengan bukti yang lebih kuat.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                @can('create', [\App\Models\Claim::class, $item])
                                    <a href="{{ route('claims.create', $item) }}" class="seekly-btn-primary px-4 py-2 text-xs">
                                        Ajukan klaim lagi
                                    </a>
                                @endcan
                                <a href="{{ route('items.index') }}" class="seekly-btn-secondary px-4 py-2 text-xs">
                                    Kembali ke Katalog
                                </a>
                            </div>
                        </div>
                    @elseif ($isPickedUp)
                        <div class="mt-5 rounded-xl bg-[#EEF6E2] border-2 border-slate-900 p-4 space-y-3">
                            <div>
                                <p class="font-bold text-sm text-slate-900">Barang sudah kamu ambil. Selesai!</p>
                                <p class="text-xs text-slate-700 mt-1">
                                    Diserahkan oleh PJ pada {{ optional($claim->picked_up_at)->translatedFormat('j M Y, H.i') }}. Terima kasih sudah memakai SEEKLY.
                                </p>
                            </div>
                            <a href="{{ url('/dashboard') }}" class="inline-block seekly-btn-primary px-4 py-2 text-xs">
                                Kembali ke Beranda
                            </a>
                        </div>
                    @endif
                </section>

                {{-- Card Ringkasan Klaimmu --}}
                <section class="seekly-card p-6 space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="font-display text-xl font-bold text-slate-900">Ringkasan klaimmu</h2>
                        <span class="px-2.5 py-0.5 rounded-full border border-slate-900 bg-slate-100 text-[11px] font-semibold">Privat</span>
                    </div>

                    <div class="space-y-3 text-sm border-t border-slate-200 pt-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pertanyaan</p>
                            <p class="font-medium text-slate-900 mt-0.5">{{ $item->verification_question }}</p>
                        </div>

                        <div class="border-t border-slate-100 pt-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jawabanmu</p>
                            <p class="font-medium text-slate-900 mt-0.5">{{ $claim->answer }}</p>
                        </div>

                        @if ($claim->notes)
                            <div class="border-t border-slate-100 pt-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Keterangan tambahan</p>
                                <p class="text-slate-700 mt-0.5">{{ $claim->notes }}</p>
                            </div>
                        @endif

                        <div class="border-t border-slate-100 pt-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kontak</p>
                            <p class="font-medium text-slate-900 mt-0.5">
                                {{ $claim->contact_type === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull; {{ $claim->contact_value ?: ($claim->user->whatsapp ?? '-') }}
                            </p>
                        </div>

                        @if ($claim->all_proof_images !== [])
                            <div class="border-t border-slate-100 pt-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Foto bukti</p>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($claim->all_proof_images as $idx => $path)
                                        <a href="{{ route('claims.proof', [$claim, $idx]) }}" target="_blank"
                                            class="w-24 h-24 rounded-xl border-2 border-slate-900 overflow-hidden bg-slate-100 block">
                                            <img src="{{ route('claims.proof', [$claim, $idx]) }}" alt="Bukti {{ $idx + 1 }}" class="w-full h-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Barang yang Diklaim & Info Ambil di PJ --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="seekly-card p-5 space-y-3">
                    <h2 class="font-display text-lg font-bold text-slate-900">Barang yang diklaim</h2>
                    <div class="flex items-start gap-3">
                        <div class="w-16 h-16 rounded-xl border-2 border-slate-900 bg-[#FDEBD6] overflow-hidden shrink-0 flex items-center justify-center">
                            @if (! empty($item->image_path ?? $item->photo ?? null))
                                <img src="{{ asset('storage/' . ($item->image_path ?? $item->photo)) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[10px] font-bold text-slate-600">FOTO</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap gap-1 mb-1">
                                <span class="px-2 py-0.5 rounded-full bg-[#FDE08D] border border-slate-900 text-[10px] font-semibold">Temuan</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#A8C677] border border-slate-900 text-[10px] font-semibold">
                                    {{ $isPickedUp ? 'Sudah dikembalikan' : ($isApproved ? 'Menunggu pengambilan' : 'Bisa diklaim') }}
                                </span>
                            </div>
                            <h3 class="font-bold text-sm text-slate-900">{{ $item->title }}</h3>
                            <p class="text-xs text-slate-600 mt-1">{{ $item->category }}</p>
                            <p class="text-xs text-slate-600">{{ $item->location }}</p>
                            <p class="text-xs text-slate-500">Ditemukan {{ $item->created_at->translatedFormat('j M Y') }}</p>
                        </div>
                    </div>
                </div>

                @if ($isApproved)
                    <div class="seekly-card p-5 bg-[#FAF6E8] space-y-2">
                        <h3 class="font-display text-base font-bold text-slate-900">Ambil di PJ</h3>
                        <p class="text-xs font-semibold text-slate-800">Resepsionis, Gedung Ki Hadjar</p>
                        <p class="text-xs text-slate-600">Senin–Jumat, 08.00–16.00</p>
                        <p class="text-xs text-slate-700 pt-1 border-t border-dashed border-slate-400">
                            Bawa KTM untuk dicocokkan dengan kode <strong>{{ $claim->claim_code }}</strong>.
                        </p>
                    </div>
                @endif
            </aside>
        </div>
    </main>
</body>
</html>