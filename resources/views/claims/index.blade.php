@extends('layouts.app')

@section('title', 'Panel Verifikasi Klaim Admin PJ — SEEKLY')

@section('content')
<div class="site-container" style="padding-block: 2rem 3.5rem;">
    <div class="flex flex-wrap justify-between items-end gap-4">
        <div>
            <span class="tag tag--olive">Panel Petugas PJ / Admin</span>
            <h1 class="section-title" style="margin-top: 0.5rem; font-size: clamp(1.75rem, 3vw, 2.35rem);">
                Verifikasi Klaim Barang
            </h1>
            <p class="section-text" style="margin-top: 0.25rem; font-size: 0.92rem;">
                Periksa jawaban verifikasi, bukti foto kepemilikan, dan konfirmasi serah terima barang di PJ.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach ([
                'pending' => 'Menunggu',
                'approved' => 'Disetujui',
                'picked_up' => 'Sudah Diambil',
                'rejected' => 'Ditolak',
                'all' => 'Semua',
            ] as $key => $label)
                <a href="{{ route('admin.claims.index', ['status' => $key]) }}"
                    class="btn btn--small {{ $statusFilter === $key ? 'btn--primary' : 'btn--secondary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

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

    <div class="mt-6 space-y-4">
        @forelse ($claims as $claim)
            @php
                $badgeClass = match ($claim->status) {
                    \App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP => 'status--high',
                    \App\Models\Claim::STATUS_REJECTED => 'status--medium',
                    default => 'status--open',
                };
            @endphp

            <article class="card" style="padding: 1.4rem; box-shadow: var(--shadow-card);">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                    <div class="space-y-2.5 flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('items.show', $claim->item) }}"
                                style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; text-decoration: underline;">
                                {{ $claim->item->title ?? $claim->item->name ?? 'Barang' }}
                            </a>
                            <span class="status {{ $badgeClass }}">
                                {{ strtoupper(str_replace('_', ' ', $claim->status)) }}
                            </span>
                            @if ($claim->claim_code)
                                <span class="tag tag--olive" style="font-size: 11px; line-height: 18px;">
                                    {{ $claim->claim_code }}
                                </span>
                            @endif
                            @if ($claim->is_secret_match)
                                <span class="status status--high">Cocok dengan jawaban rahasia</span>
                            @endif
                        </div>

                        <p class="eyebrow">
                            Pengklaim: {{ $claim->user->name }} (NIM {{ $claim->user->nim ?? '-' }})
                            &bull; {{ $claim->created_at->translatedFormat('j M Y, H.i') }} WIB
                        </p>

                        <div class="rounded-xl p-3.5 text-sm space-y-1.5" style="background: var(--beige-400); border: 1.5px solid var(--border);">
                            @if ($claim->item->verification_question)
                                <p class="text-xs" style="color: var(--text-soft);">
                                    <strong>Pertanyaan Penemu:</strong> {{ $claim->item->verification_question }}
                                </p>
                            @endif
                            <p><strong>Jawaban Pengklaim:</strong> {{ $claim->answer }}</p>
                            @if ($claim->notes)
                                <p class="text-xs" style="color: var(--text-soft);">
                                    <strong>Keterangan Tambahan:</strong> {{ $claim->notes }}
                                </p>
                            @endif
                            <p class="text-xs">
                                <strong>Kontak:</strong>
                                {{ ($claim->contact_type ?? 'whatsapp') === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull;
                                {{ $claim->contact_value ?: ($claim->user->whatsapp ?? '-') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs pt-1">
                            @foreach ($claim->all_proof_images as $idx => $path)
                                <a href="{{ route('claims.proof', [$claim, $idx]) }}" target="_blank"
                                    style="font-weight: 600; color: var(--chocolate-700); text-decoration: underline;">
                                    Lihat Bukti #{{ $idx + 1 }}
                                </a>
                            @endforeach

                            <a href="{{ route('claims.show', $claim) }}"
                                style="font-weight: 600; text-decoration: underline;">
                                Halaman Status Klaim
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center gap-2 lg:min-w-[260px]">
                        @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $claim->item->status === \App\Models\Item::STATUS_OPEN)
                            <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                @csrf
                                <button type="submit" class="btn btn--olive btn--small w-full cursor-pointer">
                                    Setujui Klaim
                                </button>
                            </form>
                            <form method="POST" action="{{ route('claims.reject', $claim) }}" class="flex flex-wrap items-center gap-1.5">
                                @csrf
                                <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                    style="flex: 1; min-width: 150px; min-height: 38px; background: var(--white); border: var(--border-default); border-radius: var(--radius-pill); padding: 0.3rem 0.85rem; font-size: 0.8rem;">
                                <button type="submit" class="btn btn--secondary btn--small cursor-pointer">
                                    Tolak
                                </button>
                            </form>
                        @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                            <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn--primary btn--small w-full cursor-pointer">
                                    Konfirmasi Diambil di PJ ({{ $claim->claim_code }})
                                </button>
                            </form>
                        @elseif ($claim->picked_up_at)
                            <span class="status status--open">
                                Diambil {{ $claim->picked_up_at->translatedFormat('j M Y, H.i') }} WIB
                            </span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="card" style="padding: 1.75rem; box-shadow: var(--shadow-subtle);">
                <p class="font-semibold">Tidak ada data klaim pada filter status ini.</p>
                <p class="text-xs mt-1" style="color: var(--text-soft);">Pilih tab status lain di kanan atas untuk melihat riwayat klaim.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $claims->links() }}
    </div>
</div>
@endsection