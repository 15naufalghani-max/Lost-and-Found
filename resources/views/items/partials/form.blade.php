{{-- Form ini dipakai buat tambah dan edit laporan barang. $type buat menentukan barang hilang atau temuan, $item dipakai saat edit.
    Nama field disesuaikan sama model Item dan Form Request dari Kenny. novalidate supaya pesan error muncul dari Laravel. --}}

@php
    $item   = $item ?? null;
    $isEdit = $item && $item->exists;
    $type   = $type ?? old('type', $item->type ?? request('type', 'lost'));
    $isFound = $type === 'found';

    $categories = $categories ?? ['Elektronik', 'Dompet & kartu', 'Earphone & aksesori', 'Kunci', 'Botol & tumbler', 'Tas', 'Buku & alat tulis', 'Payung', 'Lainnya'];
    $locations  = $locations ?? ['Gedung FIK', 'Parkiran (semua area)', 'Perpustakaan', 'Kantin FIK', 'Masjid kampus', 'Musala', 'Lab Komputer', 'Lapangan', 'Taman depan'];

    $dateValue   = old('occurred_at', old('event_at', $item?->event_at ? \Illuminate\Support\Carbon::parse($item->event_at)->format('Y-m-d') : ''));
    $contactType = old('contact_type', $item->contact_type ?? 'whatsapp');
    $contactValue = old('contact_value', $item->contact_value ?? data_get(auth()->user(), 'whatsapp', data_get(auth()->user(), 'phone', '')));
    $descText    = old('description', $item->description ?? '');

    // Ambil foto yang sudah ada saat edit.
    $currentPhotos = collect($item->photos ?? [])->filter()->values();
    if ($currentPhotos->isEmpty() && ! empty($item->image)) { $currentPhotos = collect([$item->image]); }
    elseif ($currentPhotos->isEmpty() && ! empty($item->image_path)) { $currentPhotos = collect([$item->image_path]); }

    // Pesan error foto bisa datang dari "photos" atau "photos.0", "photos.1", dst.
    $photoError = $errors->first('photos') ?: collect($errors->get('photos.*'))->flatten()->first();
@endphp

