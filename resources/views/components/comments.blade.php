@props([
    'item' => null,
    
])

@php
    // Dummy Data
    $commentList = $item
        ? $item->comments
        : collect([
            (object) [
                'id' => 1,
                'user_id' => null,
                'user' => (object) ['name' => 'Rizky Pratama'],
                'created_at' => '3 jam lalu',
                'body' => 'Kayaknya ini punya teman sekelasku di kelas Pemrograman Web, nanti aku kabari dia ya.',
                'user_avatar' => null,
            ],
            (object) [
                'id' => 2,
                'user_id' => null,
                'user' => (object) ['name' => 'Aulia Zahra'],
                'created_at' => '1 jam lalu',
                'body' => 'Kalau pemiliknya mau klaim, bisa langsung lewat tombol Ajukan Klaim di atas.',
                'user_avatar' => null,
            ],
        ]);
@endphp

<section class="comment-wrapper" id="commentsSection">
    {{-- Heading + Counter Lingkaran --}}
    <div class="comment-header-row">
        <h3 class="comment-heading">Komentar</h3>
        <span class="comment-count-badge">{{ $commentList->count() }}</span>
    </div>

    {{-- Form Input Komentar --}}
    <form action="{{ $item ? route('comments.store', $item) : url()->current() }}" method="POST" class="comment-form-card">
        @csrf
        <div class="comment-field">
            <label for="comment_body" class="comment-label">Tulis Komentar</label>
            <textarea
                id="comment_body"
                name="body"
                rows="3"
                maxlength="1000"
                class="comment-textarea"
                placeholder='Mis. "Kayaknya ini punya teman sekelasku, nanti aku kabari dia."'
                required
            >{{ old('body') }}</textarea>

            @error('body')
                <p class="comment-error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="comment-form-meta">
            <p class="comment-hint">Komentar dapat dibaca semua warga FIK. Jangan tulis ciri rahasia barang!</p>
            <span class="comment-char-counter" id="commentCharCounter">0/1000</span>
        </div>

        <div class="comment-actions">
            <button type="submit" class="comment-btn">Kirim</button>
        </div>
    </form>

    {{-- Daftar Komentar --}}
    <div class="comment-list">
        @forelse ($commentList as $comment)
           @php
                $displayName = $comment->user?->name ?? $comment->user_name ?? 'Pengguna';
                $initial     = mb_strtoupper(mb_substr($displayName, 0, 1));
                $avatar      = $comment->user_avatar ?? $comment->user?->avatar ?? null;
                $time        = $comment->created_at instanceof \Carbon\CarbonInterface
                    ? $comment->created_at->diffForHumans()
                    : ($comment->created_at ?? 'Baru saja');
            @endphp

            <div class="comment-row">
                {{-- PFP / Avatar di sebelah kiri luar box komentar --}}
                <div class="comment-avatar" aria-hidden="true">
                    @if ($avatar)
                        <img src="{{ $avatar }}" alt="Foto {{ $displayName }}">
                    @else
                        <span>{{ $initial }}</span>
                    @endif
                </div>

                {{-- Kotak Komentar Putih --}}
                <div class="comment-item">
                    <div class="comment-item-header">
                        <strong class="comment-author">{{ $displayName }}</strong>
                        <span class="comment-time">{{ $time }}</span>

                        {{-- Tombol Hapus Komentar: hanya muncul pada pemilik komentar --}}
                        @if ($item && auth()->check() && (auth()->id() === $comment->user_id || auth()->id() === $item->user_id))
                            <form
                                action="{{ route('comments.destroy', $comment) }}"
                                method="POST"
                                class="comment-delete-form"
                                onsubmit="return confirm('Yakin ingin menghapus komentar ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="comment-delete-btn">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p class="comment-body">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <div class="comment-empty-box">
                <p class="comment-empty">Jadilah yang pertama memberikan komentar!</p>
            </div>
        @endforelse
    </div>
</section>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    const textarea = document.getElementById('comment_body');
    const counter  = document.getElementById('commentCharCounter');

    if (!textarea || !counter) return;

    const updateCount = () => {
        counter.textContent = `${textarea.value.length}/1000`;
    };

    textarea.addEventListener('input', updateCount);
    updateCount();
});
</script>
@endonce