@extends('layouts.app')

@section('title', 'Booking Servis Kendaraan — 67 Garage')

@section('content')
<div style="background:var(--bg);min-height:90vh;padding:clamp(20px, 4vw, 40px) clamp(12px, 3vw, 20px);">
    <div style="max-width:920px;margin:0 auto;">

        {{-- Breadcrumb / Header --}}
        <div style="margin-bottom:28px;">
            <a href="{{ route('home') }}" style="font-size:13px;color:var(--ink-secondary);display:inline-flex;align-items:center;gap:6px;margin-bottom:8px;font-weight:600;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
            <h1 style="font-family:var(--font-sans);font-stretch:68%;font-size:clamp(1.8rem, 3vw, 2.5rem);font-weight:800;color:var(--ink);letter-spacing:-0.02em;margin:0 0 6px 0;line-height:0.95;">
                FORMULIR RESERVASI SERVIS BENGKEL
            </h1>
            <p style="font-size:14px;color:var(--ink-secondary);margin:0;">
                Tentukan paket pengerjaan dan slot waktu kedatangan untuk penanganan tanpa antre di pit 67 Garage.
            </p>
        </div>

        @if(session('error'))
            <div style="background:#fee2e2;border:2px solid #dc2626;color:#991b1b;padding:14px 18px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
            @csrf

            {{-- SECTION A: INFORMASI PELANGGAN --}}
            <div style="background:#FFFFFF;border:2px solid var(--ink);padding:24px;margin-bottom:24px;box-shadow:6px 6px 0px 0px var(--accent);">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;padding-bottom:12px;border-bottom:2px solid var(--ink);">
                    <h2 style="font-family:var(--font-sans);font-stretch:75%;font-size:16px;font-weight:800;margin:0;color:var(--ink);letter-spacing:0.04em;">A / IDENTITAS PEMESAN</h2>
                    <span style="font-size:12px;color:var(--ink-muted);font-weight:700;">PROFIL AKTIF</span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px;">Nama Lengkap</label>
                        <input type="text" value="{{ Auth::user()->name }}" disabled
                               style="width:100%;padding:10px 14px;border:1px solid var(--line);background:var(--bg);color:var(--ink);font-size:14px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px;">Alamat Email</label>
                        <input type="email" value="{{ Auth::user()->email }}" disabled
                               style="width:100%;padding:10px 14px;border:1px solid var(--line);background:var(--bg);color:var(--ink);font-size:14px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px;">Nomor Telepon / WhatsApp</label>
                        <input type="text" value="{{ Auth::user()->phone ?? 'Belum diatur di profil' }}" disabled
                               style="width:100%;padding:10px 14px;border:1px solid var(--line);background:var(--bg);color:var(--ink);font-size:14px;">
                    </div>
                </div>
            </div>

            {{-- SECTION B: DATA KENDARAAN --}}
            <div style="background:#FFFFFF;border:2px solid var(--ink);padding:24px;margin-bottom:24px;box-shadow: 6px 6px 0px 0px var(--accent);">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;padding-bottom:12px;border-bottom:2px solid var(--ink);">
                    <h2 style="font-family:var(--font-sans);font-stretch:75%;font-size:16px;font-weight:800;margin:0;color:var(--ink);letter-spacing:0.04em;">B / SPESIFIKASI KENDARAAN</h2>
                    <span style="font-size:12px;color:var(--accent-red);font-weight:700;">WAJIB DIISI</span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">
                    {{-- 1. MEREK KENDARAAN (DROPDOWN + LAINNYA) --}}
                    <div>
                        <label for="select_brand" style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin-bottom:6px;">
                            Merek Kendaraan <span style="color:#dc2626;">*</span>
                        </label>
                        <select id="select_brand" class="form-input" style="width:100%;padding:10px 14px;border:1px solid @error('vehicle_brand') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;background:#fff;cursor:pointer;">
                            <option value="" disabled selected>-- Pilih Merek Mobil --</option>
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

                        {{-- Input Ketik Sendiri untuk Merek --}}
                        <div id="custom_brand_wrapper" style="display:none;margin-top:8px;">
                            <input type="text" id="custom_brand_input" placeholder="Ketik merek mobil Anda..."
                                   style="width:100%;padding:10px 14px;border:1px solid #f59e0b;background:#fffbeb;border-radius:6px;font-size:14px;">
                            <span style="font-size:11px;color:#b45309;margin-top:2px;display:block;">* Masukkan merek kendaraan Anda jika tidak ada di daftar</span>
                        </div>

                        {{-- Hidden input yang dikirim ke controller --}}
                        <input type="hidden" name="vehicle_brand" id="vehicle_brand" value="{{ old('vehicle_brand') }}" required>
                        @error('vehicle_brand')
                            <span style="font-size:12px;color:#dc2626;margin-top:4px;display:block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 2. MODEL / TIPE KENDARAAN (DROPDOWN + LAINNYA) --}}
                    <div>
                        <label for="select_model" style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin-bottom:6px;">
                            Model / Tipe Mobil <span style="color:#dc2626;">*</span>
                        </label>
                        <select id="select_model" class="form-input" style="width:100%;padding:10px 14px;border:1px solid @error('vehicle_model') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;background:#fff;cursor:pointer;">
                            <option value="" disabled selected>-- Pilih Merek Terlebih Dahulu --</option>
                        </select>

                        {{-- Input Ketik Sendiri untuk Model --}}
                        <div id="custom_model_wrapper" style="display:none;margin-top:8px;">
                            <input type="text" id="custom_model_input" placeholder="Ketik tipe/model mobil Anda..."
                                   style="width:100%;padding:10px 14px;border:1px solid #f59e0b;background:#fffbeb;border-radius:6px;font-size:14px;">
                            <span style="font-size:11px;color:#b45309;margin-top:2px;display:block;">* Masukkan tipe/model mobil jika tidak ada di daftar</span>
                        </div>

                        {{-- Hidden input yang dikirim ke controller --}}
                        <input type="hidden" name="vehicle_model" id="vehicle_model" value="{{ old('vehicle_model') }}" required>
                        @error('vehicle_model')
                            <span style="font-size:12px;color:#dc2626;margin-top:4px;display:block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 3. NOMOR PLAT POLISI --}}
                    <div>
                        <label for="license_plate" style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin-bottom:6px;">
                            Nomor Polisi (Plat) <span style="color:#dc2626;">*</span>
                        </label>
                        <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate') }}"
                               placeholder="Contoh: L 1234 ABC" required
                               style="width:100%;padding:10px 14px;border:1px solid @error('license_plate') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;text-transform:uppercase;">
                        @error('license_plate')
                            <span style="font-size:12px;color:#dc2626;margin-top:4px;display:block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 3. PILIH LAYANAN SERVIS --}}
            <div style="background:var(--white);border:1px solid var(--gray-200);border-radius:12px;padding:24px;margin-bottom:24px;box-shadow:var(--shadow-sm);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                    <div style="width:32px;height:32px;background:#fef3c7;color:#b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;">3</div>
                    <div>
                        <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800;margin:0;color:var(--gray-900);">Pilih Jenis Servis (Bisa Lebih dari 1)</h2>
                        <span style="font-size:12px;color:var(--gray-500);">Centang 1 atau beberapa paket servis sekaligus — estimasi durasi dan ketersediaan jam berikutnya akan menyesuaikan otomatis.</span>
                    </div>
                </div>

                @if($errors->has('service_ids') || $errors->has('service_id'))
                    <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:14px;">
                        {{ $errors->first('service_ids') ?: $errors->first('service_id') }}
                    </div>
                @endif

                @php
                    $oldServiceIds = collect(old('service_ids', old('service_id') ? [old('service_id')] : []))->map(fn($id) => (int) $id)->all();
                @endphp

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(270px, 1fr));gap:14px;">
                    @foreach($services as $svc)
                        @php $isCheckedSvc = in_array((int) $svc->id, $oldServiceIds, true); @endphp
                        <label style="border:2px solid {{ $isCheckedSvc ? '#f59e0b' : 'var(--gray-200)' }};background:{{ $isCheckedSvc ? '#fffbeb' : 'var(--white)' }};border-radius:10px;padding:16px;cursor:pointer;display:block;transition:all 0.2s;" class="service-card-label" id="svcLabel{{ $svc->id }}">
                            <div style="display:flex;align-items:flex-start;gap:12px;">
                                <input type="checkbox" name="service_ids[]" value="{{ $svc->id }}"
                                       data-price="{{ $svc->price }}"
                                       data-duration="{{ $svc->estimated_duration ?? 60 }}"
                                       {{ $isCheckedSvc ? 'checked' : '' }}
                                       class="service-checkbox"
                                       style="margin-top:4px;accent-color:#d97706;width:16px;height:16px;"
                                       onchange="updateServiceSelection()">
                                <div style="flex:1;">
                                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px;">
                                        <div style="font-weight:700;font-size:14px;color:var(--gray-900);">{{ $svc->name }}</div>
                                    </div>
                                    <div style="font-size:11px;font-weight:700;color:#2563eb;margin-bottom:6px;text-transform:uppercase;">
                                        {{ $svc->category }} &bull; ~{{ $svc->estimated_duration }} Menit
                                    </div>
                                    <p style="font-size:12px;color:var(--gray-600);margin:0 0 10px 0;line-height:1.4;">
                                        {{ $svc->description }}
                                    </p>
                                    <div style="font-size:15px;font-weight:800;color:#b45309;">
                                        {{ $svc->formatted_price }}
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                {{-- Info Ringkasan Layanan & Estimasi Waktu --}}
                <div id="serviceDurationBanner" style="margin-top:16px;padding:12px 16px;background:#fffbeb;border:1.5px solid #fcd34d;border-radius:8px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;font-size:13px;">
                    <div>
                        <i class="fas fa-clock" style="color:#d97706;"></i>
                        <strong>Total Estimasi Pengerjaan:</strong>
                        <span id="summaryDurationText" style="font-weight:800;color:#92400e;">0 Menit (0 Slot Jam)</span>
                    </div>
                    <div id="summaryServiceCountText" style="font-size:12px;color:#78350f;font-weight:600;">
                        Belum ada layanan dipilih
                    </div>
                </div>
            </div>

            {{-- 4. JADWAL KEDATANGAN --}}
            <div style="background:var(--white);border:1px solid var(--gray-200);border-radius:12px;padding:24px;margin-bottom:24px;box-shadow:var(--shadow-sm);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                    <div style="width:32px;height:32px;background:#fef3c7;color:#b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;">4</div>
                    <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800;margin:0;color:var(--gray-900);">Jadwal Kedatangan</h2>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:20px;">
                    <div>
                        <label for="booking_date" style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin-bottom:6px;">
                            Pilih Tanggal Servis <span style="color:#dc2626;">*</span>
                        </label>
                        <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               style="width:100%;padding:10px 14px;border:1px solid @error('booking_date') #dc2626 @else var(--gray-300) @enderror;border-radius:6px;font-size:14px;">
                        @error('booking_date')
                            <span style="font-size:12px;color:#dc2626;margin-top:4px;display:block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                            <label style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin:0;">
                                Pilih Jam Kedatangan <span style="color:#dc2626;">*</span>
                            </label>
                            <span id="slotStatusLoading" style="display:none;font-size:11px;color:var(--gray-500);">
                                <i class="fas fa-spinner fa-spin"></i> Cek kuota...
                            </span>
                        </div>

                        {{-- Info kuota & jam operasional bengkel --}}
                        <div style="font-size:11px;color:#0369a1;background:#f0f9ff;border:1px solid #bae6fd;padding:6px 10px;border-radius:6px;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-info-circle"></i>
                            <span>Senin–Jumat: <strong>08.00–17.00</strong> &bull; Sabtu: <strong>08.00–15.00</strong> &bull; Maks <strong>3 kendaraan</strong>/slot.</span>
                        </div>

                        @php
                            $initialCarbon = \Carbon\Carbon::parse($initialDate);
                            $isInitialSunday = $initialCarbon->isSunday();
                            $hours = \App\Models\Booking::AVAILABLE_HOURS;
                            $allowedInitialHours = \App\Models\Booking::getAvailableHoursForDate($initialDate);
                            $selectedTime = old('booking_time', '09:00');
                        @endphp

                        {{-- Peringatan jika memilih Hari Minggu (Tutup Reguler) --}}
                        <div id="sundayClosedNotice" style="display:{{ $isInitialSunday ? 'block' : 'none' }};background:#fef2f2;border:1.5px solid #fecaca;border-radius:8px;padding:14px;color:#991b1b;">
                            <div style="font-weight:800;font-size:13px;margin-bottom:4px;">
                                <i class="fas fa-store-slash"></i> Bengkel Tutup di Hari Minggu (Servis Reguler)
                            </div>
                            <div style="font-size:12px;line-height:1.45;margin-bottom:10px;">
                                Hari Minggu / Tanggal Merah hanya melayani <strong>Panggilan Mekanik Darurat 24 Jam</strong>. Silakan pilih hari Senin–Sabtu untuk servis reguler.
                            </div>
                            <a href="{{ route('booking.emergency') }}" style="display:inline-flex;align-items:center;gap:6px;background:#dc2626;color:#ffffff;padding:7px 12px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;">
                                <i class="fas fa-ambulance"></i> Panggil Mekanik Darurat
                            </a>
                        </div>

                        <div id="timeSlotsGrid" style="display:{{ $isInitialSunday ? 'none' : 'grid' }};grid-template-columns:repeat(auto-fill, minmax(85px, 1fr));gap:8px;">
                            @foreach($hours as $h)
                                @php
                                    $isAllowed = in_array($h, $allowedInitialHours, true);
                                    $slotInfo = $slots[$h] ?? ['booked' => 0, 'remaining' => 3, 'is_full' => false, 'is_past' => false, 'exceeds_hours' => false];
                                    $isPast = !empty($slotInfo['is_past']);
                                    $exceedsHours = !empty($slotInfo['exceeds_hours']);
                                    $isFull = !$isAllowed || $slotInfo['is_full'];
                                    $isSelected = ($isAllowed && !$isFull && $selectedTime === $h);
                                @endphp
                                <label class="time-label" data-time="{{ $h }}" style="display:{{ $isAllowed ? 'block' : 'none' }};cursor:{{ $isFull ? 'not-allowed' : 'pointer' }};margin:0;">
                                    <input type="radio" name="booking_time" value="{{ $h }}"
                                           {{ $isSelected ? 'checked' : '' }}
                                           {{ $isFull ? 'disabled' : '' }}
                                           style="display:none;" class="time-radio">
                                    <div class="time-pill {{ $isSelected ? 'selected' : '' }}"
                                         style="text-align:center;padding:7px 4px;border:1.5px solid {{ $isFull ? '#e2e8f0' : ($isSelected ? '#0f172a' : 'var(--gray-300)') }};border-radius:8px;font-size:13px;font-weight:700;background:{{ $isFull ? '#f1f5f9' : ($isSelected ? '#0f172a' : 'var(--white)') }};color:{{ $isFull ? '#94a3b8' : ($isSelected ? '#ffffff' : 'var(--gray-800)') }};transition:all 0.15s;opacity:{{ $isFull ? '0.6' : '1' }};">
                                        <div class="time-val">{{ $h }}</div>
                                        <div class="slot-badge" style="font-size:10px;font-weight:600;margin-top:2px;color:{{ $isFull ? '#ef4444' : ($isSelected ? '#94a3b8' : ($slotInfo['remaining'] === 1 ? '#d97706' : '#16a34a')) }};">
                                            @if($isPast)
                                                LEWAT
                                            @elseif($exceedsHours)
                                                TUTUP
                                            @elseif($isFull)
                                                PENUH
                                            @elseif($slotInfo['remaining'] === 1)
                                                Sisa 1
                                            @elseif($slotInfo['remaining'] === 2)
                                                Sisa 2
                                            @else
                                                Sisa 3
                                            @endif
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('booking_time')
                            <span style="font-size:12px;color:#dc2626;margin-top:6px;display:block;font-weight:600;">
                                <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div style="margin-top:20px;">
                    <label for="complaint" style="display:block;font-size:13px;font-weight:600;color:var(--gray-700);margin-bottom:6px;">
                        Keluhan Kendaraan / Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="complaint" name="complaint" rows="3" placeholder="Contoh: Ada suara mendecit saat menginjak rem, atau ingin cek sekalian oli gardan..."
                              style="width:100%;padding:10px 14px;border:1px solid var(--gray-300);border-radius:6px;font-size:14px;">{{ old('complaint') }}</textarea>
                </div>
            </div>

            {{-- 5. VOUCHER PROMO & RINGKASAN BIAYA --}}
            <div style="background:var(--white);border:1px solid var(--gray-200);border-radius:12px;padding:24px;margin-bottom:24px;box-shadow:var(--shadow-sm);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--gray-100);">
                    <div style="width:32px;height:32px;background:#fef3c7;color:#b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;">5</div>
                    <div>
                        <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800;margin:0;color:var(--gray-900);">Voucher Promo & Ringkasan Biaya</h2>
                        <span style="font-size:12px;color:var(--gray-500);">Punya kode promo? Masukkan di sini untuk mendapatkan potongan diskon langsung.</span>
                    </div>
                </div>

                {{-- Input Voucher --}}
                <div style="background:#f8fafc;border:1.5px dashed var(--gray-300);border-radius:8px;padding:16px;margin-bottom:20px;">
                    <label for="voucher_code" style="display:block;font-size:12px;font-weight:700;color:var(--gray-800);margin-bottom:6px;text-transform:uppercase;">
                        <i class="fas fa-ticket-alt" style="color:var(--accent);margin-right:4px;"></i> Masukkan Kode Voucher
                    </label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <input type="text" id="voucher_code" name="voucher_code" value="{{ old('voucher_code', request('voucher')) }}"
                               placeholder="Contoh: GARAGE67"
                               style="flex:1;min-width:200px;padding:10px 14px;border:1.5px solid var(--gray-300);border-radius:6px;font-size:14px;font-weight:800;letter-spacing:0.05em;text-transform:uppercase;background:#fff;"
                               oninput="this.value = this.value.toUpperCase().replace(/\s+/g, '')">
                        <button type="button" id="btnApplyVoucher" onclick="applyVoucher()"
                                style="padding:10px 22px;background:#0f172a;color:#fff;border:none;border-radius:6px;font-weight:800;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all 0.2s;">
                            <i class="fas fa-check"></i> Gunakan Voucher
                        </button>
                    </div>

                    {{-- Feedback Message --}}
                    <div id="voucherMessage" style="display:none;margin-top:10px;font-size:13px;font-weight:600;padding:8px 12px;border-radius:6px;"></div>
                </div>

                {{-- Ringkasan Biaya Servis --}}
                <div style="background:#fff;border:1px solid var(--gray-200);border-radius:8px;padding:16px;">
                    <div style="font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.04em;">
                        Rincian Biaya Servis
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--gray-600);margin-bottom:8px;">
                        <span>Biaya Servis (Subtotal):</span>
                        <strong id="summarySubtotal" style="color:var(--gray-900);">Rp 0</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:14px;color:#16a34a;margin-bottom:8px;">
                        <span>Potongan Diskon Voucher:</span>
                        <strong id="summaryDiscount">- Rp 0</strong>
                    </div>
                    <div style="height:1px;background:var(--gray-200);margin:10px 0;"></div>
                    <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:900;color:var(--gray-900);">
                        <span>Total Biaya Servis:</span>
                        <span id="summaryTotal" style="color:#b45309;font-size:18px;">Rp 0</span>
                    </div>
                    <div style="font-size:11.5px;color:var(--gray-500);margin-top:6px;">
                        * Pembayaran dilakukan di kasir bengkel 67 Garage setelah kendaraan Anda selesai diservis.
                    </div>
                </div>
            </div>

            {{-- SUBMIT BUTTON --}}
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;padding:12px 0;">
                <div style="font-size:13px;color:var(--gray-500);display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-shield-alt" style="color:#22c55e;font-size:16px;"></i>
                    <span>Booking Anda langsung terdaftar ke sistem antrean bengkel resmi 67 Garage.</span>
                </div>
                <button type="submit" style="padding:15px 34px;background:#0f172a;color:#ffffff;border:none;border-radius:var(--radius-sm);font-family:var(--font-heading);font-size:15px;font-weight:900;letter-spacing:0.8px;cursor:pointer;display:inline-flex;align-items:center;gap:10px;box-shadow:0 4px 16px rgba(15,23,42,0.25);transition:var(--transition);" id="submitBookingBtn"
                        onmouseover="this.style.background='#1e293b';this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#0f172a';this.style.transform='none';">
                    <i class="fas fa-calendar-check" style="color:var(--yellow)"></i> KONFIRMASI BOOKING SERVIS
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentServicePrice = 0;
    let currentServiceDuration = 60;
    let appliedDiscount = 0;

    function formatRupiah(number) {
        return 'Rp ' + Math.round(number).toLocaleString('id-ID');
    }

    function getSelectedServiceIds() {
        return Array.from(document.querySelectorAll('.service-checkbox:checked')).map(cb => cb.value);
    }

    function updateServiceSelection() {
        let totalPrice = 0;
        let totalDuration = 0;
        let selectedCount = 0;

        document.querySelectorAll('.service-checkbox').forEach(cb => {
            const card = document.getElementById('svcLabel' + cb.value);
            if (cb.checked) {
                selectedCount++;
                totalPrice += parseFloat(cb.dataset.price || 0);
                totalDuration += parseInt(cb.dataset.duration || 60, 10);
                if (card) {
                    card.style.borderColor = '#f59e0b';
                    card.style.background = '#fffbeb';
                }
            } else {
                if (card) {
                    card.style.borderColor = 'var(--gray-200)';
                    card.style.background = 'var(--white)';
                }
            }
        });

        currentServicePrice = totalPrice;
        currentServiceDuration = selectedCount > 0 ? Math.max(1, totalDuration) : 60;
        const slotsNeeded = selectedCount > 0 ? Math.max(1, Math.ceil(currentServiceDuration / 60)) : 0;

        const durEl = document.getElementById('summaryDurationText');
        const cntEl = document.getElementById('summaryServiceCountText');
        if (durEl) {
            durEl.textContent = selectedCount > 0
                ? `${totalDuration} Menit (${slotsNeeded} Slot Jam)`
                : '0 Menit (0 Slot Jam)';
        }
        if (cntEl) {
            cntEl.textContent = selectedCount > 0
                ? `${selectedCount} layanan dipilih`
                : 'Belum ada layanan dipilih';
        }

        document.getElementById('summarySubtotal').innerText = formatRupiah(currentServicePrice);
        const code = document.getElementById('voucher_code').value.trim();
        if (code && selectedCount > 0) {
            applyVoucher(false);
        } else {
            updateTotals(currentServicePrice, 0);
        }

        // Perbarui ketersediaan slot jam sesuai total durasi layanan yang dipilih
        refreshSlotAvailability();
    }

    function updateTotals(subtotal, discount) {
        appliedDiscount = discount;
        const total = Math.max(0, subtotal - discount);
        document.getElementById('summarySubtotal').innerText = formatRupiah(subtotal);
        document.getElementById('summaryDiscount').innerText = discount > 0 ? '- ' + formatRupiah(discount) : 'Rp 0';
        document.getElementById('summaryTotal').innerText = formatRupiah(total);
    }

    function applyVoucher(showAlert = true) {
        const codeInput = document.getElementById('voucher_code');
        const code = codeInput.value.trim().toUpperCase();
        const msgEl = document.getElementById('voucherMessage');
        const selectedIds = getSelectedServiceIds();

        if (selectedIds.length === 0) {
            if (showAlert) {
                msgEl.style.display = 'block';
                msgEl.style.background = '#fee2e2';
                msgEl.style.color = '#dc2626';
                msgEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Silakan pilih minimal 1 paket layanan servis terlebih dahulu.';
            }
            return;
        }

        if (!code) {
            if (showAlert) {
                msgEl.style.display = 'block';
                msgEl.style.background = '#fee2e2';
                msgEl.style.color = '#dc2626';
                msgEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Masukkan kode voucher terlebih dahulu.';
            }
            updateTotals(currentServicePrice, 0);
            return;
        }

        const btn = document.getElementById('btnApplyVoucher');
        const origBtnText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengecek...';

        fetch("{{ route('booking.check-voucher') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                service_ids: selectedIds,
                booking_type: 'regular'
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            btn.disabled = false;
            btn.innerHTML = origBtnText;

            if (status === 200 && body.valid) {
                msgEl.style.display = 'block';
                msgEl.style.background = '#dcfce7';
                msgEl.style.color = '#15803d';
                msgEl.innerHTML = `<i class="fas fa-check-circle"></i> <strong>${body.voucher_code}</strong>: ${body.message} Hemat ${body.formatted_discount}!`;
                updateTotals(currentServicePrice, body.discount);
            } else {
                msgEl.style.display = 'block';
                msgEl.style.background = '#fee2e2';
                msgEl.style.color = '#dc2626';
                msgEl.innerHTML = `<i class="fas fa-times-circle"></i> ${body.message || 'Voucher tidak valid atau tidak dapat digunakan.'}`;
                updateTotals(currentServicePrice, 0);
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = origBtnText;
            msgEl.style.display = 'block';
            msgEl.style.background = '#fee2e2';
            msgEl.style.color = '#dc2626';
            msgEl.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gagal memeriksa voucher. Coba lagi.';
        });
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function() {
        updateServiceSelection();
        const voucherParam = new URLSearchParams(window.location.search).get('voucher');
        if (voucherParam && getSelectedServiceIds().length > 0) {
            applyVoucher(true);
        }
    });

    // ========================================================
    // SLOT WAKTU (MAX 3 KENDARAAN PER SLOT) & DYNAMIC DATE CHECK
    // ========================================================
    function updateTimePillsStyle() {
        document.querySelectorAll('.time-label').forEach(label => {
            const radio = label.querySelector('.time-radio');
            const pill = label.querySelector('.time-pill');
            const badge = label.querySelector('.slot-badge');
            const isFull = radio.disabled;

            if (isFull) {
                pill.style.background = '#f1f5f9';
                pill.style.borderColor = '#e2e8f0';
                pill.style.color = '#94a3b8';
                pill.style.opacity = '0.6';
                label.style.cursor = 'not-allowed';
                if (badge) badge.style.color = '#ef4444';
            } else if (radio.checked) {
                pill.style.background = '#0f172a';
                pill.style.borderColor = '#0f172a';
                pill.style.color = '#ffffff';
                pill.style.opacity = '1';
                label.style.cursor = 'pointer';
                if (badge) badge.style.color = '#94a3b8';
            } else {
                pill.style.background = '#ffffff';
                pill.style.borderColor = 'var(--gray-300)';
                pill.style.color = 'var(--gray-800)';
                pill.style.opacity = '1';
                label.style.cursor = 'pointer';
                const remainingText = badge ? badge.textContent.trim() : '';
                if (badge) {
                    badge.style.color = remainingText.includes('1') ? '#d97706' : '#16a34a';
                }
            }
        });
    }

    // Event listener saat user memilih jam kedatangan
    document.getElementById('timeSlotsGrid')?.addEventListener('change', function(e) {
        if (e.target.classList.contains('time-radio')) {
            updateTimePillsStyle();
        }
    });

    // Check slot availability from server saat tanggal atau durasi servis berubah
    const bookingDateInput = document.getElementById('booking_date');
    function refreshSlotAvailability() {
        const selectedDate = bookingDateInput ? bookingDateInput.value : null;
        if (!selectedDate) return;

        const loader = document.getElementById('slotStatusLoading');
        if (loader) loader.style.display = 'inline';

        fetch(`{{ route('booking.check-slots') }}?date=${selectedDate}&duration=${currentServiceDuration}`)
            .then(res => res.json())
            .then(data => {
                if (loader) loader.style.display = 'none';
                const sundayNotice = document.getElementById('sundayClosedNotice');
                const slotsGrid = document.getElementById('timeSlotsGrid');

                if (data.is_closed) {
                    if (sundayNotice) sundayNotice.style.display = 'block';
                    if (slotsGrid) slotsGrid.style.display = 'none';
                    document.querySelectorAll('.time-radio').forEach(r => {
                        r.checked = false;
                        r.disabled = true;
                    });
                    updateTimePillsStyle();
                    return;
                }

                if (sundayNotice) sundayNotice.style.display = 'none';
                if (slotsGrid) slotsGrid.style.display = 'grid';
                if (!data.slots) return;

                let needsReselect = false;

                document.querySelectorAll('.time-label').forEach(label => {
                    const time = label.dataset.time;
                    const slot = data.slots[time];
                    const radio = label.querySelector('.time-radio');
                    const badge = label.querySelector('.slot-badge');

                    if (!slot) {
                        label.style.display = 'none';
                        radio.disabled = true;
                        if (radio.checked) {
                            radio.checked = false;
                            needsReselect = true;
                        }
                        return;
                    }

                    label.style.display = 'block';
                    if (slot.is_full) {
                        radio.disabled = true;
                        if (radio.checked) {
                            radio.checked = false;
                            needsReselect = true;
                        }
                        if (badge) {
                            badge.textContent = slot.is_past ? 'LEWAT' : (slot.exceeds_hours ? 'TUTUP' : 'PENUH');
                        }
                    } else {
                        radio.disabled = false;
                        if (badge) badge.textContent = `Sisa ${slot.remaining}`;
                    }
                });

                const anyChecked = document.querySelector('.time-radio:checked:not(:disabled)');
                if (needsReselect || !anyChecked) {
                    const firstAvailable = document.querySelector('.time-radio:not(:disabled)');
                    if (firstAvailable) {
                        firstAvailable.checked = true;
                    }
                }

                updateTimePillsStyle();
            })
            .catch(err => {
                if (loader) loader.style.display = 'none';
                console.error('Gagal memuat status kuota slot:', err);
            });
    }

    if (bookingDateInput) {
        bookingDateInput.addEventListener('change', refreshSlotAvailability);
    }

    // Inisialisasi tampilan awal
    updateTimePillsStyle();

    // ========================================================
    // DATABASE MOBIL POPULER DI INDONESIA UNTUK DROPDOWN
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

    const selectBrand = document.getElementById('select_brand');
    const selectModel = document.getElementById('select_model');
    const customBrandWrapper = document.getElementById('custom_brand_wrapper');
    const customBrandInput = document.getElementById('custom_brand_input');
    const customModelWrapper = document.getElementById('custom_model_wrapper');
    const customModelInput = document.getElementById('custom_model_input');
    const hiddenBrand = document.getElementById('vehicle_brand');
    const hiddenModel = document.getElementById('vehicle_model');

    function syncHiddenValues() {
        if (selectBrand.value === 'Lainnya') {
            hiddenBrand.value = customBrandInput.value.trim();
        } else {
            hiddenBrand.value = selectBrand.value;
        }

        if (selectModel.value === 'Lainnya' || selectBrand.value === 'Lainnya') {
            hiddenModel.value = customModelInput.value.trim();
        } else {
            hiddenModel.value = selectModel.value;
        }
    }

    selectBrand.addEventListener('change', function() {
        const brand = this.value;
        selectModel.innerHTML = '';

        if (brand === 'Lainnya') {
            customBrandWrapper.style.display = 'block';
            customBrandInput.focus();
            selectModel.innerHTML = '<option value="Lainnya" selected>Ketik Model Manual di Bawah</option>';
            customModelWrapper.style.display = 'block';
        } else {
            customBrandWrapper.style.display = 'none';
            customModelWrapper.style.display = 'none';

            selectModel.innerHTML = '<option value="" disabled selected>-- Pilih Model ' + brand + ' --</option>';
            const models = INDONESIA_CAR_MODELS[brand] || [];
            models.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m;
                opt.textContent = m;
                selectModel.appendChild(opt);
            });

            // Opsi Lainnya untuk model
            const optOther = document.createElement('option');
            optOther.value = 'Lainnya';
            optOther.textContent = 'Model Lainnya (Ketik Sendiri)...';
            selectModel.appendChild(optOther);
        }

        syncHiddenValues();
    });

    selectModel.addEventListener('change', function() {
        if (this.value === 'Lainnya') {
            customModelWrapper.style.display = 'block';
            customModelInput.focus();
        } else {
            customModelWrapper.style.display = 'none';
        }
        syncHiddenValues();
    });

    customBrandInput.addEventListener('input', syncHiddenValues);
    customModelInput.addEventListener('input', syncHiddenValues);

    // Form submit validation & sync
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        syncHiddenValues();
        if (getSelectedServiceIds().length === 0) {
            alert('Silakan pilih minimal 1 jenis layanan servis.');
            e.preventDefault();
            return false;
        }
        if (!hiddenBrand.value) {
            alert('Silakan pilih atau ketik merek kendaraan Anda.');
            e.preventDefault();
            return false;
        }
        if (!hiddenModel.value) {
            alert('Silakan pilih atau ketik model/tipe kendaraan Anda.');
            e.preventDefault();
            return false;
        }
    });

    // Inisialisasi jika ada old values (misal kembali dari error validasi)
    const oldBrand = hiddenBrand.value;
    const oldModel = hiddenModel.value;

    if (oldBrand) {
        if (INDONESIA_CAR_MODELS[oldBrand]) {
            selectBrand.value = oldBrand;
            selectBrand.dispatchEvent(new Event('change'));
            if (oldModel) {
                if (INDONESIA_CAR_MODELS[oldBrand].includes(oldModel)) {
                    selectModel.value = oldModel;
                } else {
                    selectModel.value = 'Lainnya';
                    selectModel.dispatchEvent(new Event('change'));
                    customModelInput.value = oldModel;
                }
            }
        } else {
            selectBrand.value = 'Lainnya';
            selectBrand.dispatchEvent(new Event('change'));
            customBrandInput.value = oldBrand;
            if (oldModel) {
                customModelInput.value = oldModel;
            }
        }
        syncHiddenValues();
    }
</script>
@endsection
