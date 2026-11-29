@extends('layouts.app')

@section('title', 'Panggilan Mekanik Darurat (Emergency Call) — 67 Garage')

@section('styles')
<!-- Leaflet.js CSS (OpenStreetMap) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .emergency-header {
        background: var(--bg-dark);
        color: #ffffff;
        padding: 2.25rem 2rem;
        border: 2px solid var(--ink);
        margin-bottom: 24px;
        position: relative;
    }
    .emergency-badge {
        display: inline-block;
        background: var(--accent-red);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 800;
        font-stretch: 75%;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 4px 10px;
        margin-bottom: 12px;
    }
    #mapSurabaya {
        width: 100%;
        height: 420px;
        border: 2px solid var(--ink);
        z-index: 10;
    }
    @media (max-width: 680px) {
        #mapSurabaya {
            height: 300px;
        }
        .emergency-header {
            padding: 1.5rem 1.25rem !important;
        }
    }
    .map-controls-card {
        background: #ffffff;
        padding: 12px 16px;
        border: 1px solid var(--line);
        margin-top: 12px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .btn-gps-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--ink);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 18px;
        border: none;
        cursor: pointer;
    }
    .btn-gps-action:hover {
        background: #2D2D2D;
    }
    .btn-submit-emergency {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        background: var(--accent-red);
        color: #ffffff;
        font-family: var(--font-sans);
        font-stretch: 75%;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 16px 24px;
        border: none;
        cursor: pointer;
    }
    .btn-submit-emergency:hover {
        background: var(--accent-red-hover);
    }
    .leaflet-popup-content-wrapper {
        border-radius: 0;
        border: 2px solid var(--ink);
    }
    .custom-breakdown-icon {
        background: #dc2626;
        color: #ffffff;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        font-size: 16px;
    }
</style>
@endsection

