@extends('layouts.app')

@section('title', 'Status Klaim — ' . $claim->item->title)

@section('content')
<div class="site-container" style="padding-top: 2rem; padding-bottom: 3rem; max-width: 780px;">
    <a href="{{ route('items.show', $claim->item) }}" style="font-size: 0.9rem; text-decoration: underline;">&larr; Kembali ke Detail Barang</a>

    @if (session('status'))
        <div class="notice" style="margin-top: 1rem;">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <section class="card" style="padding: 1.75rem; margin-top: 1rem;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem;">
            <div>
                <p class="eyebrow">Pelacakan Klaim #{{ $claim->id }}</p>
                <h1 style="font-size: 1.4rem; font-weight: 700;">{{ $claim->item->title }}</h1>
            </div>
            <span class="status {{ $claim->status === 'approved' ? 'status--high' : 'status--medium' }}">
                {{ strtoupper($claim->status) }}
            </span>
        </div>

        @if ($claim->claim_code)
            <div class="notice" style="margin-top: 1rem;">
                <p><strong>Kode Pengambilan Barang: {{ $claim->claim_code }}</strong> — Tunjukkan kode ini beserta KTM saat serah terima dengan penemu atau petugas PJ.</p>
            </div>
        @endif

        @if ($claim->status === 'rejected' && $claim->rejection_reason)
            <div class="notice" style="margin-top: 1rem;">
                <p><strong>Alasan Penolakan:</strong> {{ $claim->rejection_reason }}</p>
            </div>
        @endif

        <ol class="steps" style="margin-top: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));">
            <li class="card step" style="padding: 1rem;">
                <p class="step__number">01</p>
                <h3 class="step__title" style="font-size: 0.95rem;">Klaim Diajukan</h3>
                <p class="step__text" style="font-size: 0.8rem;">{{ $claim->created_at->format('d M Y, H:i') }}</p>
            </li>
            <li class="card step" style="padding: 1rem;">
                <p class="step__number">02</p>
                <h3 class="step__title" style="font-size: 0.95rem;">Verifikasi Ciri</h3>
                <p class="step__text" style="font-size: 0.8rem;">{{ $claim->reviewed_at ? 'Diperiksa '.$claim->reviewed_at->format('d M Y, H:i') : 'Menunggu pemeriksaan' }}</p>
            </li>
            <li class="card step" style="padding: 1rem;">
                <p class="step__number">03</p>
                <h3 class="step__title" style="font-size: 0.95rem;">Keputusan</h3>
                <p class="step__text" style="font-size: 0.8rem;">
                    @if ($claim->status === 'approved') Disetujui ({{ $claim->claim_code }})
                    @elseif ($claim->status === 'rejected') Ditolak
                    @else Menunggu keputusan
                    @endif
                </p>
            </li>
            <li class="card step" style="padding: 1rem;">
                <p class="step__number">04</p>
                <h3 class="step__title" style="font-size: 0.95rem;">Serah Terima</h3>
                <p class="step__text" style="font-size: 0.8rem;">{{ $claim->picked_up_at ? 'Selesai '.$claim->picked_up_at->format('d M Y, H:i') : 'Belum diambil' }}</p>
            </li>
        </ol>

        <div style="margin-top: 1.25rem; font-size: 0.92rem; display: grid; gap: 0.45rem;">
            <p><strong>Pengklaim:</strong> {{ $claim->user->name }} ({{ $claim->user->nim ?? $claim->user->email }})</p>
            <p><strong>Jawaban Verifikasi:</strong> {{ $claim->answer }}</p>
            @if ($claim->notes)
                <p><strong>Catatan Tambahan:</strong> {{ $claim->notes }}</p>
            @endif
            @if ($claim->proof_image)
                <p style="margin-top: 0.35rem;">
                    <a href="{{ route('claims.proof', $claim) }}" class="btn btn--secondary btn--small">Unduh Bukti Kepemilikan Privat</a>
                </p>
            @endif
        </div>
    </section>
</div>
@endsection