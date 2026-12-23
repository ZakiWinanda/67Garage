@extends('layouts.app')

@section('title', '67 Garage — Bengkel Otomotif & Montir Panggilan Darurat')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .location-map-col {
        min-height: 430px;
        display: flex;
        flex-direction: column;
    }
    #workshopRouteMap {
        width: 100%;
        flex: 1;
        min-height: 350px;
        z-index: 1;
    }
    .workshop-route-panel {
        background: #FFFFFF;
        border-top: 2px solid var(--ink);
        padding: 0.75rem 1rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        z-index: 2;
    }
    .route-stats {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }
    .route-stats-main {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .route-badge {
        background: var(--accent);
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 0.15rem 0.45rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .route-stats-sub {
        font-size: 0.72rem;
        color: var(--ink-secondary);
    }
    .route-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .route-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border: 2px solid var(--ink);
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.12s ease, box-shadow 0.12s ease;
    }
    .route-btn-primary {
        background: var(--accent);
        color: #FFFFFF;
    }
    .route-btn-primary:hover {
        transform: translate(-1px, -1px);
        box-shadow: 2px 2px 0 var(--ink);
    }
    .route-btn-secondary {
        background: #FFFFFF;
        color: var(--ink);
    }
    .route-btn-secondary:hover {
        background: var(--bg-subtle);
    }
    @media (max-width: 900px) {
        .location-map-col {
            height: auto !important;
            min-height: 390px;
        }
        #workshopRouteMap {
            min-height: 290px;
        }
    }
</style>
@endsection

