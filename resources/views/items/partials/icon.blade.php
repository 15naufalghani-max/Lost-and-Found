{{-- Ikon kecil untuk tampilan. Pakai emoji supaya gampang diganti.
     Bisa dipanggil pakai nama ikon atau kategori barang. --}}
     
@php
    // Daftar nama ikon dan emojinya. Kalau mau ganti, tinggal ubah di sini.
    $emoji = [
        'laptop'     => '💻',
        'wallet'     => '👛',
        'headphones' => '🎧',
        'key'        => '🔑',
        'bottle'     => '🥤',
        'bag'        => '🎒',
        'book'       => '📚',
        'umbrella'   => '☂️',
        'box'        => '📦',
        'pin'        => '📍',
        'clock'      => '🕒',
        'calendar'   => '📅',
        'search'     => '🔍',
        'filter'     => '⚙️',
        'plus'       => '➕',
        'check'      => '✔️',
        'info'       => 'ℹ️',
        'arrow'      => '→',
        'x'          => '✕',
        'edit'       => '✏️',
        'trash'      => '🗑️',
        'sparkle'    => '✨',
        'archive'    => '🗃️',
        'lock'       => '🔒',
        'camera'     => '📷',
        'warning'    => '⚠️',
    ];

    // Ikon buat tiap kategori. Kalau nama kategori di database beda, ganti di sini.
    $categoryIcons = [
        'Elektronik' => 'laptop', 'Dompet & kartu' => 'wallet', 'Earphone & aksesori' => 'headphones',
        'Kunci' => 'key', 'Botol & tumbler' => 'bottle', 'Tas' => 'bag',
        'Buku & alat tulis' => 'book', 'Payung' => 'umbrella', 'Lainnya' => 'box',
    ];

    $iconName = $name ?? ($categoryIcons[$category ?? ''] ?? 'box');
@endphp
<span class="{{ $class ?? 'it-icon' }}" aria-hidden="true">{{ $emoji[$iconName] ?? $emoji['box'] }}</span>