{{-- Dipanggil di backend/items/show untuk barang Kehilangan oleh user non-pemilik --}}
@auth
    @if ($item->type === \App\Models\Item::TYPE_LOST && auth()->id() !== $item->user_id)
        @php
            $hasFoundErrors = $errors->hasAny(['found_location', 'found_at', 'description', 'photos', 'photos.*', 'contact_type', 'contact_value', 'pj_confirmed']);
            $user = auth()->user();
            $defaultContactType = old('contact_type', 'whatsapp');
            $defaultContactValue = old('contact_value', $defaultContactType === 'line' ? ($user->line_id ?? '') : ($user->whatsapp ?? ''));
        @endphp

        @if (session('found_sent'))
            <div class="notice" style="margin-bottom: 1rem; background: var(--olive-100); border: var(--border-default);">
                <div>
                    <p class="font-bold text-sm">Info terkirim!</p>
                    <p class="text-xs mt-1" style="color: var(--text-soft);">
                        Pembuat pengumuman sudah diberi tahu. Sekarang titipkan barangnya ke PJ (Resepsionis, Gedung Ki Hadjar, Senin–Jumat 08.00–16.00) dan sebutkan judul pengumuman "{{ $item->title }}".
                    </p>
                </div>
            </div>
        @endif

        @if ($item->status === \App\Models\Item::STATUS_OPEN && ! $item->isExpired())
            <details class="w-full" @if ($hasFoundErrors) open @endif>
                <summary class="it-btn it-btn--primary cursor-pointer" style="list-style: none;">
                    Saya Menemukan Barang Ini
                </summary>

                <div class="card mt-4 space-y-4" style="padding: 1.25rem; background: var(--white); box-shadow: var(--shadow-card);">
                    <div>
                        <span class="tag tag--olive" style="font-size: 11px;">Dikirim privat</span>
                        <h3 class="font-bold text-base mt-2">Saya menemukan barang ini</h3>
                        <p class="text-xs mt-1" style="color: var(--text-soft);">
                            Hanya pembuat pengumuman dan Admin/PJ yang menerima info ini. Jangan tulis di komentar publik.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('found-responses.store', $item) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="found_location" class="block text-xs font-semibold mb-1">
                                    Lokasi ditemukan <span style="color: var(--error);">*</span>
                                </label>
                                <select id="found_location" name="found_location" required
                                    style="width: 100%; height: 40px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.7rem; font-size: 0.85rem;">
                                    <option value="">Pilih lokasi</option>
                                    @foreach (\App\Models\Item::LOCATIONS as $loc)
                                        <option value="{{ $loc }}" @selected(old('found_location') === $loc)>{{ $loc }}</option>
                                    @endforeach
                                </select>
                                @error('found_location')
                                    <p class="text-xs mt-1" style="color: var(--error);">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="found_at" class="block text-xs font-semibold mb-1">
                                    Tanggal ditemukan <span style="color: var(--error);">*</span>
                                </label>
                                <input id="found_at" name="found_at" type="date" required
                                    max="{{ now('Asia/Jakarta')->toDateString() }}"
                                    value="{{ old('found_at', now('Asia/Jakarta')->toDateString()) }}"
                                    style="width: 100%; height: 40px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.7rem; font-size: 0.85rem;">
                                @error('found_at')
                                    <p class="text-xs mt-1" style="color: var(--error);">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="found_description" class="block text-xs font-semibold mb-1">
                                Ciri barang yang kamu temukan <span style="color: var(--error);">*</span>
                            </label>
                            <textarea id="found_description" name="description" rows="3" required
                                placeholder="Mis. Dompet hitam lipat dua, agak lecet di sudut kanan bawah."
                                style="width: 100%; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0.6rem 0.75rem; font-size: 0.85rem;">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-xs mt-1" style="color: var(--error);">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="found_photos" class="block text-xs font-semibold mb-1">
                                Foto barang <span style="color: var(--error);">*</span> <span style="color: var(--text-muted); font-weight: 400;">(JPG/PNG, maks. 2 MB, hingga 3 foto)</span>
                            </label>
                            <input id="found_photos" name="photos[]" type="file" multiple required accept="image/jpeg,image/png,image/webp"
                                style="width: 100%; background: var(--beige-200); border: var(--border-dashed); border-radius: var(--radius-md); padding: 0.55rem; font-size: 0.82rem;">
                            @error('photos')
                                <p class="text-xs mt-1" style="color: var(--error);">{{ $message }}</p>
                            @enderror
                            @error('photos.*')
                                <p class="text-xs mt-1" style="color: var(--error);">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <div>
                                <label for="found_contact_type" class="block text-xs font-semibold mb-1">Kontak <span style="color: var(--error);">*</span></label>
                                <select id="found_contact_type" name="contact_type"
                                    style="width: 100%; height: 40px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.65rem; font-size: 0.85rem;">
                                    <option value="whatsapp" @selected($defaultContactType === 'whatsapp')>WhatsApp</option>
                                    <option value="line" @selected($defaultContactType === 'line')>ID LINE</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="found_contact_value" class="block text-xs font-semibold mb-1">Nomor WA / ID LINE <span style="color: var(--error);">*</span></label>
                                <input id="found_contact_value" name="contact_value" type="text" required
                                    value="{{ $defaultContactValue }}"
                                    placeholder="08xxxxxxxxxx atau ID LINE"
                                    style="width: 100%; height: 40px; background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: 0 0.75rem; font-size: 0.85rem;">
                            </div>
                        </div>
                        @error('contact_value')
                            <p class="text-xs" style="color: var(--error);">{{ $message }}</p>
                        @enderror

                        <label class="flex items-start gap-2 text-xs cursor-pointer">
                            <input type="checkbox" name="pj_confirmed" value="1" @checked(old('pj_confirmed')) required style="margin-top: 0.15rem;">
                            <span>Saya akan menitipkan barang ini ke PJ (Resepsionis, Gedung Ki Hadjar, Senin–Jumat 08.00–16.00). <span style="color: var(--error);">*</span></span>
                        </label>
                        @error('pj_confirmed')
                            <p class="text-xs" style="color: var(--error);">{{ $message }}</p>
                        @enderror

                        <div class="flex flex-wrap gap-2 pt-1">
                            <button type="submit" class="btn btn--olive btn--small cursor-pointer">
                                Kirim secara privat
                            </button>
                        </div>
                    </form>
                </div>
            </details>
        @else
            <button class="it-btn it-btn--primary" type="button" disabled>Pengumuman Sudah Ditutup</button>
        @endif
    @endif
@endauth
