{{-- Info tentang layanan PJ atau resepsionis. Dipakai di form temuan dan halaman detail.
    Judul kotak bisa diatur lewat $title. Kalau jam atau tempat berubah, edit di sini. --}}

@php
    $pjPlace = 'Resepsionis, Gedung Ki Hadjar';
    $pjHours = 'Senin–Jumat, 08.00–16.00';
@endphp
<div class="it-pj">
    @include('items.partials.icon', ['name' => 'pin', 'class' => 'it-icon it-icon--sm'])
    <div>
        <strong>{{ $title ?? 'Barang disimpan di PJ' }}</strong>
        <p>{{ $pjPlace }} · {{ $pjHours }}</p>
    </div>
</div>