@section('content')
<div style="background:var(--bg);min-height:90vh;padding:40px 20px;">
    <div style="max-width:1100px;margin:0 auto;">

        {{-- Emergency Banner Header --}}
        <div class="emergency-header">
            <div>
                <div class="emergency-badge">
                    ARMADA ROADSIDE DISPATCH 24 JAM SURABAYA
                </div>
                <h1 style="font-family:var(--font-sans);font-stretch:68%;font-size:clamp(1.8rem, 3.2vw, 2.6rem);font-weight:800;letter-spacing:-0.02em;margin:0 0 8px 0;line-height:0.95;">
                    PANGGILAN MEKANIK DARURAT KE LOKASI
                </h1>
                <p style="font-size:14.5px;color:#A39E93;max-width:680px;margin:0;line-height:1.5;">
                    Mobil mogok, aki tekor, atau kendala mesin di jalan? Deteksi titik GPS Anda di peta bawah ini — teknisi 67 Garage segera meluncur ke lokasi Anda di wilayah Surabaya.
                </p>
            </div>
        </div>

        @if(session('error'))
            <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:14px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:14px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;">
                <div style="font-weight:700;margin-bottom:6px;"><i class="fas fa-exclamation-triangle"></i> Mohon lengkapi formulir darurat berikut:</div>
                <ul style="margin:0;padding-left:20px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('booking.emergency.store') }}" method="POST" id="emergencyForm">
            @csrf

            <div style="display:grid;grid-template-columns:1fr;gap:24px;">

                {{-- BAGIAN 1: PETA SURABAYA & DETEKSI GPS --}}
                <div style="background:#FFFFFF;border:2px solid var(--ink);padding:24px;box-shadow:6px 6px 0px 0px var(--accent);">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;background:#fee2e2;color:#dc2626;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800;margin:0;color:var(--gray-900);">
                                    Titik Lokasi Kendaraan di Surabaya
                                </h2>
                                <span style="font-size:12px;color:var(--gray-500);">
                                    Klik tombol GPS atau geser pin merah tepat di posisi mobil Anda mogok
                                </span>
                            </div>
                        </div>

                        <button type="button" class="btn-gps-action" id="btnGetLocation">
                            <i class="fas fa-crosshairs"></i> Deteksi GPS Saya Saat Ini
                        </button>
                    </div>

                    {{-- Container Peta OpenStreetMap (Surabaya) --}}
                    <div id="mapSurabaya"></div>

                    {{-- Kontrol & Status Geocoding --}}
                    <div class="map-controls-card">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span id="gpsStatusBadge" style="font-size:12px;font-weight:700;padding:4px 10px;border-radius:6px;background:#fef3c7;color:#b45309;display:inline-flex;align-items:center;gap:6px;">
                                <i class="fas fa-info-circle"></i> Lokasi default: Surabaya Pusat
                            </span>
                            <span style="font-size:12px;color:var(--gray-500);font-family:monospace;" id="coordsDisplay">
                                Lat: -7.257500 | Lng: 112.752100
                            </span>
                        </div>
                        <div style="font-size:12px;color:var(--gray-500);">
                            <i class="fas fa-hand-pointer"></i> <em>Pin merah dapat digeser untuk akurasi pas</em>
                        </div>
                    </div>

                    {{-- Input Hidden Koordinat --}}
                    <input type="hidden" name="latitude" id="inputLatitude" value="{{ old('latitude', '-7.2575') }}">
                    <input type="hidden" name="longitude" id="inputLongitude" value="{{ old('longitude', '112.7521') }}">

                    {{-- Input Alamat / Patokan Penjemputan --}}
                    <div style="margin-top:16px;">
                        <label for="emergency_address" style="display:block;font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:6px;">
                            Alamat / Patokan Jalan di Surabaya <span style="color:#dc2626;">*</span>
                        </label>
                        <textarea id="emergency_address" name="emergency_address" rows="3" required
                                  placeholder="Contoh: Jl. Basuki Rahmat No. 12, Surabaya (Depan Minimarket, samping lampu merah)"
                                  style="width:100%;padding:12px 14px;border:1px solid @error('emergency_address') #dc2626 @else var(--gray-300) @enderror;border-radius:8px;font-size:14px;line-height:1.4;">{{ old('emergency_address') }}</textarea>
                        <span style="font-size:11px;color:var(--gray-500);margin-top:4px;display:block;">
                            * Alamat otomatis terisi oleh OpenStreetMap (Reverse Geocode) saat GPS dideteksi dan bisa Anda tambahkan patokan detail.
                        </span>
                    </div>
                </div>

                {{-- BAGIAN 2: DATA KENDARAAN & KONTAK DARURAT --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:24px;">

                    {{-- Data Pemesan & Kontak --}}
                    <div style="background:#FFFFFF;border:2px solid var(--ink);padding:24px;box-shadow:6px 6px 0px 0px var(--accent);">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                            <div style="width:30px;height:30px;background:#dbeafe;color:#1e40af;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h2 style="font-family:var(--font-heading);font-size:16px;font-weight:800;margin:0;color:var(--gray-900);">
                                Kontak & Penanggung Jawab
                            </h2>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label style="display:block;font-size:12px;font-weight:600;color:var(--gray-600);margin-bottom:4px;">Nama Pemesan</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled
                                   style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:6px;background:var(--gray-50);font-size:14px;">
                        </div>

                        <div style="margin-bottom:14px;">
                            <label for="emergency_phone" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                                Nomor HP / WhatsApp Aktif di Lokasi <span style="color:#dc2626;">*</span>
                            </label>
                            <input type="text" id="emergency_phone" name="emergency_phone"
                                   value="{{ old('emergency_phone', Auth::user()->phone) }}"
                                   placeholder="Contoh: 081234567890" required
                                   style="width:100%;padding:10px 12px;border:1px solid @error('emergency_phone') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;">
                            <span style="font-size:11px;color:var(--gray-500);margin-top:4px;display:block;">
                                Mekanik darurat kami akan segera menelpon nomor ini sebelum meluncur.
                            </span>
                        </div>

                        <div>
                            <div style="background:#fef2f2;border:1px dashed #fca5a5;padding:12px;border-radius:8px;">
                                <div style="font-size:12px;font-weight:700;color:#991b1b;margin-bottom:4px;">
                                    <i class="fab fa-whatsapp"></i> Butuh Respon Super Cepat?
                                </div>
                                <div style="font-size:12px;color:#7f1d1d;">
                                    Hubungi langsung Hotline Darurat 67 Garage via WhatsApp:
                                    <a href="https://wa.me/6281297306767?text=Halo%2067%20Garage,%20saya%20butuh%20mekanik%20darurat%20di%20Surabaya" target="_blank" style="font-weight:700;color:#dc2626;text-decoration:underline;">
                                        0812-97306767
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Data Kendaraan & Kendala --}}
                    <div style="background:#FFFFFF;border:2px solid var(--ink);padding:24px;box-shadow:6px 6px 0px 0px var(--accent);">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                            <div style="width:30px;height:30px;background:#fef3c7;color:#b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;">
                                <i class="fas fa-car-crash"></i>
                            </div>
                            <h2 style="font-family:var(--font-heading);font-size:16px;font-weight:800;margin:0;color:var(--gray-900);">
                                Informasi Kendaraan & Kendala
                            </h2>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label for="emg_select_brand" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                                Merek Kendaraan <span style="color:#dc2626;">*</span>
                            </label>
                            <select id="emg_select_brand" class="form-input" style="width:100%;padding:10px 12px;border:1px solid @error('vehicle_brand') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;background:#fff;cursor:pointer;">
                                <option value="" disabled selected>-- Pilih Merek Kendaraan --</option>
                                <option value="Toyota">Toyota</option>
                                <option value="Honda">Honda</option>
                                <option value="Daihatsu">Daihatsu</option>
                                <option value="Mitsubishi">Mitsubishi</option>
                                <option value="Suzuki">Suzuki</option>
                                <option value="Hyundai">Hyundai</option>
                                <option value="Wuling">Wuling</option>
                                <option value="Nissan">Nissan</option>
                                <option value="Mazda">Mazda</option>
                                <option value="Isuzu">Isuzu</option>
                                <option value="Kia">Kia</option>
                                <option value="Chery">Chery</option>
                                <option value="MG">MG (Morris Garages)</option>
                                <option value="BMW">BMW</option>
                                <option value="Mercedes-Benz">Mercedes-Benz</option>
                                <option value="Ford">Ford</option>
                                <option value="Chevrolet">Chevrolet</option>
                                <option value="Lainnya">Lainnya (Ketik Sendiri)...</option>
                            </select>

                            <div id="emg_custom_brand_wrapper" style="display:none;margin-top:6px;">
                                <input type="text" id="emg_custom_brand_input" placeholder="Ketik merek mobil..."
                                       style="width:100%;padding:8px 12px;border:1px solid #f59e0b;background:#fffbeb;border-radius:6px;font-size:13px;">
                            </div>

                            <input type="hidden" name="vehicle_brand" id="vehicle_brand" value="{{ old('vehicle_brand') }}" required>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label for="emg_select_model" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                                Model / Tipe Mobil <span style="color:#dc2626;">*</span>
                            </label>
                            <select id="emg_select_model" class="form-input" style="width:100%;padding:10px 12px;border:1px solid @error('vehicle_model') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;background:#fff;cursor:pointer;">
                                <option value="" disabled selected>-- Pilih Merek Terlebih Dahulu --</option>
                            </select>

                            <div id="emg_custom_model_wrapper" style="display:none;margin-top:6px;">
                                <input type="text" id="emg_custom_model_input" placeholder="Ketik model/tipe mobil..."
                                       style="width:100%;padding:8px 12px;border:1px solid #f59e0b;background:#fffbeb;border-radius:6px;font-size:13px;">
                            </div>

                            <input type="hidden" name="vehicle_model" id="vehicle_model" value="{{ old('vehicle_model') }}" required>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label for="license_plate" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                                Nomor Plat Polisi <span style="color:#dc2626;">*</span>
                            </label>
                            <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate') }}"
                                   placeholder="Contoh: L 1234 AB" required
                                   style="width:100%;padding:10px 12px;border:1px solid @error('license_plate') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;text-transform:uppercase;">
                        </div>

                        <div style="margin-bottom:18px;">
                            <label for="complaint" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                                Deskripsi Masalah / Kerusakan di Jalan <span style="color:#dc2626;">*</span>
                            </label>
                            <textarea id="complaint" name="complaint" rows="3" required
                                      placeholder="Jelaskan kondisi mogok: misal mesin tiba-tiba mati berasap, ban pecah baut macet, aki tidak mau start..."
                                      style="width:100%;padding:10px 12px;border:1px solid @error('complaint') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;">{{ old('complaint') }}</textarea>
                        </div>

                        {{-- VOUCHER DISKON UNTUK PANGGILAN DARURAT --}}
                        <div style="background:#f8fafc;border:1.5px dashed var(--gray-300);border-radius:6px;padding:14px;margin-bottom:16px;">
                            <label for="emg_voucher_code" style="display:block;font-size:11px;font-weight:800;color:var(--gray-800);margin-bottom:6px;text-transform:uppercase;">
                                <i class="fas fa-ticket-alt" style="color:var(--accent);margin-right:4px;"></i> Punya Kode Voucher Promo?
                            </label>
                            <div style="display:flex;gap:8px;">
                                <input type="text" id="emg_voucher_code" name="voucher_code" value="{{ old('voucher_code', request('voucher')) }}"
                                       placeholder="Contoh: GARAGE67"
                                       style="flex:1;padding:8px 12px;border:1.5px solid var(--gray-300);border-radius:4px;font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;background:#fff;"
                                       oninput="this.value = this.value.toUpperCase().replace(/\s+/g, '')">
                                <button type="button" id="btnApplyEmgVoucher" onclick="applyEmgVoucher()"
                                        style="padding:8px 14px;background:#0f172a;color:#fff;border:none;border-radius:4px;font-weight:800;font-size:12px;cursor:pointer;white-space:nowrap;">
                                    Gunakan
                                </button>
                            </div>
                            <div id="emgVoucherMessage" style="display:none;margin-top:8px;font-size:12px;font-weight:600;padding:6px 10px;border-radius:4px;"></div>

                            {{-- Rincian Biaya Panggilan --}}
                            <div style="margin-top:12px;padding-top:10px;border-top:1px dashed #cbd5e1;font-size:12.5px;">
                                <div style="display:flex;justify-content:space-between;color:var(--gray-600);margin-bottom:4px;">
                                    <span>Biaya Dispatch Mekanik:</span>
                                    <strong style="color:var(--gray-900);">Rp {{ number_format($emergencyService->price ?? 100000, 0, ',', '.') }}</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;color:#16a34a;margin-bottom:4px;">
                                    <span>Diskon Voucher:</span>
                                    <strong id="emgDiscountText">- Rp 0</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:900;color:var(--gray-900);padding-top:4px;border-top:1px solid #e2e8f0;">
                                    <span>Total Bayar ke Mekanik:</span>
                                    <span id="emgTotalText" style="color:#b45309;">Rp {{ number_format($emergencyService->price ?? 100000, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-emergency" id="btnSubmitEmergency">
                            <i class="fas fa-truck-pickup"></i> KIRIM PANGGILAN MEKANIK SEKARANG
                        </button>
                    </div>

                </div>

            </div>
        </form>

    </div>
</div>
@endsection

@section('scripts')
<!-- Leaflet.js (OpenStreetMap) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi Peta Surabaya (Default: Balai Kota Surabaya)
    const surabayaCenter = [-7.2575, 112.7521];
    const initialLat = parseFloat(document.getElementById('inputLatitude').value) || surabayaCenter[0];
    const initialLng = parseFloat(document.getElementById('inputLongitude').value) || surabayaCenter[1];

    const map = L.map('mapSurabaya', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([initialLat, initialLng], 13);

    // 2. Tile Layer OpenStreetMap Gratis
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors'
    }).addTo(map);

    // 3. Ikon Marker Kustom (Emergency Wrench Icon)
    const emergencyIcon = L.divIcon({
        className: 'custom-emergency-div',
        html: '<div class="custom-breakdown-icon"><i class="fas fa-wrench"></i></div>',
        iconSize: [38, 38],
        iconAnchor: [19, 19],
        popupAnchor: [0, -20]
    });

    // 4. Marker yang bisa digeser (draggable)
    let marker = L.marker([initialLat, initialLng], {
        draggable: true,
        icon: emergencyIcon
    }).addTo(map);

    let accuracyCircle = null;

    marker.bindPopup("<b>Titik Jemput Kendaraan</b><br>Geser pin untuk mengatur titik persisnya.").openPopup();

    // Fungsi Update Input & Teks Koordinat
    function updateLocation(lat, lng, doReverseGeocode = true) {
        document.getElementById('inputLatitude').value = lat.toFixed(7);
        document.getElementById('inputLongitude').value = lng.toFixed(7);
        document.getElementById('coordsDisplay').textContent = `Lat: ${lat.toFixed(6)} | Lng: ${lng.toFixed(6)}`;

        if (doReverseGeocode) {
            reverseGeocode(lat, lng);
        }
    }

    // 5. Reverse Geocoding menggunakan OpenStreetMap Nominatim API (Gratis)
    function reverseGeocode(lat, lng) {
        const statusBadge = document.getElementById('gpsStatusBadge');
        statusBadge.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari nama jalan...';
        statusBadge.style.background = '#dbeafe';
        statusBadge.style.color = '#1e40af';

        const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`;

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'User-Agent': '67Garage-Mechanic-Surabaya-TA/1.0'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.display_name) {
                const addressBox = document.getElementById('emergency_address');
                addressBox.value = data.display_name;
                statusBadge.innerHTML = '<i class="fas fa-check-circle"></i> Lokasi terdeteksi di Surabaya';
                statusBadge.style.background = '#dcfce7';
                statusBadge.style.color = '#15803d';

                marker.setPopupContent(`<b>Lokasi Terpilih:</b><br><small>${data.display_name.substring(0, 80)}...</small>`);
            } else {
                statusBadge.innerHTML = '<i class="fas fa-map-pin"></i> Titik koordinat dipilih';
            }
        })
        .catch(err => {
            console.warn('Reverse geocoding error:', err);
            statusBadge.innerHTML = '<i class="fas fa-map-pin"></i> Koordinat tersimpan';
            statusBadge.style.background = '#fef3c7';
            statusBadge.style.color = '#b45309';
        });
    }

    // Event saat marker digeser (dragend)
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        updateLocation(position.lat, position.lng, true);
    });

    // Event saat peta diklik
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateLocation(e.latlng.lat, e.latlng.lng, true);
    });

    // 6. Tombol Deteksi GPS Browser
    const btnGetLocation = document.getElementById('btnGetLocation');
    btnGetLocation.addEventListener('click', function() {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi GPS. Silakan tentukan titik dengan mengklik peta Surabaya.');
            return;
        }

        btnGetLocation.disabled = true;
        btnGetLocation.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendeteksi GPS...';

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                // Geser peta & marker ke titik pengguna
                map.setView([userLat, userLng], 16);
                marker.setLatLng([userLat, userLng]);

                // Hapus lingkaran lama jika ada
                if (accuracyCircle) {
                    map.removeLayer(accuracyCircle);
                }

                // Tambahkan lingkaran radius akurasi GPS
                accuracyCircle = L.circle([userLat, userLng], {
                    radius: accuracy,
                    color: '#2563eb',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.15,
                    weight: 1
                }).addTo(map);

                updateLocation(userLat, userLng, true);

                btnGetLocation.disabled = false;
                btnGetLocation.innerHTML = '<i class="fas fa-crosshairs"></i> Perbarui GPS Saya';

                const statusBadge = document.getElementById('gpsStatusBadge');
                statusBadge.innerHTML = `<i class="fas fa-satellite-dish"></i> GPS Terkunci (±${Math.round(accuracy)}m)`;
                statusBadge.style.background = '#dcfce7';
                statusBadge.style.color = '#15803d';
            },
            function(error) {
                btnGetLocation.disabled = false;
                btnGetLocation.innerHTML = '<i class="fas fa-crosshairs"></i> Coba Deteksi Lagi';
                let msg = 'Gagal mengakses GPS: ';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        msg += 'Izin akses lokasi ditolak oleh browser. Anda tetap bisa mengklik titik di peta Surabaya secara manual.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        msg += 'Informasi GPS tidak tersedia saat ini.';
                        break;
                    case error.TIMEOUT:
                        msg += 'Permintaan GPS melampaui batas waktu (timeout).';
                        break;
                    default:
                        msg += 'Terjadi kesalahan sistem.';
                }
                alert(msg);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });

    // Otomatis trigger GPS saat pertama kali halaman dibuka jika didukung
    if (navigator.geolocation && !document.getElementById('emergency_address').value) {
        btnGetLocation.click();
    }

    // ========================================================
    // DATABASE MOBIL POPULER DI INDONESIA UNTUK DROPDOWN (EMERGENCY)
    // ========================================================
    const INDONESIA_CAR_MODELS = {
        "Toyota": ["Avanza", "Innova Zenix", "Innova Reborn", "Fortuner", "Calya", "Rush", "Yaris", "Yaris Cross", "Raize", "Agya", "Veloz", "Corolla Cross", "Vios", "Camry", "Hilux", "Alphard", "Kijang", "Sienta"],
        "Honda": ["Brio", "HR-V", "CR-V", "BR-V", "WR-V", "City Hatchback", "Civic", "Mobilio", "Jazz", "Freed", "Accord", "Odyssey", "City Sedan"],
        "Daihatsu": ["Sigra", "Xenia", "Terios", "Ayla", "Gran Max", "Rocky", "Luxio", "Sirion", "Taruna"],
        "Mitsubishi": ["Xpander", "Xpander Cross", "Pajero Sport", "Xforce", "Triton", "Outlander Sport", "Mirage", "L300"],
        "Suzuki": ["Ertiga", "XL7", "Baleno", "Ignis", "Karimun Wagon R", "S-Presso", "Jimny", "Grand Vitara", "APV", "Carry Pick Up", "Splash", "Swift"],
        "Hyundai": ["Stargazer", "Stargazer X", "Creta", "Ioniq 5", "Palisade", "Santa Fe", "Tucson", "Kona EV", "H-1 / Staria", "Atoz"],
        "Wuling": ["Confero / Confero S", "Almaz / Almaz RS", "Air EV", "Binguo EV", "Alvez", "Cortez", "Formo"],
        "Nissan": ["Grand Livina / Livina", "Serena", "X-Trail", "Magnite", "Kicks e-Power", "March", "Juke", "Navara", "Evalia"],
        "Mazda": ["Mazda 2", "Mazda 3", "CX-3", "CX-5", "CX-30", "CX-8", "CX-9", "Biante"],
        "Isuzu": ["Panther", "D-Max", "Mu-X", "Traga", "Elf"],
        "Kia": ["Sonet", "Seltos", "Carens", "Carnival", "Rio", "Picanto"],
        "Chery": ["Omoda 5", "Omoda E5", "Tiggo 7 Pro", "Tiggo 8 Pro", "Tiggo 5X"],
        "MG": ["MG ZS", "MG HS", "MG 4 EV", "MG 5 GT"],
        "BMW": ["Seri 3 (320i/330i)", "Seri 5 (520i/530i)", "X1", "X3", "X5", "Seri 2 Gran Coupe", "Seri 7"],
        "Mercedes-Benz": ["C-Class", "E-Class", "A-Class", "GLA", "GLC", "GLE", "S-Class"],
        "Ford": ["Fiesta", "EcoSport", "Everest", "Ranger", "Focus"],
        "Chevrolet": ["Spin", "Captiva", "Trax", "Trailblazer", "Spark"]
    };

    const emgSelectBrand = document.getElementById('emg_select_brand');
    const emgSelectModel = document.getElementById('emg_select_model');
    const emgCustomBrandWrapper = document.getElementById('emg_custom_brand_wrapper');
    const emgCustomBrandInput = document.getElementById('emg_custom_brand_input');
    const emgCustomModelWrapper = document.getElementById('emg_custom_model_wrapper');
    const emgCustomModelInput = document.getElementById('emg_custom_model_input');
    const hiddenEmgBrand = document.getElementById('vehicle_brand');
    const hiddenEmgModel = document.getElementById('vehicle_model');

    function syncEmgHiddenValues() {
        if (emgSelectBrand.value === 'Lainnya') {
            hiddenEmgBrand.value = emgCustomBrandInput.value.trim();
        } else {
            hiddenEmgBrand.value = emgSelectBrand.value;
        }

        if (emgSelectModel.value === 'Lainnya' || emgSelectBrand.value === 'Lainnya') {
            hiddenEmgModel.value = emgCustomModelInput.value.trim();
        } else {
            hiddenEmgModel.value = emgSelectModel.value;
        }
    }

    emgSelectBrand.addEventListener('change', function() {
        const brand = this.value;
        emgSelectModel.innerHTML = '';

        if (brand === 'Lainnya') {
            emgCustomBrandWrapper.style.display = 'block';
            emgCustomBrandInput.focus();
            emgSelectModel.innerHTML = '<option value="Lainnya" selected>Ketik Model Manual di Bawah</option>';
            emgCustomModelWrapper.style.display = 'block';
        } else {
            emgCustomBrandWrapper.style.display = 'none';
            emgCustomModelWrapper.style.display = 'none';

            emgSelectModel.innerHTML = '<option value="" disabled selected>-- Pilih Model ' + brand + ' --</option>';
            const models = INDONESIA_CAR_MODELS[brand] || [];
            models.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m;
                opt.textContent = m;
                emgSelectModel.appendChild(opt);
            });

            // Opsi Lainnya untuk model
            const optOther = document.createElement('option');
            optOther.value = 'Lainnya';
            optOther.textContent = 'Model Lainnya (Ketik Sendiri)...';
            emgSelectModel.appendChild(optOther);
        }

        syncEmgHiddenValues();
    });

    emgSelectModel.addEventListener('change', function() {
        if (this.value === 'Lainnya') {
            emgCustomModelWrapper.style.display = 'block';
            emgCustomModelInput.focus();
        } else {
            emgCustomModelWrapper.style.display = 'none';
        }
        syncEmgHiddenValues();
    });

    emgCustomBrandInput.addEventListener('input', syncEmgHiddenValues);
    emgCustomModelInput.addEventListener('input', syncEmgHiddenValues);

    // Form submit validation & sync
    document.getElementById('emergencyForm').addEventListener('submit', function(e) {
        syncEmgHiddenValues();
        if (!hiddenEmgBrand.value) {
            alert('Silakan pilih atau ketik merek kendaraan Anda.');
            e.preventDefault();
            return false;
        }
        if (!hiddenEmgModel.value) {
            alert('Silakan pilih atau ketik model/tipe kendaraan Anda.');
            e.preventDefault();
            return false;
        }
    });

    // Inisialisasi jika ada old values
    const oldEmgBrand = hiddenEmgBrand.value;
    const oldEmgModel = hiddenEmgModel.value;

    if (oldEmgBrand) {
        if (INDONESIA_CAR_MODELS[oldEmgBrand]) {
            emgSelectBrand.value = oldEmgBrand;
            emgSelectBrand.dispatchEvent(new Event('change'));
            if (oldEmgModel) {
                if (INDONESIA_CAR_MODELS[oldEmgBrand].includes(oldEmgModel)) {
                    emgSelectModel.value = oldEmgModel;
                } else {
                    emgSelectModel.value = 'Lainnya';
                    emgSelectModel.dispatchEvent(new Event('change'));
                    emgCustomModelInput.value = oldEmgModel;
                }
            }
        } else {
            emgSelectBrand.value = 'Lainnya';
            emgSelectBrand.dispatchEvent(new Event('change'));
            emgCustomBrandInput.value = oldEmgBrand;
            if (oldEmgModel) {
                emgCustomModelInput.value = oldEmgModel;
            }
        }
        syncEmgHiddenValues();
    }

    // ==========================================
    // VOUCHER PROMO PANGGILAN DARURAT
    // ==========================================
    const baseEmgPrice = {{ (float)($emergencyService->price ?? 100000) }};

    function formatRupiahEmg(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    window.applyEmgVoucher = function(showAlert = true) {
        const input = document.getElementById('emg_voucher_code');
        const code = input.value.trim().toUpperCase();
        const msgEl = document.getElementById('emgVoucherMessage');
        const discEl = document.getElementById('emgDiscountText');
        const totEl = document.getElementById('emgTotalText');

        if (!code) {
            if (showAlert) {
                msgEl.style.display = 'block';
                msgEl.style.background = '#fee2e2';
                msgEl.style.color = '#dc2626';
                msgEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Masukkan kode voucher terlebih dahulu.';
            }
            discEl.innerText = '- Rp 0';
            totEl.innerText = formatRupiahEmg(baseEmgPrice);
            return;
        }

        const btn = document.getElementById('btnApplyEmgVoucher');
        btn.disabled = true;
        btn.innerText = 'Cek...';

        fetch("{{ route('booking.check-voucher') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                booking_type: 'emergency'
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            btn.disabled = false;
            btn.innerText = 'Gunakan';

            if (status === 200 && body.valid) {
                msgEl.style.display = 'block';
                msgEl.style.background = '#dcfce7';
                msgEl.style.color = '#15803d';
                msgEl.innerHTML = `<i class="fas fa-check-circle"></i> <strong>${body.voucher_code}</strong>: Hemat ${body.formatted_discount}!`;
                discEl.innerText = '- ' + body.formatted_discount;
                totEl.innerText = body.formatted_final_total;
            } else {
                msgEl.style.display = 'block';
                msgEl.style.background = '#fee2e2';
                msgEl.style.color = '#dc2626';
                msgEl.innerHTML = `<i class="fas fa-times-circle"></i> ${body.message || 'Voucher tidak valid.'}`;
                discEl.innerText = '- Rp 0';
                totEl.innerText = formatRupiahEmg(baseEmgPrice);
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerText = 'Gunakan';
        });
    };

    const emgVoucherParam = new URLSearchParams(window.location.search).get('voucher');
    if (emgVoucherParam) {
        applyEmgVoucher(true);
    }
});
</script>
@endsection
