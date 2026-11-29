@extends('admin.layout')

@section('title', 'Kelola Promo Website')
@section('page-title', 'Kelola Promo Website')

@section('styles')
<style>
    .promo-admin-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 24px;
        box-shadow: 4px 4px 0px 0px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }
    .promo-switch-group {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: var(--bg);
        border: 1px solid var(--line);
        margin-bottom: 20px;
    }
    .mode-tab-btn {
        flex: 1;
        padding: 12px 18px;
        border: 2px solid var(--ink);
        background: #ffffff;
        font-weight: 700;
        font-stretch: 80%;
        text-transform: uppercase;
        font-size: 13px;
        color: var(--ink);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.15s ease;
    }
    .mode-tab-btn.active {
        border-color: var(--accent);
        background: var(--ink);
        color: #ffffff;
    }
    .live-preview-box {
        background: #0f172a;
        padding: 24px;
        border-radius: 16px;
        margin-top: 14px;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')

<div style="max-width:1050px;margin:0 auto;">

    {{-- SUB-TAB NAVIGATION: PROMO & VOUCHER --}}
    <div style="display:flex;gap:10px;margin-bottom:24px;border-bottom:2px solid var(--ink);">
        <a href="{{ route('admin.vouchers.index') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-ticket-alt"></i> Kelola Voucher Diskon
        </a>
        <a href="{{ route('admin.promo') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:var(--ink);color:#ffffff;font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-tags"></i> Pengaturan Promo Beranda
        </a>
    </div>

    {{-- Breadcrumb & Title --}}
    <div style="margin-bottom:20px;">
        <h2 style="font-family:var(--font-heading);font-size:24px;font-weight:900;color:var(--gray-900);letter-spacing:0.5px;margin:0 0 6px 0;">
            PENGATURAN PROMO HALAMAN UTAMA
        </h2>
        <p style="font-size:13px;color:var(--gray-500);margin:0;">
            Atur materi promosi yang tampil di beranda website. Anda dapat mengedit teks & diskon atau mengunggah poster/banner gambar promo secara langsung.
        </p>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-check-circle" style="font-size:18px;"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:14px;">
            <strong><i class="fas fa-exclamation-triangle"></i> Ada beberapa kesalahan input:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.promo.update') }}" method="POST" enctype="multipart/form-data" id="promoForm">
        @csrf
        @method('PUT')

        {{-- 1. STATUS AKTIF / NONAKTIF --}}
        <div class="promo-admin-card">
            <div class="promo-switch-group">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $promo->is_active) ? 'checked' : '' }}
                       style="width:20px;height:20px;cursor:pointer;accent-color:#16a34a;">
                <label for="is_active" style="cursor:pointer;flex:1;">
                    <div style="font-size:15px;font-weight:800;color:var(--gray-900);">
                        Aktifkan Bagian Promo di Website
                    </div>
                    <div style="font-size:12px;color:var(--gray-500);">
                        Jika dicentang, section promo akan otomatis muncul di halaman depan. Jika dinonaktifkan, promo disembunyikan.
                    </div>
                </label>
                <div>
                    <span id="activeStatusBadge" style="font-size:12px;font-weight:700;padding:4px 12px;border-radius:100px;{{ $promo->is_active ? 'background:#dcfce7;color:#15803d;' : 'background:#fee2e2;color:#dc2626;' }}">
                        {{ $promo->is_active ? 'Status: Tampil di Web' : 'Status: Disembunyikan' }}
                    </span>
                </div>
            </div>

            {{-- 2. PILIHAN MODE PROMO: TEKS & DISKON vs BANNER GAMBAR --}}
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:13px;font-weight:800;color:var(--gray-800);margin-bottom:8px;">
                    Pilih Format Tampilan Promo:
                </label>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <button type="button" class="mode-tab-btn {{ old('display_mode', $promo->display_mode) === 'text' ? 'active' : '' }}" id="modeTextBtn" onclick="switchMode('text')">
                        <i class="fas fa-file-alt"></i> Format 1: Teks & Kartu Diskon (Default)
                    </button>
                    <button type="button" class="mode-tab-btn {{ old('display_mode', $promo->display_mode) === 'banner' ? 'active' : '' }}" id="modeBannerBtn" onclick="switchMode('banner')">
                        <i class="fas fa-image"></i> Format 2: Upload Gambar Banner / Poster
                    </button>
                </div>
                <input type="hidden" name="display_mode" id="display_mode" value="{{ old('display_mode', $promo->display_mode) }}">
            </div>
        </div>

        {{-- 3. KONTEN MODE TEKS --}}
        <div id="sectionModeText" class="promo-admin-card" style="{{ old('display_mode', $promo->display_mode) === 'banner' ? 'display:none;' : '' }}">
            <h3 style="font-family:var(--font-heading);font-size:16px;font-weight:800;color:var(--gray-900);margin:0 0 16px 0;padding-bottom:10px;border-bottom:1px solid var(--gray-100);">
                <i class="fas fa-pen-nib" style="color:#f59e0b;"></i> Edit Teks & Diskon Promo
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;margin-bottom:16px;">
                <div>
                    <label for="badge_text" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Label Badge Atas
                    </label>
                    <input type="text" id="badge_text" name="badge_text" value="{{ old('badge_text', $promo->badge_text) }}"
                           placeholder="Contoh: LIMITED TIME OFFER / PROMO GAJIAN" class="form-input" style="width:100%;">
                </div>

                <div>
                    <label for="discount_value" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Nilai Diskon / Potongan
                    </label>
                    <input type="text" id="discount_value" name="discount_value" value="{{ old('discount_value', $promo->discount_value) }}"
                           placeholder="Contoh: 40% / 50RB / CASHBACK" class="form-input" style="width:100%;">
                </div>

                <div>
                    <label for="discount_label" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Keterangan Diskon
                    </label>
                    <input type="text" id="discount_label" name="discount_label" value="{{ old('discount_label', $promo->discount_label) }}"
                           placeholder="Contoh: OFF / DISKON / HEMAT" class="form-input" style="width:100%;">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                <div>
                    <label for="title" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Judul Promo Utama
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $promo->title) }}"
                           placeholder="Contoh: Paket Servis Hemat" class="form-input" style="width:100%;">
                </div>

                <div>
                    <label for="highlight_title" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Subjudul / Teks Warna Kuning
                    </label>
                    <input type="text" id="highlight_title" name="highlight_title" value="{{ old('highlight_title', $promo->highlight_title) }}"
                           placeholder="Contoh: Akhir Bulan / Awal Tahun" class="form-input" style="width:100%;">
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label for="description" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                    Deskripsi Ringkas Promo
                </label>
                <textarea id="description" name="description" rows="2" class="form-input" style="width:100%;"
                          placeholder="Jelaskan detail singkat promo...">{{ old('description', $promo->description) }}</textarea>
            </div>

            <div style="margin-bottom:16px;">
                <label for="benefits" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                    Daftar Keuntungan / Benefit (Ketik 1 baris untuk setiap poin)
                </label>
                <textarea id="benefits" name="benefits" rows="4" class="form-input" style="width:100%;font-family:monospace;"
                          placeholder="Ganti Oli Gratis&#10;Cek 20 Titik&#10;Cuci Mobil Gratis">{{ old('benefits', $promo->benefits) }}</textarea>
                <span style="font-size:11px;color:var(--gray-500);margin-top:2px;display:block;">
                    * Tekan Enter untuk membuat baris baru. Setiap baris otomatis diberi ikon centang di website.
                </span>
            </div>
        </div>

        {{-- 4. KONTEN MODE BANNER GAMBAR --}}
        <div id="sectionModeBanner" class="promo-admin-card" style="{{ old('display_mode', $promo->display_mode) === 'banner' ? '' : 'display:none;' }}">
            <h3 style="font-family:var(--font-heading);font-size:16px;font-weight:800;color:var(--gray-900);margin:0 0 16px 0;padding-bottom:10px;border-bottom:1px solid var(--gray-100);">
                <i class="fas fa-image" style="color:#2563eb;"></i> Unggah Poster / Gambar Banner Promo
            </h3>

            <div style="margin-bottom:16px;">
                <label for="banner_image" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:6px;">
                    Pilih File Gambar Banner Promo (JPG, PNG, WEBP — Maks. 5MB)
                </label>
                <input type="file" id="banner_image" name="banner_image" accept="image/*" class="form-input" style="width:100%;padding:10px;" onchange="previewBanner(this)">
                <span style="font-size:11px;color:var(--gray-500);margin-top:4px;display:block;">
                    * Rekomendasi ukuran proporsional banner landscape (misal: 1200 x 400 pixel) agar pas di layar laptop dan HP.
                </span>
            </div>

            {{-- Preview Gambar Saat Ini / Baru --}}
            <div id="bannerPreviewWrapper" style="margin-top:14px;background:#f8fafc;padding:16px;border-radius:10px;border:1px dashed var(--gray-300);text-align:center;">
                <div style="font-size:12px;font-weight:700;color:var(--gray-500);margin-bottom:8px;">Pratinjau Banner Gambar:</div>
                @if($promo->banner_image)
                    <img id="bannerPreviewImg" src="{{ asset($promo->banner_image) }}" alt="Banner Promo" style="max-width:100%;max-height:280px;border-radius:10px;box-shadow:var(--shadow-sm);">
                @else
                    <img id="bannerPreviewImg" src="" alt="Pratinjau Banner" style="display:none;max-width:100%;max-height:280px;border-radius:10px;box-shadow:var(--shadow-sm);">
                    <div id="bannerPlaceholderText" style="color:var(--gray-400);font-size:13px;padding:24px 0;">
                        <i class="fas fa-cloud-upload-alt" style="font-size:32px;margin-bottom:8px;display:block;"></i>
                        Belum ada gambar yang diunggah. Silakan pilih file gambar banner.
                    </div>
                @endif
            </div>
        </div>

        <!-- {{-- 4B. HUBUNGKAN KODE VOUCHER PROMO (DITAMPILKAN DI BANNER/WEBSITE) --}}
        <div class="promo-admin-card">
            <h3 style="font-family:var(--font-heading);font-size:16px;font-weight:800;color:var(--gray-900);margin:0 0 16px 0;padding-bottom:10px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:8px;">
                <i class="fas fa-ticket-alt" style="color:var(--accent);"></i> Kode Voucher Promo yang Ditampilkan ke Pelanggan
            </h3>

            <p style="font-size:13px;color:#64748b;margin-bottom:14px;">
                Kode voucher ini akan ditampilkan secara mencolok pada banner / tiket promo di beranda website agar pelanggan dapat langsung menyalin kode dan memakainya saat booking atau memanggil mekanik darurat.
            </p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">
                <div>
                    <label for="select_voucher" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Pilih dari Voucher Tersedia
                    </label>
                    <select id="select_voucher" class="form-input" style="width:100%;padding:10px 14px;border:1.5px solid var(--gray-300);border-radius:6px;font-size:13.5px;" onchange="if(this.value) document.getElementById('voucher_code').value = this.value;">
                        <option value="">-- Pilih Voucher Aktif --</option>
                        @if(isset($vouchers))
                            @foreach($vouchers as $v)
                                <option value="{{ $v->code }}" {{ old('voucher_code', $promo->voucher_code) === $v->code ? 'selected' : '' }}>
                                    {{ $v->code }} — {{ $v->title }} ({{ $v->formatted_discount }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div>
                    <label for="voucher_code" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Kode Voucher Terpasang
                    </label>
                    <input type="text" id="voucher_code" name="voucher_code" value="{{ old('voucher_code', $promo->voucher_code) }}"
                           placeholder="Contoh: GARAGE67" class="form-input" style="width:100%;text-transform:uppercase;font-weight:800;letter-spacing:0.05em;padding:10px 14px;border:1.5px solid var(--gray-300);border-radius:6px;font-size:14px;"
                           oninput="this.value = this.value.toUpperCase().replace(/\s+/g, '')">
                </div>
            </div>
        </div> -->

        {{-- 5. TOMBOL KLAIM PROMO & LINK (DIPAKAI KEDUA MODE) --}}
        <div class="promo-admin-card">
            <h3 style="font-family:var(--font-heading);font-size:16px;font-weight:800;color:var(--gray-900);margin:0 0 16px 0;padding-bottom:10px;border-bottom:1px solid var(--gray-100);">
                <i class="fas fa-link" style="color:#16a34a;"></i> Tombol Aksi / Link Tujuan Saat Promo Diklik
            </h3>

            <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;">
                <div>
                    <label for="button_text" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Teks Tombol
                    </label>
                    <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $promo->button_text) }}"
                           placeholder="Contoh: Klaim Promo / Booking Sekarang" class="form-input" style="width:100%;">
                </div>

                <div>
                    <label for="button_link" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                        Link / URL Tujuan
                    </label>
                    <input type="text" id="button_link" name="button_link" value="{{ old('button_link', $promo->button_link) }}"
                           placeholder="Contoh: https://wa.me/6281297306767 atau /booking" class="form-input" style="width:100%;">
                    <span style="font-size:11px;color:var(--gray-500);margin-top:2px;display:block;">
                        * Dapat diisi link WhatsApp, link halaman booking (<code style="background:#eee;padding:1px 4px;">/booking</code>), atau URL lainnya.
                    </span>
                </div>
            </div>

            <div style="margin-top:24px;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn-admin-primary" style="padding:12px 28px;font-size:15px;display:inline-flex;align-items:center;gap:8px;">
                    <i class="fas fa-save"></i> SIMPAN PERUBAHAN PROMO
                </button>
            </div>
        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
    function switchMode(mode) {
        document.getElementById('display_mode').value = mode;

        const textBtn = document.getElementById('modeTextBtn');
        const bannerBtn = document.getElementById('modeBannerBtn');
        const textSection = document.getElementById('sectionModeText');
        const bannerSection = document.getElementById('sectionModeBanner');

        if (mode === 'text') {
            textBtn.classList.add('active');
            bannerBtn.classList.remove('active');
            textSection.style.display = 'block';
            bannerSection.style.display = 'none';
        } else {
            bannerBtn.classList.add('active');
            textBtn.classList.remove('active');
            textSection.style.display = 'none';
            bannerSection.style.display = 'block';
        }
    }

    function previewBanner(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('bannerPreviewImg');
                img.src = e.target.result;
                img.style.display = 'inline-block';

                const placeholder = document.getElementById('bannerPlaceholderText');
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle active status label
    document.getElementById('is_active').addEventListener('change', function() {
        const badge = document.getElementById('activeStatusBadge');
        if (this.checked) {
            badge.textContent = 'Status: Tampil di Web';
            badge.style.background = '#dcfce7';
            badge.style.color = '#15803d';
        } else {
            badge.textContent = 'Status: Disembunyikan';
            badge.style.background = '#fee2e2';
            badge.style.color = '#dc2626';
        }
    });
</script>
@endsection