@section('content')

    {{-- =========================================================================
    1. HERO: THE WORKSHOP WORK ORDER (card-over-dim-room)
    ========================================================================= --}}
    {{-- =========================================================================
    1. HERO: DYNAMIC MOVING BANNER / SLIDER
    ========================================================================= --}}
    <section class="hero-banner-section" id="heroBannerSlider">
        <div class="hero-slider-container" id="heroSliderContainer">
            @foreach($banners as $index => $banner)
                <div class="hero-slide {{ $loop->first ? 'active' : '' }}" data-slide-index="{{ $index }}">
                    <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title ?? 'Bengkel 67 Garage' }}">
                </div>
            @endforeach
        </div>

        @if($banners->count() > 1)
            {{-- Navigation Controls --}}
            <button type="button" class="slider-control-btn prev" onclick="moveBannerSlide(-1)" aria-label="Slide Sebelumnya">
                &larr;
            </button>
            <button type="button" class="slider-control-btn next" onclick="moveBannerSlide(1)" aria-label="Slide Selanjutnya">
                &rarr;
            </button>

            {{-- Dots Indicator --}}
            <div class="slider-dots" id="sliderDotsWrap">
                @foreach($banners as $index => $banner)
                    <div class="slider-dot {{ $loop->first ? 'active' : '' }}" onclick="goToBannerSlide({{ $index }})"
                        data-dot-index="{{ $index }}"></div>
                @endforeach
            </div>
        @endif

        {{-- Admin Quick Access --}}
        @auth
            @if(auth()->user()->isAdmin())
                <div class="hero-admin-floating-badge">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openBannerManagerModal()" id="btnManageBanners"
                        style="background:#0A0A0A;color:#FACC15;border:2px solid #FACC15;font-weight:800;box-shadow:4px 4px 0px 0px #FACC15;">
                        KELOLA BANNER ({{ $banners->count() }} FOTO)
                    </button>
                </div>
            @endif
        @endauth
    </section>

    {{-- =========================================================================
    2. WORK ORDER DOCKET & DISPATCH (New Section Below Moving Banner)
    ========================================================================= --}}
    <section class="workshop-docket-section" id="dispatchSection">
        <div class="container">
            <div class="hero-grid">
                {{-- Left: Direct Statement --}}
                <div class="hero-lead-side">
                    <h1 class="hero-headline">PERBAIKAN MOBIL & MOTOR TANPA DALIH.</h1>


                    <div class="hero-guarantee-row">
                        <div class="guarantee-item">
                            <span class="guarantee-val">30 MENIT</span>
                            <span class="guarantee-lbl">Estimasi Tiba Montir</span>
                        </div>
                        <div class="guarantee-item">
                            <span class="guarantee-val">100% ASLI</span>
                            <span class="guarantee-lbl">Suku Cadang Bergaransi</span>
                        </div>
                        <div class="guarantee-item">
                            <span class="guarantee-val">24 TITIK</span>
                            <span class="guarantee-lbl">Inspeksi Standar Pabrik</span>
                        </div>
                    </div>
                </div>

                {{-- Right: The Workshop Inspection Docket Card --}}
                <div class="docket-card">
                    <div class="docket-header">
                        <div>
                            <div class="docket-no">NO. DOKET: 67G-{{ date('Ymd') }}-DISPATCH</div>
                            <h3 class="docket-title">TIKET PEMERIKSAAN KENDARAAN</h3>
                        </div>
                        <div class="docket-stamp">SIAP JALAN</div>
                    </div>

                    <div class="docket-desc">
                        Tentukan kendala kendaraan Anda saat ini untuk prioritas penanganan mekanik:
                    </div>

                    <div class="docket-issue-selector">
                        <div class="issue-chip active" onclick="selectIssue(this, 'Mogok di Jalan')">
                            Mogok di Jalan
                        </div>
                        <div class="issue-chip" onclick="selectIssue(this, 'Aki Drop / Kelistrikan')">
                            Aki & Starter
                        </div>
                        <div class="issue-chip" onclick="selectIssue(this, 'Mesin Overheat / Kasar')">
                            Mesin Overheat
                        </div>
                        <div class="issue-chip" onclick="selectIssue(this, 'Servis Rutin & Ganti Oli')">
                            Ganti Oli & Tune Up
                        </div>
                    </div>

                    <div class="docket-actions">
                        <a href="{{ route('booking.emergency') }}" class="btn btn-emergency btn-block"
                            id="btnHeroEmergency">
                            PANGGIL MONTIR KE LOKASI SAYA SEKARANG
                        </a>
                        <a href="{{ route('booking.create') }}" class="btn btn-outline btn-block" id="btnHeroBooking">
                            Buat Jadwal Servis di Bengkel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
    PROMO / SPECIAL OFFER SECTION
    ========================================================================= --}}
    @if(isset($promo) && $promo->is_active)
        <section class="promo-section" id="promo">
            <div class="container">
                @if($promo->display_mode === 'banner' && $promo->banner_image)
                    {{-- MODE BANNER POSTER GAMBAR --}}
                    <div class="promo-banner-wrapper">
                        <a href="{{ $promo->button_link ?: 'https://wa.me/62817376767' }}" target="_blank"
                            class="promo-banner-link">
                            <img src="{{ asset($promo->banner_image) }}" alt="{{ $promo->title ?: 'Promo Spesial 67 Garage' }}"
                                class="promo-banner-img">
                        </a>
                    </div>
                @else
                    {{-- MODE TEKS & DISCOUNT TICKET --}}
                    <div class="promo-card">
                        <div class="promo-card-content">
                            @if($promo->badge_text)
                                <div class="promo-badge">
                                    {{ $promo->badge_text }}
                                </div>
                            @endif
                            <h2 class="promo-title">
                                {{ $promo->title }}
                                @if($promo->highlight_title)
                                    <span class="promo-title-highlight">{{ $promo->highlight_title }}</span>
                                @endif
                            </h2>
                            @if($promo->description)
                                <p class="promo-desc">{{ $promo->description }}</p>
                            @endif

                            @if($promo->benefits)
                                <ul class="promo-benefits">
                                    @foreach(explode("\n", str_replace("\r", "", $promo->benefits)) as $benefit)
                                        @if(trim($benefit))
                                            <li>&bull; {{ trim($benefit) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif

                            @if($promo->voucher_code)
                                <div
                                    style="margin:18px 0;background:rgba(255,255,255,0.06);border:1.5px dashed #facc15;padding:12px 18px;border-radius:8px;display:inline-flex;align-items:center;gap:12px;flex-wrap:wrap;">
                                    <div style="font-size:12px;font-weight:700;color:#e2e8f0;">
                                        Kode Promo:
                                    </div>
                                    <span
                                        style="font-family:monospace;font-size:17px;font-weight:900;letter-spacing:0.1em;color:#facc15;">{{ $promo->voucher_code }}</span>
                                    <button type="button" onclick="copyVoucherCode('{{ $promo->voucher_code }}', this)"
                                        style="background:#facc15;color:#0f172a;border:none;padding:5px 12px;border-radius:4px;font-size:12px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
                                        Salin
                                    </button>
                                </div>
                            @endif

                            <div class="promo-action" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                                <a href="{{ $promo->button_link ?: 'https://wa.me/62817376767' }}" target="_blank"
                                    class="btn btn-primary btn-lg">
                                    {{ $promo->button_text ?: 'Klaim Promo Sekarang' }}
                                </a>
                                @if($promo->voucher_code)
                                    <a href="{{ route('booking.create', ['voucher' => $promo->voucher_code]) }}"
                                        class="btn btn-outline btn-lg" style="color:#ffffff;border-color:rgba(255,255,255,0.4);">
                                        Booking Servis
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if($promo->discount_value)
                            <div class="promo-card-discount">
                                <div class="discount-circle">
                                    <span class="discount-val">{{ $promo->discount_value }}</span>
                                    <span class="discount-lbl">{{ $promo->discount_label ?: 'OFF' }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- =========================================================================
    2. CAPABILITIES: STACKING COLOUR SHEETS (features-stacking-colour-sheets)
    ========================================================================= --}}
    <section class="sheets-section" id="layanan">
        <div class="container">
            <div class="section-header">
                <h2>KAPABILITAS & SPESIFIKASI PENANGANAN.</h2>
            </div>

            <div class="sheets-stack">
                {{-- Sheet 1: Roadside Dispatch --}}
                <div class="sheet-item">
                    <div class="sheet-tab-header">
                        <h3>01 / PANGGILAN MONTIR DARURAT & DEREK</h3>
                        <span class="sheet-badge">RESPON 24 JAM</span>
                    </div>
                    <div class="sheet-body">
                        <div>
                            <p style="font-size: var(--text-base); color: var(--ink-secondary); line-height: 1.5;">
                                Solusi saat kendaraan mogok mendadak di jalan raya, parkiran mal, atau garasi rumah. Mekanik
                                kami membawa aki cadangan, perkakas kelistrikan, dongkrak buaya, dan kompresor ban portabel.
                            </p>
                            <ul class="sheet-specs-list">
                                <li>Jumper aki dan penggantian aki di tempat</li>
                                <li>Penanganan rem macet, selang pecah & sekring putus</li>
                                <li>Penggantian ban cadangan & tambal ban tubeless darurat</li>
                                <li>Derek towing gendong jika mesin mengalami kerusakan fatal</li>
                            </ul>
                        </div>
                        <a href="{{ route('booking.emergency') }}" class="btn btn-emergency btn-sm"
                            style="align-self: flex-start;">
                            Panggil Mekanik Darurat Sekarang
                        </a>
                    </div>
                    <div class="sheet-media">
                        <img src="{{ asset($capabilities[1] ?? 'images/galleries/diagnostics_ac.jpg') }}"
                            alt="Emergency Diagnostic">
                    </div>
                </div>

                {{-- Sheet 2: Engine & Injeksi --}}
                <div class="sheet-item">
                    <div class="sheet-tab-header">
                        <h3>02 / SERVIS MESIN, TUNE UP & SISTEM INJEKSI</h3>
                        <span class="sheet-badge">PRECISION PIT</span>
                    </div>
                    <div class="sheet-body">
                        <div>
                            <p style="font-size: var(--text-base); color: var(--ink-secondary); line-height: 1.5;">
                                Pengembalian performa mesin ke setelan pabrik. Pembersihan ruang bakar, kalibrasi sensor
                                throttle body, cek kompresi silinder, dan peremajaan oli dengan pelumas grade original.
                            </p>
                            <ul class="sheet-specs-list">
                                <li>Scanner ECU obd2 untuk reset error code dan kalibrasi</li>
                                <li>Ultrasonic injector cleaning dan carbon cleaner</li>
                                <li>Ganti oli mesin, oli transmisi manual/matic & gardan</li>
                                <li>Overhaul mesin setengah / total untuk keluhan mesin ngasap</li>
                            </ul>
                        </div>
                        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm"
                            style="align-self: flex-start;">
                            Jadwalkan Tune Up
                        </a>
                    </div>
                    <div class="sheet-media">
                        <img src="{{ asset($capabilities[2] ?? 'images/galleries/engine_overhaul.jpg') }}"
                            alt="Engine Overhaul">
                    </div>
                </div>

                {{-- Sheet 3: Kaki-kaki & Suspensi --}}
                <div class="sheet-item">
                    <div class="sheet-tab-header">
                        <h3>03 / KAKI-KAKI, BRAKING SYSTEM & TRANSMISI</h3>
                        <span class="sheet-badge">HEAVY DUTY</span>
                    </div>
                    <div class="sheet-body">
                        <div>
                            <p style="font-size: var(--text-base); color: var(--ink-secondary); line-height: 1.5;">
                                Pemberantasan bunyi gluduk-gluduk dan getaran setir. Pengecekan menyeluruh pada ball joint,
                                tie rod, bushing arm, shockbreaker, dan pembersihan sistem pengereman ABS.
                            </p>
                            <ul class="sheet-specs-list">
                                <li>Penggantian kampas rem dan kuras minyak rem dot 3 / dot 4</li>
                                <li>Peremajaan rack steer, bearing roda & tie rod end</li>
                                <li>Servis kopling transmisi dan penggantian matahari/plat kopling</li>
                                <li>Pengecekan suspensi pada lift hidrolik 4-ton</li>
                            </ul>
                        </div>
                        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm"
                            style="align-self: flex-start;">
                            Cek Kaki-Kaki
                        </a>
                    </div>
                    <div class="sheet-media">
                        <img src="{{ asset($capabilities[3] ?? 'images/galleries/understeel_lift.jpg') }}"
                            alt="Understeel & Lift">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
    3. HOW IT WORKS: ITINERARY ON A TEAR-OFF SLIP (how-it-works-itinerary-on-a-slip)
    ========================================================================= --}}
    <section class="itinerary-section" id="itinerary">
        <div class="container">
            <div class="itinerary-grid">
                <div class="itinerary-info">
                    <h2>PROSEDUR KERJA YANG KAMI PEGANG TEGUH.</h2>

                    <div style="border-left: 3px solid var(--accent); padding-left: 1.25rem;">
                        <div
                            style="font-weight: 800; font-stretch: 80%; text-transform: uppercase; margin-bottom: 0.25rem;">
                            GARANSI HASIL KERJA</div>
                        <div style="font-size: var(--text-sm); color: var(--ink-secondary);">Jika kendala yang sama berulang
                            dalam 14 hari pasca servis, teknisi kami kerjakan ulang tanpa pungutan biaya jasa.</div>
                    </div>
                </div>

                {{-- The Tear-off Slip --}}
                <div class="tear-off-slip">
                    <div class="slip-title">
                        <span style="font-weight: 800; font-stretch: 75%; text-transform: uppercase;">MANIFEST URUTAN
                            PENANGANAN</span>
                        <span style="font-size: 0.75rem; color: var(--ink-muted);">STANDAR PIT 67G</span>
                    </div>

                    {{-- Tahap 1 --}}
                    <div class="slip-stage-group">
                        <div class="stage-time-heading">TAHAP 01 — KONFIRMASI AWAL</div>
                        <div class="stage-row">
                            <span class="stage-desc">Verifikasi Gejala & Pin Lokasi Kendaraan</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">3 Menit</span>
                        </div>
                        <div class="stage-row">
                            <span class="stage-desc">Penyiapan Alat Scanner & Toolset Mekanik</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">5 Menit</span>
                        </div>
                    </div>

                    {{-- Tahap 2 --}}
                    <div class="slip-stage-group">
                        <div class="stage-time-heading">TAHAP 02 — DISPATCH ATAU PIT ENTRY</div>
                        <div class="stage-row">
                            <span class="stage-desc">Mekanik Meluncur ke Lokasi / Masuk Lift Pit</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">15 – 30 Menit</span>
                        </div>
                        <div class="stage-row">
                            <span class="stage-desc">Inspeksi Fisik 24 Titik & Uji Scanner ECU</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">20 Menit</span>
                        </div>
                    </div>

                    {{-- Tahap 3 --}}
                    <div class="slip-stage-group">
                        <div class="stage-time-heading">TAHAP 03 — EKSEKUSI & VALIDASI</div>
                        <div class="stage-row">
                            <span class="stage-desc">Persetujuan Rincian Biaya oleh Pelanggan</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">Wajib ACC</span>
                        </div>
                        <div class="stage-row">
                            <span class="stage-desc">Perbaikan, Pergantian Suku Cadang & Test Running</span>
                            <span class="stage-dots"></span>
                            <span class="stage-duration tabular">45 – 90 Menit</span>
                        </div>
                    </div>

                    <div class="slip-final-row">
                        <span>HASIL AKHIR: DOKET GARANSI RESMI</span>
                        <span class="tabular">100% SIAP JALAN</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- =========================================================================
    4. GALLERY: TILES WITH ATTACHED TECHNICAL LABEL STRIPS (gallery-tiles-with-label-strips)
    ========================================================================= --}}
    <section class="gallery-section" id="galeri">
        <div class="container">
            <div class="section-header">
                <h2>DOKUMENTASI PIT & CATATAN PENANGANAN.</h2>
            </div>

            <div class="gallery-grid">
                @if(isset($galleries) && $galleries->count() > 0)
                    @foreach($galleries as $item)
                        <div class="gallery-tile">
                            <div class="tile-photo">
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/galleries/facility_main.jpg') }}';">
                            </div>
                            <div class="tile-label-strip">
                                <div class="label-row-top">
                                    <span>{{ strtoupper($item->title) }}</span>
                                    <span>{{ strtoupper($item->category ?: 'SHOWOFF') }}</span>
                                </div>
                                <div class="label-row-mid">
                                    {{ $item->description ?: 'Dokumentasi penanganan dan servis bengkel 67 Garage.' }}</div>
                                <div class="label-row-bot">
                                    <span>{{ $item->created_at ? $item->created_at->format('d M Y') : date('d M Y') }}</span>
                                    <span class="tabular">STANDAR 67G</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    {{-- Fallback default tiles if no galleries uploaded yet --}}
                    <div class="gallery-tile">
                        <div class="tile-photo">
                            <img src="{{ asset('images/galleries/facility_main.jpg') }}" alt="Pit Bengkel Utama">
                        </div>
                        <div class="tile-label-strip">
                            <div class="label-row-top">
                                <span>LOKASI PIT UTAMA</span>
                                <span>CAP. 6 KENDARAAN</span>
                            </div>
                            <div class="label-row-mid">Peralatan komplit hidrolik lift & diagnostic scanner</div>
                            <div class="label-row-bot">
                                <span>{{ date('d M Y') }}</span>
                                <span class="tabular">STANDAR 67G</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-tile">
                        <div class="tile-photo">
                            <img src="{{ asset('images/galleries/engine_overhaul.jpg') }}" alt="Overhaul Silinder">
                        </div>
                        <div class="tile-label-strip">
                            <div class="label-row-top">
                                <span>OVERHAUL MESIN</span>
                                <span>CYLINDER HEAD</span>
                            </div>
                            <div class="label-row-mid">Skir klep, ganti ring piston & paking deksel original</div>
                            <div class="label-row-bot">
                                <span>{{ date('d M Y', strtotime('-1 day')) }}</span>
                                <span class="tabular">STANDAR 67G</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-tile">
                        <div class="tile-photo">
                            <img src="{{ asset('images/galleries/diagnostics_ac.jpg') }}" alt="Kelistrikan & AC">
                        </div>
                        <div class="tile-label-strip">
                            <div class="label-row-top">
                                <span>DIAGNOSTIK ECU & AC</span>
                                <span>MULTI-SCANNER</span>
                            </div>
                            <div class="label-row-mid">Pengecekan kebocoran freon, sensor injeksi & aki</div>
                            <div class="label-row-bot">
                                <span>{{ date('d M Y', strtotime('-2 days')) }}</span>
                                <span class="tabular">STANDAR 67G</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-tile">
                        <div class="tile-photo">
                            <img src="{{ asset('images/galleries/understeel_lift.jpg') }}" alt="Kaki-kaki di Lift">
                        </div>
                        <div class="tile-label-strip">
                            <div class="label-row-top">
                                <span>INSPEKSI KAKI-KAKI</span>
                                <span>HYDRAULIC LIFT</span>
                            </div>
                            <div class="label-row-mid">Penggantian bushing arm, tie rod & kampas rem</div>
                            <div class="label-row-bot">
                                <span>{{ date('d M Y', strtotime('-3 days')) }}</span>
                                <span class="tabular">STANDAR 67G</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- =========================================================================
    5. COUPON: CLIP-OUT COUPON FORM (contact-clip-out-coupon)
    ========================================================================= --}}
    <section class="coupon-section">
        <div class="container">
            <div class="coupon-card">
                <div class="coupon-left">
                    <div>
                        <h2>BUTUH MONTIR KE LOKASI SEKARANG?</h2>
                        <p>
                            Kirim data singkat di samping atau langsung tekan tombol panggil darurat. Admin dispatch kami
                            langsung memverifikasi lokasi dan mengarahkan mekanik terdekat ke koordinat Anda.
                        </p>
                    </div>

                    <div style="padding-top: 1.5rem; border-top: 1px dashed #444;">
                        <div style="font-size: var(--text-xs); color: #888; text-transform: uppercase;">HOTLINE MEKANIK
                            SIAGA:</div>
                        <div
                            style="font-family: var(--font-sans); font-stretch: 65%; font-weight: 800; font-size: 1.75rem; color: var(--accent);">
                            0817-376-767
                        </div>
                    </div>
                </div>

                <div class="coupon-right">
                    <form action="{{ route('booking.emergency.store') }}" method="POST" class="coupon-form">
                        @csrf
                        <input type="text" name="customer_name" class="coupon-input" placeholder="Nama Pemilik Kendaraan"
                            required value="{{ Auth::check() ? Auth::user()->name : '' }}">
                        <input type="text" name="phone" class="coupon-input" placeholder="Nomor WhatsApp Aktif" required
                            value="{{ Auth::check() ? Auth::user()->phone : '' }}">
                        <input type="text" name="vehicle_type" class="coupon-input"
                            placeholder="Merek & Model (Contoh: Avanza 2019 / Vario 160)" required>
                        <input type="text" name="emergency_location" class="coupon-input"
                            placeholder="Alamat / Patokan Lokasi Mogok" required>
                        <input type="hidden" name="issue_description" id="hiddenCouponIssue" value="Mogok di Jalan">

                        <button type="submit" class="btn btn-emergency btn-block" style="padding: 1rem;">
                            KIRIM PERMINTAAN MEKANIK MELUNCUR
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
    6. WORKSHOP ADDRESS & TIMETABLE (Factual, Quiet, High Precision)
    ========================================================================= --}}
    <section class="workshop-location-section" id="lokasi">
        <div class="container">
            <div class="workshop-location-grid">

                {{-- KOLOM KIRI: Judul, Info Kontak & Kotak Jadwal Buka --}}
                <div class="location-info-col">
                    <h3 class="location-heading">LOKASI & JAM OPERASIONAL BENGKEL.</h3>

                    <div class="location-contact-list">
                        <div><strong>Alamat:</strong> Jl. Jemursari XIX E No.16, Jemur Wonosari, Kec. Wonocolo, Surabaya,
                            Jawa Timur 60237</div>
                        <div><strong>WhatsApp:</strong> 0817-376-767</div>
                        <div><strong>Email:</strong> support@67garage.com</div>
                    </div>

                    {{-- Kotak Jadwal Buka Bengkel (Di bawah kontak) --}}
                    <div class="location-schedule-card">
                        <h4 class="schedule-header">
                            <span>JADWAL BUKA BENGKEL</span>
                            <span class="schedule-badge">SIAP LAYANI</span>
                        </h4>
                        <div class="schedule-body">
                            <div class="schedule-row">
                                <span>Senin — Jumat</span>
                                <span class="tabular"><strong>08.00 — 17.00 WIB</strong></span>
                            </div>
                            <div class="schedule-row dotted-top">
                                <span>Sabtu</span>
                                <span class="tabular"><strong>08.00 — 15.00 WIB</strong></span>
                            </div>
                            <div class="schedule-row dotted-top">
                                <span>Minggu / Tanggal Merah</span>
                                <span class="tabular text-danger"><strong>Khusus Panggilan Darurat</strong></span>
                            </div>
                            <div class="schedule-note">
                                Tim darurat siaga 24 jam untuk panggilan mobil/motor mogok di jalan.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: Kotak Peta Interaktif + In-App Routing --}}
                <div class="location-map-col">
                    <div id="workshopRouteMap" aria-label="Peta Rute Menuju 67 Garage Surabaya"></div>
                    <div class="workshop-route-panel">
                        <div class="route-stats">
                            <div class="route-stats-main" id="routeSummaryText">
                                <span class="route-badge">RUTE IN-APP</span>
                                <span>Memuat rute ke bengkel...</span>
                            </div>
                            <div class="route-stats-sub" id="routeSubText">
                                Klik titik mana saja di peta atau gunakan GPS untuk ubah titik asal.
                            </div>
                        </div>
                        <div class="route-actions">
                            <button type="button" id="btnUseMyLocation" class="route-btn route-btn-primary">
                                <i class="fas fa-location-crosshairs"></i> Lokasi Saya
                            </button>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=-7.3216,112.7402"
                               target="_blank" rel="noopener" class="route-btn route-btn-secondary">
                                <i class="fas fa-external-link-alt"></i> Google Maps
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @auth
        @if(auth()->user()->isAdmin())
            {{-- Modal Kelola Foto Banner Slider untuk Admin Langsung di Beranda --}}
            <div id="bannerManagerModal" class="modal-overlay" style="display:none;">
                <div class="modal-content" style="max-width:680px;max-height:90vh;overflow-y:auto;">
                    <div
                        style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;border-bottom:2px solid var(--ink);padding-bottom:0.75rem;">
                        <div style="font-weight:900;font-stretch:75%;font-size:1.1rem;text-transform:uppercase;">
                            Kelola Banner Slider Beranda ({{ $banners->count() }} Foto)
                        </div>
                        <button type="button" onclick="closeBannerManagerModal()"
                            style="background:none;border:none;font-size:1.5rem;font-weight:800;cursor:pointer;color:var(--ink);">&times;</button>
                    </div>

                    {{-- Form Tambah Banner Baru --}}
                    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data"
                        style="background:var(--bg-subtle);border:2px solid var(--ink);padding:1.25rem;margin-bottom:1.5rem;">
                        @csrf
                        <input type="hidden" name="redirect_to" value="home">

                        <div
                            style="font-weight:800;font-size:0.85rem;text-transform:uppercase;color:var(--ink);margin-bottom:0.75rem;">
                            Tambah Foto Banner Baru
                        </div>

                        <div style="margin-bottom:0.75rem;">
                            <label
                                style="display:block;font-weight:700;font-size:0.75rem;text-transform:uppercase;margin-bottom:0.25rem;color:var(--ink);">
                                Keterangan Singkat (Opsional):
                            </label>
                            <input type="text" name="title" class="form-input"
                                placeholder="Contoh: Unit Servis Berkala & Ruang Tunggu AC">
                        </div>

                        <div style="margin-bottom:0.75rem;">
                            <label
                                style="display:block;font-weight:700;font-size:0.75rem;text-transform:uppercase;margin-bottom:0.25rem;color:var(--ink);">
                                File Foto Banner (JPG / PNG / WEBP, maks 8MB):
                            </label>
                            <input type="file" name="image" class="form-input" accept="image/*" required
                                onchange="previewModalBannerUpload(this)">
                            <div id="modalBannerPreviewBox"
                                style="display:none;margin-top:0.5rem;border:2px dashed var(--ink);height:130px;overflow:hidden;">
                                <img id="modalBannerPreviewImg" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            Unggah & Tambahkan ke Slider
                        </button>
                    </form>

                    {{-- Daftar Foto Banner Yang Ada --}}
                    <div>
                        <div
                            style="font-weight:800;font-size:0.85rem;text-transform:uppercase;color:var(--ink);margin-bottom:0.75rem;">
                            Foto Yang Sedang Aktif di Slider:
                        </div>
                        <div style="display:flex;flex-direction:column;gap:0.75rem;">
                            @foreach($banners as $idx => $b)
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem;border:1px solid var(--line);background:#FFFFFF;gap:1rem;">
                                    <div style="display:flex;align-items:center;gap:0.75rem;">
                                        <img src="{{ asset($b->image_path) }}"
                                            style="width:70px;height:45px;object-fit:cover;border:1px solid var(--ink);"
                                            alt="Banner thumb">
                                        <div>
                                            <div style="font-weight:700;font-size:0.85rem;color:var(--ink);">
                                                {{ $b->title ?? 'Banner Slide #' . ($idx + 1) }}</div>
                                            <div style="font-size:0.7rem;color:var(--ink-muted);">Slide #{{ $idx + 1 }}</div>
                                        </div>
                                    </div>

                                    <div style="display:flex;align-items:center;gap:0.5rem;">
                                        @if(isset($b->id) && $b->id > 0)
                                            <form action="{{ route('admin.banners.destroy', $b->id) }}" method="POST" style="margin:0;"
                                                onsubmit="return confirm('Hapus foto ini dari slider?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="home">
                                                <button type="submit" class="btn btn-outline btn-sm"
                                                    style="color:var(--accent-red);border-color:var(--accent-red);padding:0.3rem 0.6rem;font-size:0.75rem;"
                                                    title="Hapus">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div
                        style="margin-top:1.25rem;border-top:1px solid var(--line);padding-top:1rem;display:flex;justify-content:space-between;align-items:center;">
                        <a href="{{ route('admin.banners') }}" class="btn btn-outline btn-sm">
                            Buka Menu Lengkap di Panel Admin
                        </a>
                        <button type="button" class="btn btn-outline btn-sm" onclick="closeBannerManagerModal()">Tutup</button>
                    </div>
                </div>
            </div>
        @endif
    @endauth