<form class="it-form" method="POST" action="{{ $isEdit ? route('items.update', $item) : route('items.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <input type="hidden" name="type" value="{{ $type }}">

    @if ($errors->any())
        <div class="it-alert it-alert--error" role="alert">
            @include('items.partials.icon', ['name' => 'warning', 'class' => 'it-icon'])
            <div>
                <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki</strong>
                <p>Periksa bagian yang ditandai merah, lalu kirim lagi.</p>
            </div>
        </div>
    @endif

    {{-- 1. Barang apa --}}
    <section class="it-section">
        <h2 class="it-section__title"><span class="it-section__no">1</span> {{ $isFound ? 'Barang apa yang kamu temukan?' : 'Barang apa yang hilang?' }}</h2>

        <div class="it-form__row">
            <div class="it-field">
                <label class="it-label" for="name">Nama barang <span class="it-req" aria-hidden="true">*</span></label>
                <input class="it-input @error('name') is-invalid @enderror" id="name" name="name" type="text" maxlength="100" value="{{ old('name', $item->name ?? '') }}" placeholder="{{ $isFound ? 'Mis. Earphone nirkabel putih' : 'Mis. Dompet kulit hitam' }}" @error('name') aria-invalid="true" @enderror>
                <p class="it-help">Singkat dan jelas.</p>
                @error('name') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="it-field">
                <label class="it-label" for="category">Kategori <span class="it-req" aria-hidden="true">*</span></label>
                <select class="it-input @error('category') is-invalid @enderror" id="category" name="category" @error('category') aria-invalid="true" @enderror>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $item->category ?? '') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="it-field">
            <label class="it-label" for="description">Deskripsi <span class="it-req" aria-hidden="true">*</span></label>
            <textarea class="it-input @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="1000" placeholder="{{ $isFound ? 'Ciri umum yang boleh dilihat semua orang: warna, merek, ukuran, kondisi.' : 'Mis. warna, merek, ukuran, isi umum, dan kapan terakhir kamu memakainya.' }}" @error('description') aria-invalid="true" @enderror>{{ $descText }}</textarea>
            <span class="it-counter" data-counter="description">{{ mb_strlen($descText) }}/1000</span>
            <p class="it-help">
                @if ($isFound)
                    Tampil di katalog. Jangan tulis ciri paling rahasia; simpan itu di bagian Verifikasi kepemilikan.
                @else
                    Tampil di katalog. Ciri yang jelas membantu Smart Matching mencarikan barang temuan yang mirip.
                @endif
            </p>
            @error('description') <p class="it-error" role="alert">{{ $message }}</p> @enderror
        </div>
    </section>

    {{-- 2. Di mana & kapan --}}
    <section class="it-section">
        <h2 class="it-section__title"><span class="it-section__no">2</span> {{ $isFound ? 'Di mana & kapan ditemukan?' : 'Di mana & kapan hilang?' }}</h2>

        <div class="it-form__row">
            <div class="it-field">
                <label class="it-label" for="location">{{ $isFound ? 'Lokasi' : 'Lokasi terakhir' }} <span class="it-req" aria-hidden="true">*</span></label>
                <select class="it-input @error('location') is-invalid @enderror" id="location" name="location" @error('location') aria-invalid="true" @enderror>
                    <option value="">{{ $isFound ? 'Pilih gedung / area' : 'Pilih gedung / area terakhir' }}</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" @selected(old('location', $item->location ?? '') === $loc)>{{ $loc }}</option>
                    @endforeach
                </select>
                @error('location') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="it-field">
                <label class="it-label" for="occurred_at">{{ $isFound ? 'Tanggal ditemukan' : 'Tanggal hilang' }} <span class="it-req" aria-hidden="true">*</span></label>
                <input class="it-input @error('occurred_at') is-invalid @enderror" id="occurred_at" name="occurred_at" type="date" max="{{ now('Asia/Jakarta')->toDateString() }}" value="{{ $dateValue }}" @error('occurred_at') aria-invalid="true" @enderror>
                <p class="it-help">Tidak boleh lewat dari hari ini.</p>
                @error('occurred_at') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="it-field">
            <label class="it-label" for="location_detail">Detail lokasi <span class="it-optional">(opsional)</span></label>
            <input class="it-input" id="location_detail" name="location_detail" type="text" maxlength="100" value="{{ old('location_detail', $item->location_detail ?? '') }}" placeholder="Mis. lantai 3, dekat lift">
        </div>
    </section>

    {{-- 3. Foto --}}
    <section class="it-section">
        <h2 class="it-section__title"><span class="it-section__no">3</span> Foto barang</h2>

        <div class="it-field">
            <span class="it-label">{{ $isFound ? 'Foto barang temuan' : 'Foto barang' }} @if ($isFound)<span class="it-req" aria-hidden="true">*</span>@else<span class="it-optional">(opsional)</span>@endif</span>
            <div class="it-upload-row">
                @foreach ($currentPhotos as $path)
                    <img class="it-upload-thumb" src="{{ asset('storage/' . $path) }}" alt="Foto yang sudah diunggah">
                @endforeach
                <label class="it-upload @if ($photoError) is-invalid @endif">
                    <input type="file" name="photos[]" multiple accept="image/png,image/jpeg" data-upload>
                    @include('items.partials.icon', ['name' => 'plus', 'class' => 'it-icon'])
                    <span data-upload-label>Tambah foto</span>
                </label>
            </div>
            <p class="it-help">
                JPG/PNG, maks. 2 MB per foto, hingga 3 foto.
                @if ($isFound) Wajib untuk barang temuan. @else Kalau punya, foto membantu orang mengenali barangmu. @endif
                @if ($isEdit && $currentPhotos->isNotEmpty()) Unggah foto baru kalau mau mengganti. @endif
            </p>
            @if ($photoError) <p class="it-error" role="alert">{{ $photoError }}</p> @endif
        </div>

        <p class="it-alert it-alert--info" role="note">
            @include('items.partials.icon', ['name' => 'info', 'class' => 'it-icon it-icon--sm'])
            <span>Jangan perlihatkan {{ $isFound ? 'ciri rahasia atau ' : '' }}isi identitas (KTM, isi dompet) di foto. Foto tampil di katalog.</span>
        </p>
    </section>

    {{-- 4. Kontak (privat) --}}
    <section class="it-section">
        <h2 class="it-section__title"><span class="it-section__no">4</span> Kontak yang bisa dihubungi <span class="it-private">Privat</span></h2>

        <div class="it-field">
            <span class="it-label" id="contact-label">WhatsApp atau ID LINE <span class="it-req" aria-hidden="true">*</span></span>
            <div class="it-contact">
                <div class="it-segment" role="radiogroup" aria-labelledby="contact-label">
                    <input type="radio" id="contact-wa" name="contact_type" value="whatsapp" @checked($contactType === 'whatsapp')>
                    <label for="contact-wa">WhatsApp</label>
                    <input type="radio" id="contact-line" name="contact_type" value="line" @checked($contactType === 'line')>
                    <label for="contact-line">ID LINE</label>
                </div>
                <input class="it-input @error('contact_value') is-invalid @enderror" id="contact_value" name="contact_value" type="text" value="{{ $contactValue }}" placeholder="0812-3456-7890" aria-labelledby="contact-label" @error('contact_value') aria-invalid="true" @enderror>
            </div>
            <p class="it-help">Terisi otomatis dari Pengaturan. Tidak tampil publik, hanya dibagikan ke {{ $isFound ? 'pihak terkait' : 'penemu' }} dan PJ untuk koordinasi.</p>
            @error('contact_value') <p class="it-error" role="alert">{{ $message }}</p> @enderror
        </div>
    </section>

    @if ($isFound)

    {{-- 5. Verifikasi kepemilikan (cuma buat barang temuan) --}}
        <section class="it-section">
            <h2 class="it-section__title"><span class="it-section__no">5</span> Verifikasi kepemilikan <span class="it-private">Privat</span></h2>
            <p class="it-help">Dipakai Admin untuk memastikan barang diserahkan ke pemilik yang sah. Tidak tampil di katalog.</p>

            <div class="it-field">
                <label class="it-label" for="verification_question">Pertanyaan untuk pengklaim <span class="it-req" aria-hidden="true">*</span></label>
                <input class="it-input @error('verification_question') is-invalid @enderror" id="verification_question" name="verification_question" type="text" maxlength="150" value="{{ old('verification_question', $item->verification_question ?? '') }}" placeholder="Mis. Ada stiker apa di bagian bawah case?" @error('verification_question') aria-invalid="true" @enderror>
                <p class="it-help">Ditampilkan ke orang yang mengajukan klaim.</p>
                @error('verification_question') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="it-field">
                <label class="it-label" for="verification_answer">Jawaban yang benar <span class="it-req" aria-hidden="true">*</span></label>
                <input class="it-input @error('verification_answer') is-invalid @enderror" id="verification_answer" name="verification_answer" type="text" maxlength="150" value="{{ old('verification_answer', $item->verification_answer ?? '') }}" placeholder="Mis. stiker bintang kecil" @error('verification_answer') aria-invalid="true" @enderror>
                <p class="it-help">Hanya kamu dan Admin yang bisa melihat.</p>
                @error('verification_answer') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>
        </section>

    {{-- 6. Titipkan ke PJ (cuma buat barang temuan) --}}
        <section class="it-section">
            <h2 class="it-section__title"><span class="it-section__no">6</span> Titipkan ke PJ</h2>
            @include('items.partials.pj-box', ['title' => 'Resepsionis, Gedung Ki Hadjar'])
            <p class="it-help">Sebutkan nama barang yang kamu laporkan ke PJ.</p>

            <div class="it-field">
                <label class="it-check">
                    <input type="checkbox" name="pj_confirmed" value="1" @checked(old('pj_confirmed', $isEdit))>
                    <span>Saya akan menitipkan barang ini ke PJ. <span class="it-req" aria-hidden="true">*</span></span>
                </label>
                @error('pj_confirmed') <p class="it-error" role="alert">{{ $message }}</p> @enderror
            </div>
        </section>
    @else
        <p class="it-help">Pengumuman aktif 30 hari, lalu otomatis diarsipkan.</p>
    @endif

    <div class="it-form__footer">
        <span class="it-form__required"><span class="it-req" aria-hidden="true">*</span> wajib diisi</span>
        <div class="it-form__actions">
            <a class="it-btn it-btn--ghost" href="{{ $isEdit ? route('items.show', $item) : route('items.index') }}">Batal</a>
            <button class="it-btn it-btn--primary" type="submit">{{ $isEdit ? 'Simpan perubahan' : ($isFound ? 'Kirim laporan' : 'Kirim pengumuman') }}</button>
        </div>
    </div>
</form>