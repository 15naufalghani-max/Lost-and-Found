@extends('layouts.app')

@section('title', 'Ubah Laporan — SEEKLY')

@section('content')
@vite(['resources/css/items.css', 'resources/js/items.js'])

@php $type = $item->type ?? 'lost'; @endphp

<div class="it-page">
    <main class="it-container it-main">
        <a class="it-back" href="{{ route('items.show', $item) }}">← Kembali ke detail</a>

        <span class="it-pill {{ $type === 'found' ? 'it-pill--found' : 'it-pill--lost' }}">Ubah laporan</span>
        <h1 class="it-title">Ubah laporan</h1>

        <div class="it-layout">
            <div class="it-panel">
                @include('items.partials.form', ['item' => $item, 'type' => $type])
            </div>
            @include('items.partials.form-aside', ['type' => $type])
        </div>
    </main>
</div>
@endsection