@endsection

@section('scripts')
    <script>
        function selectIssue(element, issueName) {
            document.querySelectorAll('.issue-chip').forEach(c => c.classList.remove('active'));
            element.classList.add('active');
            const input = document.getElementById('hiddenCouponIssue');
            if (input) input.value = issueName;
        }

        // ─── HERO BANNER CAROUSEL SCRIPT ──────────────────────────────────
        let currentBannerIdx = 0;
        const bannerSlides = document.querySelectorAll('.hero-slide');
        const bannerDots = document.querySelectorAll('.slider-dot');
        let bannerTimer = null;

        function showBannerSlide(idx) {
            if (!bannerSlides.length) return;
            if (idx >= bannerSlides.length) currentBannerIdx = 0;
            else if (idx < 0) currentBannerIdx = bannerSlides.length - 1;
            else currentBannerIdx = idx;

            bannerSlides.forEach((slide, i) => {
                slide.classList.toggle('active', i === currentBannerIdx);
            });
            bannerDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentBannerIdx);
            });
        }

        function moveBannerSlide(dir) {
            showBannerSlide(currentBannerIdx + dir);
            resetBannerTimer();
        }

        function goToBannerSlide(idx) {
            showBannerSlide(idx);
            resetBannerTimer();
        }

        function startBannerTimer() {
            if (bannerSlides.length > 1) {
                bannerTimer = setInterval(() => {
                    showBannerSlide(currentBannerIdx + 1);
                }, 4500);
            }
        }

        function resetBannerTimer() {
            if (bannerTimer) clearInterval(bannerTimer);
            startBannerTimer();
        }

        document.addEventListener('DOMContentLoaded', () => {
            startBannerTimer();
            const bannerSection = document.getElementById('heroBannerSlider');
            if (bannerSection) {
                bannerSection.addEventListener('mouseenter', () => {
                    if (bannerTimer) clearInterval(bannerTimer);
                });
                bannerSection.addEventListener('mouseleave', () => {
                    startBannerTimer();
                });
            }
        });

        // ─── ADMIN MODAL SCRIPT ───────────────────────────────────────────
        function openBannerManagerModal() {
            const modal = document.getElementById('bannerManagerModal');
            if (modal) modal.style.display = 'flex';
        }

        function closeBannerManagerModal() {
            const modal = document.getElementById('bannerManagerModal');
            if (modal) modal.style.display = 'none';
        }

        function previewModalBannerUpload(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('modalBannerPreviewImg').src = e.target.result;
                    document.getElementById('modalBannerPreviewBox').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapContainer = document.getElementById('workshopRouteMap');
    if (!mapContainer || typeof L === 'undefined') return;

    // Koordinat Bengkel 67 Garage (Jl. Jemursari XIX E No.16, Surabaya)
    const SHOP_LAT = -7.3216;
    const SHOP_LNG = 112.7402;

    // Titik asal default (Bundaran Taman Pelangi / Jl. A. Yani Surabaya) agar rute langsung terlihat
    const DEFAULT_ORIGIN_LAT = -7.3348;
    const DEFAULT_ORIGIN_LNG = 112.7294;

    const map = L.map('workshopRouteMap', {
        scrollWheelZoom: false
    }).setView([SHOP_LAT, SHOP_LNG], 15);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>'
    }).addTo(map);

    // Marker Bengkel 67 Garage
    const shopIcon = L.divIcon({
        className: 'custom-shop-pin',
        html: '<div style="background:#FF5A00;color:#fff;border:2px solid #0A0A0A;padding:4px 8px;font-weight:900;font-size:11px;white-space:nowrap;box-shadow:3px 3px 0 #0A0A0A;">67 GARAGE</div>',
        iconSize: [90, 26],
        iconAnchor: [45, 26]
    });

    const shopMarker = L.marker([SHOP_LAT, SHOP_LNG], { icon: shopIcon })
        .addTo(map)
        .bindPopup('<strong>67 Garage Surabaya</strong><br>Jl. Jemursari XIX E No.16, Wonocolo');

    let originMarker = null;
    let routeLayer = null;

    const summaryEl = document.getElementById('routeSummaryText');
    const subTextEl = document.getElementById('routeSubText');
    const btnLocation = document.getElementById('btnUseMyLocation');

    function haversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    async function drawInAppRoute(originLat, originLng, originLabel) {
        if (originMarker) map.removeLayer(originMarker);
        if (routeLayer) map.removeLayer(routeLayer);

        originMarker = L.marker([originLat, originLng])
            .addTo(map)
            .bindPopup('<strong>Titik Asal:</strong> ' + originLabel);

        summaryEl.innerHTML = '<span class="route-badge">RUTE IN-APP</span><span>Menghitung rute menuju 67 Garage...</span>';

        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${originLng},${originLat};${SHOP_LNG},${SHOP_LAT}?overview=full&geometries=geojson`;
            const res = await fetch(url);
            if (!res.ok) throw new Error('OSRM error');
            const data = await res.json();

            if (!data.routes || !data.routes.length) throw new Error('No route');

            const route = data.routes[0];
            const distKm = (route.distance / 1000).toFixed(1);
            const durMin = Math.max(1, Math.round(route.duration / 60));

            routeLayer = L.geoJSON(route.geometry, {
                style: {
                    color: '#FF5A00',
                    weight: 5,
                    opacity: 0.9
                }
            }).addTo(map);

            map.fitBounds(routeLayer.getBounds(), { padding: [36, 36] });

            summaryEl.innerHTML = `<span class="route-badge">RUTE IN-APP</span><span class="tabular">${distKm} km &bull; ±${durMin} menit ke bengkel</span>`;
            subTextEl.textContent = `Asal: ${originLabel} (klik peta atau tekan "Lokasi Saya" untuk ubah).`;
        } catch (err) {
            // Fallback garis lurus jika layanan routing OSRM sedang tidak terjangkau
            const distKm = haversineKm(originLat, originLng, SHOP_LAT, SHOP_LNG).toFixed(1);
            routeLayer = L.polyline([[originLat, originLng], [SHOP_LAT, SHOP_LNG]], {
                color: '#FF5A00',
                weight: 4,
                dashArray: '8, 8'
            }).addTo(map);

            map.fitBounds(routeLayer.getBounds(), { padding: [36, 36] });
            summaryEl.innerHTML = `<span class="route-badge">RUTE IN-APP</span><span class="tabular">~${distKm} km menuju bengkel</span>`;
            subTextEl.textContent = `Asal: ${originLabel} (klik peta atau tekan "Lokasi Saya" untuk ubah).`;
        }
    }

    function requestUserLocation(isManualClick = false) {
        if (!navigator.geolocation) {
            if (isManualClick) {
                alert('Browser Anda tidak mendukung deteksi lokasi GPS.');
            }
            drawInAppRoute(DEFAULT_ORIGIN_LAT, DEFAULT_ORIGIN_LNG, 'Area Jl. A. Yani / Taman Pelangi');
            return;
        }

        if (isManualClick) {
            btnLocation.disabled = true;
            btnLocation.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';
        }

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                if (isManualClick) {
                    btnLocation.disabled = false;
                    btnLocation.innerHTML = '<i class="fas fa-location-crosshairs"></i> Lokasi Saya';
                }
                drawInAppRoute(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Anda');
            },
            function () {
                if (isManualClick) {
                    btnLocation.disabled = false;
                    btnLocation.innerHTML = '<i class="fas fa-location-crosshairs"></i> Lokasi Saya';
                    subTextEl.textContent = 'Izin GPS ditolak/tidak aktif. Klik peta untuk pilih titik asal manual.';
                } else {
                    drawInAppRoute(DEFAULT_ORIGIN_LAT, DEFAULT_ORIGIN_LNG, 'Area Jl. A. Yani / Taman Pelangi');
                }
            },
            { enableHighAccuracy: true, timeout: 7000 }
        );
    }

    // Klik di peta untuk mengubah titik awal rute secara langsung
    map.on('click', function (e) {
        drawInAppRoute(e.latlng.lat, e.latlng.lng, `Titik Pilihan (${e.latlng.lat.toFixed(4)}, ${e.latlng.lng.toFixed(4)})`);
    });

    if (btnLocation) {
        btnLocation.addEventListener('click', function () {
            requestUserLocation(true);
        });
    }

    // Tampilkan rute default seketika saat halaman dibuka, lalu perbarui otomatis jika GPS tersedia
    drawInAppRoute(DEFAULT_ORIGIN_LAT, DEFAULT_ORIGIN_LNG, 'Area Jl. A. Yani / Taman Pelangi');
    requestUserLocation(false);
});
</script>
@endsection