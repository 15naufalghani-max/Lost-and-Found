@extends('layouts.app')

@section('title', 'Panel Verifikasi Klaim Admin PJ')

@section('content')
<div class="site-container" style="padding-top: 2rem; padding-bottom: 3rem;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
        <div>
            <span class="tag tag--olive">Panel Petugas PJ / Admin</span>
            <h1 style="font-size: 1.6rem; font-weight: 700; margin-top: 0.4rem;">Verifikasi Klaim Barang</h1>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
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
        <div class="notice" style="margin-top: 1rem;">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div style="margin-top: 1.5rem; display: grid; gap: 1rem;">
        @forelse ($claims as $claim)
            <article class="card" style="padding: 1.25rem; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
                <div style="max-width: 640px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                        <a href="{{ route('items.show', $claim->item) }}" style="font-weight: 700; font-size: 1.05rem; text-decoration: underline;">
                            {{ $claim->item->title }}
                        </a>
                        <span class="status {{ $claim->status === 'approved' ? 'status--high' : 'status--medium' }}">
                            {{ strtoupper($claim->status) }}
                        </span>
                        @if ($claim->claim_code)
                            <span class="tag tag--olive">{{ $claim->claim_code }}</span>
                        @endif
                    </div>

                    <p class="eyebrow" style="margin-top: 0.3rem;">
                        Pengklaim: {{ $claim->user->name }} (NIM {{ $claim->user->nim ?? '-' }}) · {{ $claim->created_at->diffForHumans() }}
                    </p>

                    @if ($claim->item->verification_question)
                        <p style="font-size: 0.85rem; margin-top: 0.5rem;"><strong>Pertanyaan:</strong> {{ $claim->item->verification_question }}</p>
                    @endif
                    <p style="font-size: 0.92rem; margin-top: 0.25rem;"><strong>Jawaban Pengklaim:</strong> {{ $claim->answer }}</p>
                    @if ($claim->notes)
                        <p style="font-size: 0.85rem; margin-top: 0.2rem; opacity: 0.85;"><strong>Catatan:</strong> {{ $claim->notes }}</p>
                    @endif

                    <div style="margin-top: 0.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.82rem;">
                        @if ($claim->is_secret_match)
                            <span class="status status--high">Cocok dengan jawaban rahasia</span>
                        @endif
                        @if ($claim->proof_image)
                            <a href="{{ route('claims.proof', $claim) }}" style="text-decoration: underline;">Unduh bukti privat</a>
                        @endif
                        <a href="{{ route('claims.show', $claim) }}" style="text-decoration: underline;">Lihat pelacakan</a>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; justify-content: center; gap: 0.5rem;">
                    @if ($claim->status === 'pending' && $claim->item->status === 'open')
                        <form method="POST" action="{{ route('claims.approve', $claim) }}">
                            @csrf
                            <button type="submit" class="btn btn--olive btn--small">Setujui Klaim</button>
                        </form>
                        <form method="POST" action="{{ route('claims.reject', $claim) }}" style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                            @csrf
                            <input type="text" name="rejection_reason" placeholder="Alasan penolakan"
                                style="border: 1px solid #1c1917; border-radius: 999px; padding: 0.3rem 0.75rem; font-size: 0.8rem;">
                            <button type="submit" class="btn btn--secondary btn--small">Tolak</button>
                        </form>
                    @elseif ($claim->status === 'approved' && ! $claim->picked_up_at)
                        <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--primary btn--small">Konfirmasi Diambil di PJ</button>
                        </form>
                    @elseif ($claim->picked_up_at)
                        <span class="eyebrow">Diambil {{ $claim->picked_up_at->format('d M Y, H:i') }}</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="card" style="padding: 1.5rem;">
                <p>Tidak ada data klaim pada filter status ini.</p>
            </div>
        @endforelse
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $claims->links() }}
    </div>
</div>
@endsection