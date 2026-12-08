@extends('layouts.app')

@section('title', 'Status Klaim ' . ($claim->claim_code ?? '#' . $claim->id))

@php
    $isPickedUp = $claim->isPickedUp();
    $isApproved = $claim->isApprovedAwaitingPickup();
    $isRejected = $claim->isRejected();
    $isPending = $claim->isPending();

    if ($isPickedUp) {
        $statusLabel = 'Sudah diambil';
        $statusClass = 'status--high';
        $stepLevel = 4;
    } elseif ($isApproved) {
        $statusLabel = 'Disetujui · siap diambil';
        $statusClass = 'status--high';
        $stepLevel = 3;
    } elseif ($isRejected) {
        $statusLabel = 'Ditolak';
        $statusClass = 'status--medium';
        $stepLevel = 3;
    } else {
        $statusLabel = 'Menunggu verifikasi';
        $statusClass = 'status--open';
        $stepLevel = 2;
    }
@endphp

@section('content')
<div class="site-container" style="padding-block: 2rem 3.5rem;">
    <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:underline">
        &larr; Kembali ke detail barang
    </a>

    @if (session('status'))
        <div class="notice" style="margin-top: 1rem;">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="notice" style="margin-top: 1rem; border-color: var(--error); background: #fef2f2; color: #991b1b;">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Header Status Klaim --}}
    <div class="mt-4">
        <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
        <h1 class="section-title" style="margin-top: 0.5rem; font-size: clamp(1.75rem, 3.2vw, 2.5rem);">
            Klaim: {{ $item->title }}
        </h1>
        <p class="text-sm mt-1" style="color: var(--text-soft);">
            Diajukan {{ $claim->created_at->translatedFormat('j M Y, H.i') }} WIB
            @if ($claim->claim_code)
                &bull; Kode: <strong>{{ $claim->claim_code }}</strong>
            @endif
        </p>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Stepper + Ringkasan Klaim --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- Card 4-Step Progress Stepper --}}
            <section class="card" style="padding: 1.5rem; box-shadow: var(--shadow-card);">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    {{-- Step 1: Diajukan --}}
                    <div class="flex flex-col items-center">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                            style="background: var(--olive-500); border: var(--border-default);">&#10003;</span>
                        <span class="mt-2 text-xs font-semibold">Diajukan</span>
                    </div>

                    {{-- Step 2: Verifikasi --}}
                    <div class="flex flex-col items-center">
                        @if ($stepLevel >= 3)
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                                style="background: var(--olive-500); border: var(--border-default);">&#10003;</span>
                        @else
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                                style="background: var(--chocolate-500); color: var(--white); border: var(--border-default);">2</span>
                        @endif
                        <span class="mt-2 text-xs font-semibold">Diverifikasi</span>
                    </div>

                    {{-- Step 3: Disetujui / Ditolak --}}
                    <div class="flex flex-col items-center">
                        @if ($isRejected)
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                                style="background: var(--error); color: var(--white); border: var(--border-default);">&#10005;</span>
                            <span class="mt-2 text-xs font-semibold" style="color: var(--error);">Ditolak</span>
                        @elseif ($stepLevel >= 3)
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                                style="background: var(--olive-500); border: var(--border-default);">&#10003;</span>
                            <span class="mt-2 text-xs font-semibold">Disetujui</span>
                        @else
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                                style="background: var(--muted-bg); color: var(--text-muted); border: 2px solid var(--border);">3</span>
                            <span class="mt-2 text-xs font-medium" style="color: var(--text-muted);">Disetujui</span>
                        @endif
                    </div>

                    {{-- Step 4: Diambil --}}
                    <div class="flex flex-col items-center">
                        @if ($isPickedUp)
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold"
                                style="background: var(--olive-500); border: var(--border-default);">&#10003;</span>
                            <span class="mt-2 text-xs font-semibold">Selesai Diambil</span>
                        @else
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                                style="background: var(--muted-bg); color: var(--text-muted); border: 2px solid var(--border);">4</span>
                            <span class="mt-2 text-xs font-medium" style="color: var(--text-muted);">Selesai Diambil</span>
                        @endif
                    </div>
                </div>

                {{-- Banner Dinamis Sesuai Status --}}
                @if ($isPending)
                    <div class="mt-5 rounded-xl p-4 flex flex-wrap items-center justify-between gap-3"
                        style="background: var(--beige-500); border: var(--border-default);">
                        <div>
                            <p class="font-bold text-sm">Klaimmu sedang diperiksa.</p>
                            <p class="text-xs mt-0.5" style="color: var(--text-soft);">
                                Pemilik laporan atau verifikator sedang mencocokkan jawaban dan buktimu.
                            </p>
                        </div>
                        @can('cancel', $claim)
                            <form method="POST" action="{{ route('claims.cancel', $claim) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--plain btn--small cursor-pointer">
                                    Batalkan Klaim
                                </button>
                            </form>
                        @endcan
                    </div>
                @elseif ($isApproved)
                    <div class="mt-5 rounded-xl p-4 space-y-3"
                        style="background: var(--olive-100); border: var(--border-default);">
                        <div>
                            <p class="font-bold text-sm">Klaim disetujui! Silakan ambil barangmu.</p>
                            <p class="text-xs mt-1" style="color: var(--text-soft);">
                                Jika barang dititipkan di PJ, datang ke Resepsionis Gedung Ki Hadjar (Senin–Jumat, 08.00–16.00). Bawa KTM dan tunjukkan kode klaim di bawah ini.
                            </p>
                        </div>
                        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-xl"
                            style="background: var(--white); border: var(--border-default);">
                            <span class="eyebrow">Kode Klaim</span>
                            <span class="font-extrabold text-lg" style="font-family: var(--font-display);">{{ $claim->claim_code }}</span>
                        </div>
                    </div>
                @elseif ($isRejected)
                    <div class="mt-5 rounded-xl p-4 space-y-3"
                        style="background: #fef2f2; border: 2px solid var(--error);">
                        <div>
                            <p class="font-bold text-sm" style="color: #991b1b;">Klaimmu ditolak.</p>
                            <p class="text-xs mt-1" style="color: #7f1d1d;">
                                Alasan: "{{ $claim->rejection_reason }}". Jika barang ini memang milikmu, kamu dapat mengajukan klaim ulang dengan bukti yang lebih kuat.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @can('create', [\App\Models\Claim::class, $item])
                                <a href="{{ route('claims.create', $item) }}" class="btn btn--primary btn--small">
                                    Ajukan Klaim Lagi
                                </a>
                            @endcan
                            <a href="{{ route('items.index') }}" class="btn btn--plain btn--small">
                                Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                @elseif ($isPickedUp)
                    <div class="mt-5 rounded-xl p-4 space-y-3"
                        style="background: var(--olive-100); border: var(--border-default);">
                        <div>
                            <p class="font-bold text-sm">Barang sudah kamu ambil. Selesai!</p>
                            <p class="text-xs mt-1" style="color: var(--text-soft);">
                                Serah terima dicatat pada {{ optional($claim->picked_up_at)->translatedFormat('j M Y, H.i') }} WIB. Terima kasih telah menggunakan SEEKLY.
                            </p>
                        </div>
                        <a href="{{ route('home') }}" class="btn btn--primary btn--small">
                            Kembali ke Beranda
                        </a>
                    </div>
                @endif
            </section>

            {{-- Card Ringkasan Klaim --}}
            <section class="card space-y-4" style="padding: 1.5rem; box-shadow: var(--shadow-card);">
                <div class="flex items-center gap-2">
                    <h2 class="font-bold" style="font-family: var(--font-display); font-size: 1.3rem;">Ringkasan Klaim</h2>
                    <span class="tag" style="font-size: 11px; line-height: 18px;">Privat</span>
                </div>

                <div class="space-y-3 text-sm pt-3" style="border-top: 1px solid var(--border);">
                    @if ($item->verification_question)
                        <div>
                            <p class="eyebrow">Pertanyaan Verifikasi</p>
                            <p class="font-medium mt-0.5">{{ $item->verification_question }}</p>
                        </div>
                    @endif

                    <div class="pt-3" style="border-top: 1px solid var(--muted-bg);">
                        <p class="eyebrow">Jawaban Pengklaim</p>
                        <p class="font-medium mt-0.5">{{ $claim->answer }}</p>
                    </div>

                    @if ($claim->notes)
                        <div class="pt-3" style="border-top: 1px solid var(--muted-bg);">
                            <p class="eyebrow">Keterangan Tambahan</p>
                            <p class="mt-0.5" style="color: var(--text-soft);">{{ $claim->notes }}</p>
                        </div>
                    @endif

                    <div class="pt-3" style="border-top: 1px solid var(--muted-bg);">
                        <p class="eyebrow">Kontak</p>
                        <p class="font-medium mt-0.5">
                            {{ $claim->contact_type === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull;
                            {{ $claim->contact_value ?: ($claim->user->whatsapp ?? '-') }}
                        </p>
                    </div>

                    @if ($claim->all_proof_images !== [])
                        <div class="pt-3" style="border-top: 1px solid var(--muted-bg);">
                            <p class="eyebrow mb-2">Foto Bukti ({{ count($claim->all_proof_images) }})</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($claim->all_proof_images as $idx => $path)
                                    <a href="{{ route('claims.proof', [$claim, $idx]) }}" target="_blank"
                                        class="w-24 h-24 rounded-xl overflow-hidden block"
                                        style="border: var(--border-default); background: var(--muted-bg);">
                                        <img src="{{ route('claims.proof', [$claim, $idx]) }}" alt="Bukti {{ $idx + 1 }}" class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                @can('review', $claim)
                    <div class="pt-4 space-y-3" style="border-top: var(--border-dashed);">
                        @if (! empty($isSecretMatch))
                            <span class="status status--high">Jawaban cocok dengan kunci penemu</span>
                        @endif

                        @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $item->status === \App\Models\Item::STATUS_OPEN)
                            <div class="flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                    @csrf
                                    <button type="submit" class="btn btn--olive btn--small cursor-pointer">
                                        Setujui Klaim
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('claims.reject', $claim) }}" class="flex flex-wrap items-center gap-2 flex-1 min-w-[220px]">
                                    @csrf
                                    <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                        style="flex: 1; min-width: 160px; min-height: 38px; background: var(--white); border: var(--border-default); border-radius: var(--radius-pill); padding: 0.35rem 0.85rem; font-size: 0.82rem;">
                                    <button type="submit" class="btn btn--secondary btn--small cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                            <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn--primary btn--small cursor-pointer">
                                    Konfirmasi Sudah Diambil ({{ $claim->claim_code }})
                                </button>
                            </form>
                        @endif
                    </div>
                @endcan
            </section>
        </div>

        {{-- Kolom Kanan: Barang yang Diklaim & Info Pengambilan --}}
        <aside class="lg:col-span-4 space-y-5">
            <div class="card space-y-3" style="padding: 1.25rem; box-shadow: var(--shadow-subtle);">
                <h2 class="font-bold" style="font-family: var(--font-display); font-size: 1.15rem;">Barang yang Diklaim</h2>
                <div class="flex items-start gap-3">
                    <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 flex items-center justify-center"
                        style="border: var(--border-default); background: var(--peach-200);">
                        @if (! empty($item->image))
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-bold">FOTO</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap gap-1 mb-1">
                            <span class="tag" style="font-size: 10px; line-height: 16px; background: var(--amber-300);">Temuan</span>
                            <span class="tag tag--olive" style="font-size: 10px; line-height: 16px;">
                                {{ $isPickedUp ? 'Sudah dikembalikan' : ($isApproved ? 'Menunggu pengambilan' : 'Bisa diklaim') }}
                            </span>
                        </div>
                        <h3 class="font-bold text-sm">{{ $item->title }}</h3>
                        <p class="text-xs mt-1" style="color: var(--text-soft);">{{ $item->category }}</p>
                        <p class="text-xs" style="color: var(--text-soft);">{{ $item->location }}</p>
                        <p class="text-xs" style="color: var(--text-muted);">Ditemukan {{ $item->created_at->translatedFormat('j M Y') }}</p>
                    </div>
                </div>
            </div>

            @if ($isApproved)
                <div class="card space-y-2" style="padding: 1.25rem; background: var(--beige-500);">
                    <h3 class="font-bold" style="font-family: var(--font-display); font-size: 1.05rem;">Info Pengambilan</h3>
                    <p class="text-xs font-semibold">Resepsionis, Gedung Ki Hadjar (atau sesuai kesepakatan penemu)</p>
                    <p class="text-xs" style="color: var(--text-soft);">Senin–Jumat, 08.00–16.00 WIB</p>
                    <p class="text-xs pt-2" style="border-top: var(--border-dashed);">
                        Bawa KTM untuk dicocokkan dengan kode <strong>{{ $claim->claim_code }}</strong>.
                    </p>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection