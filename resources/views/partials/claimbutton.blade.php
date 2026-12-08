{{-- Claim Button, ditaruh di card barang yang hilang (pov Seeker) --}}
@php
    // Data dummy sementara untuk preview (dihapus saat integrasi dengan Backend)
    $isOwner    = $isOwner ?? false;    // Pemilik postingan tidak bisa mengklaim barangnya sendiri
    $hasClaimed = $hasClaimed ?? false; // Ubah ke true untuk tes tampilan saat user sudah mengajukan klaim
    $isFound    = $isFound ?? false;    // Jika barang sudah kembali ke pemilik, tombol disembunyikan
    $claimUrl   = $claimUrl ?? '#';     // Nanti diisi route form pengajuan klaim 
@endphp

@if (!$isOwner && !$isFound)
    <div class="claim-btn-wrapper">
        @if ($hasClaimed)
            {{-- Status jika user sudah mengirim bukti klaim & menunggu verifikasi --}}
            <button type="button" class="claim-btn claim-btn-pending" disabled>
                ⏳ Menunggu Verifikasi Klaim
            </button>
        @else
            {{-- Tombol utama untuk klaim barang --}}
            <a href="{{ $claimUrl }}" class="claim-btn"> {{-- Taruh route disini --}}
                Klaim Barang Ini
            </a>
        @endif
    </div>
@endif