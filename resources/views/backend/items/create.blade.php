@extends('layouts.app')

@section('title', 'Buat Laporan — SEEKLY')

@section('content')
@vite(['resources/css/items.css', 'resources/js/items.js'])

@php
    // Ambil jenis laporan dari URL atau isian sebelumnya kalau form gagal dikirim.
    $type    = old('type', request('type')) === 'found' ? 'found' : 'lost';
    $isFound = $type === 'found';
@endphp

<div class="it-page">
    <main class="it-container it-main">
        <a class="it-back" href="{{ route('items.index') }}">← Kembali</a>

        <span class="it-pill {{ $isFound ? 'it-pill--found' : 'it-pill--lost' }}">{{ $isFound ? 'Lapor Temuan' : 'Lapor Kehilangan' }}</span>
        <h1 class="it-title">{{ $isFound ? 'Laporkan barang yang kamu temukan.' : 'Laporkan barang yang hilang.' }}</h1>
        <p class="it-lead">
            @if ($isFound)
                Terima kasih sudah peduli. Barang dititipkan ke PJ dan baru diserahkan ke pemilik setelah klaimnya diverifikasi Admin.
            @else
                Pengumumanmu tampil di katalog selama 30 hari. Kamu akan dikabari kalau ada yang menemukan barangnya.
            @endif
        </p>

        {{-- Pilih mau lapor kehilangan atau temuan. Form akan nyesuaikan pilihan. --}}
        <nav class="it-tabs" aria-label="Jenis laporan">
            <a class="it-tab {{ ! $isFound ? 'is-active' : '' }}" href="{{ route('items.create', ['type' => 'lost']) }}">Kehilangan</a>
            <a class="it-tab {{ $isFound ? 'is-active' : '' }}" href="{{ route('items.create', ['type' => 'found']) }}">Temuan</a>
        </nav>

        <div class="it-layout">
            <div class="it-panel">
                @include('items.partials.form', ['type' => $type])
            </div>
            @include('items.partials.form-aside', ['type' => $type])
        </div>
    </main>
</div>
@endsection