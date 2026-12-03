<!--Komentar-->
@php
    $comments = $comments ?? [
        (object) [
            'id' => 1,
            'user_name' => 'Rafi Pratama',
            'created_at' => '10 menit lalu',
            'body' => 'BLABLABLABLA.',
            'user_avatar' => null,
        ],
        (object) [
            'id' => 2,
            'user_name' => 'Aulia Zahra',
            'created_at' => '2 menit lalu',
            'body' => 'BLABLBABLAblablabla',
            'user_avatar' => 'https://ui-avatars.com/api/?name=Aulia+Zahra&background=0D8ABC&color=fff',
            'replies' => []
        ]
    ];
@endphp

<<section class="comment-wrapper">
    <div class="comment-card">
        {{-- Judul --}}
        <h3 class="comment-heading">Komentar ({{ count($comments) }})</h3>

        {{-- Daftar Komentar --}}
        <div class="comment-list">
            @forelse ($comments as $comment)
                <div class="comment-item">
                    <div class="comment-item-header">
                        <strong class="comment-author">{{ $comment->user_name }}</strong>
                        <span class="comment-time">• {{ $comment->created_at }}</span>
                    </div>
                    <p class="comment-body">{{ $comment->body }}</p>
                </div>
            @empty
                <p class="comment-empty">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
            @endforelse
        </div>

        <hr class="comment-divider">

        {{-- Form Input Komentar --}}
        <form action="#" method="POST" class="comment-form">   {{-- BELUM ADA ACTIONNYA DISINI --}}
            @csrf
            <div class="comment-field">
                <label for="comment_body" class="comment-label">Tulis Komentar</label>
                <textarea id="comment_body" name="body" rows="4" class="comment-textarea"
                    placeholder="Tulis informasi tambahan yang kamu tahu..." required></textarea>
            </div>

            <div class="comment-actions">
                <button type="submit" class="comment-btn">Kirim Komentar</button>
            </div>
        </form>
    </div>
    </section>