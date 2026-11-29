@extends('admin.layout')

@section('title', 'Kelola Voucher Promo')
@section('page-title', 'Kelola Voucher Promo')

@section('styles')
<style>
    .voucher-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 24px;
        box-shadow: 4px 4px 0px 0px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-box {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 18px 20px;
        box-shadow: 3px 3px 0px 0px rgba(0,0,0,0.05);
    }
    .stat-box .stat-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .stat-box .stat-number {
        font-size: 24px;
        font-weight: 900;
        color: var(--ink);
        line-height: 1.1;
    }
    .voucher-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        border: 1.5px dashed var(--ink);
        padding: 6px 12px;
        font-family: monospace;
        font-size: 14px;
        font-weight: 800;
        color: var(--ink);
        border-radius: 4px;
        letter-spacing: 0.05em;
    }
    .btn-create-voucher {
        background: var(--ink);
        color: #ffffff;
        border: 2px solid var(--ink);
        padding: 12px 20px;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.15s ease;
    }
    .btn-create-voucher:hover {
        background: #ffffff;
        color: var(--ink);
    }
    .form-group-admin {
        margin-bottom: 16px;
    }
    .form-group-admin label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--ink);
        margin-bottom: 6px;
    }
    .form-group-admin input,
    .form-group-admin select,
    .form-group-admin textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--ink);
        background: #ffffff;
        font-size: 13.5px;
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .form-group-admin input:focus,
    .form-group-admin select:focus,
    .form-group-admin textarea:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(235, 78, 43, 0.15);
    }
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .table-custom th {
        background: #f8fafc;
        border-bottom: 2px solid var(--ink);
        padding: 14px 16px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
    }
    .table-custom td {
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .table-custom tr:hover td {
        background: #fafaf9;
    }
</style>
@endsection

@section('content')

{{-- SUB-TAB NAVIGATION: PROMO & VOUCHER --}}
<div style="display:flex;gap:10px;margin-bottom:24px;border-bottom:2px solid var(--ink);">
    <a href="{{ route('admin.vouchers.index') }}"
       style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:var(--ink);color:#ffffff;font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
        <i class="fas fa-ticket-alt"></i> Kelola Voucher Diskon
    </a>
    <a href="{{ route('admin.promo') }}"
       style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
        <i class="fas fa-tags"></i> Pengaturan Promo Beranda
    </a>
</div>

{{-- ALERT FEEDBACK --}}
@if(session('success'))
    <div style="background:#dcfce7;border:2px solid #16a34a;color:#15803d;padding:14px 18px;margin-bottom:20px;font-weight:700;display:flex;align-items:center;gap:10px;">
        <i class="fas fa-check-circle" style="font-size:18px;"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#fee2e2;border:2px solid #dc2626;color:#991b1b;padding:14px 18px;margin-bottom:20px;">
        <div style="font-weight:800;margin-bottom:6px;"><i class="fas fa-exclamation-triangle"></i> Gagal menyimpan voucher:</div>
        <ul style="margin:0;padding-left:20px;font-size:13px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- 1. STATISTIK RINGKAS --}}
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-label">Total Voucher</div>
        <div class="stat-number">{{ $stats['total_vouchers'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Voucher Aktif</div>
        <div class="stat-number" style="color:#16a34a;">{{ $stats['active_vouchers'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Ditebus (Used)</div>
        <div class="stat-number" style="color:#2563eb;">{{ $stats['total_redeemed'] }}x</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Diskon Diberikan</div>
        <div class="stat-number" style="color:#b45309;">Rp {{ number_format($stats['total_discount_given'], 0, ',', '.') }}</div>
    </div>
</div>

{{-- 2. FORM TAMBAH VOUCHER --}}
<div class="voucher-card" id="formVoucherCard">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:14px;border-bottom:2px solid #f1f5f9;">
        <div>
            <h2 style="font-size:18px;font-weight:900;margin:0 0 4px 0;text-transform:uppercase;">
                <i class="fas fa-plus-circle" style="color:var(--accent);margin-right:6px;"></i> Tambah Voucher Baru
            </h2>
            <p style="margin:0;font-size:12.5px;color:#64748b;">
                Buat kode promo baru untuk servis berkala maupun roadside mekanik darurat.
            </p>
        </div>
        <button type="button" class="btn-create-voucher" onclick="toggleForm()" id="btnToggleForm" style="font-size:11.5px;padding:8px 14px;">
            <i class="fas fa-chevron-up" id="toggleIcon"></i> Sembunyikan Form
        </button>
    </div>

    <form action="{{ route('admin.vouchers.store') }}" method="POST" id="createVoucherForm">
        @csrf

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;">
            {{-- KODE VOUCHER --}}
            <div class="form-group-admin">
                <label for="code">Kode Voucher <span style="color:#dc2626;">*</span></label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" placeholder="Contoh: GARAGEHEMAT50" required
                       style="text-transform:uppercase;font-weight:700;letter-spacing:0.05em;"
                       oninput="this.value = this.value.toUpperCase().replace(/\s+/g, '')">
                <small style="color:#64748b;font-size:11px;display:block;margin-top:4px;">Tanpa spasi, huruf kapital otomatis.</small>
            </div>

            {{-- JUDUL / NAMA PROMO --}}
            <div class="form-group-admin">
                <label for="title">Judul / Nama Promo <span style="color:#dc2626;">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Contoh: Diskon Servis Rutin 50RB" required>
            </div>

            {{-- TIPE DISKON --}}
            <div class="form-group-admin">
                <label for="discount_type">Tipe Diskon <span style="color:#dc2626;">*</span></label>
                <select name="discount_type" id="discount_type" onchange="toggleDiscountFields()" required>
                    <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp Rupiah)</option>
                    <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                </select>
            </div>

            {{-- BESARAN DISKON --}}
            <div class="form-group-admin">
                <label for="discount_value" id="discountValueLabel">Nilai Potongan (Rp) <span style="color:#dc2626;">*</span></label>
                <input type="number" step="any" min="1" name="discount_value" id="discount_value" value="{{ old('discount_value') }}" placeholder="Contoh: 50000" required>
            </div>

            {{-- MAKSIMAL DISKON (JIKA PERSEN) --}}
            <div class="form-group-admin" id="maxDiscountGroup" style="display:none;">
                <label for="max_discount">Maksimal Diskon (Rp) <span style="color:#64748b;">(Opsional)</span></label>
                <input type="number" step="any" min="0" name="max_discount" id="max_discount" value="{{ old('max_discount') }}" placeholder="Contoh: 50000">
                <small style="color:#64748b;font-size:11px;display:block;margin-top:4px;">Batas potongan maksimal jika menggunakan persentase.</small>
            </div>

            {{-- MINIMAL PEMBELIAN / TOTAL SERVIS --}}
            <div class="form-group-admin">
                <label for="min_purchase">Minimal Biaya Servis (Rp)</label>
                <input type="number" step="any" min="0" name="min_purchase" id="min_purchase" value="{{ old('min_purchase', 0) }}" placeholder="0 (Tanpa minimal)">
            </div>

            {{-- KUOTA PENGGUNAAN --}}
            <div class="form-group-admin">
                <label for="quota">Kuota Pemakaian <span style="color:#64748b;">(Opsional)</span></label>
                <input type="number" min="1" name="quota" id="quota" value="{{ old('quota') }}" placeholder="Kosongkan jika tanpa batas kuota">
            </div>

            {{-- TANGGAL MULAI --}}
            <div class="form-group-admin">
                <label for="valid_from">Berlaku Mulai</label>
                <input type="date" name="valid_from" id="valid_from" value="{{ old('valid_from', date('Y-m-d')) }}">
            </div>

            {{-- TANGGAL KEDALUWARSA --}}
            <div class="form-group-admin">
                <label for="valid_until">Berlaku Sampai (Kedaluwarsa)</label>
                <input type="date" name="valid_until" id="valid_until" value="{{ old('valid_until') }}">
            </div>
        </div>

        {{-- DESKRIPSI SINGKAT --}}
        <div class="form-group-admin">
            <label for="description">Deskripsi Syarat & Ketentuan Singkat</label>
            <textarea name="description" id="description" rows="2" placeholder="Contoh: Berlaku untuk servis ganti oli, tune up, atau panggilan darurat di area Surabaya.">{{ old('description') }}</textarea>
        </div>

        {{-- CHECKBOX AKTIF --}}
        <div style="margin-bottom:20px;display:flex;align-items:center;gap:10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--ink);cursor:pointer;">
            <label for="is_active" style="font-weight:700;font-size:13.5px;cursor:pointer;margin:0;">
                Aktifkan voucher ini segera setelah dibuat agar langsung bisa di-reedem oleh pelanggan.
            </label>
        </div>

        <div>
            <button type="submit" class="btn-create-voucher">
                <i class="fas fa-save"></i> SIMPAN DAN TERBITKAN VOUCHER
            </button>
        </div>
    </form>
</div>

{{-- 3. DAFTAR VOUCHER TERSEDIA --}}
<div class="voucher-card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:14px;margin-bottom:18px;">
        <div>
            <h2 style="font-size:18px;font-weight:900;margin:0 0 4px 0;text-transform:uppercase;">
                <i class="fas fa-ticket-alt" style="color:var(--accent);margin-right:6px;"></i> Daftar Voucher Promo
            </h2>
            <p style="margin:0;font-size:12.5px;color:#64748b;">
                Seluruh voucher yang dapat digunakan pelanggan saat melakukan booking atau order mekanik jalan.
            </p>
        </div>

        {{-- SEARCH & FILTER --}}
        <form action="{{ route('admin.vouchers.index') }}" method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode / nama..."
                   style="padding:8px 12px;border:2px solid var(--ink);font-size:13px;width:180px;">
            <select name="status" style="padding:8px 12px;border:2px solid var(--ink);font-size:13px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
            </select>
            <button type="submit" class="btn-create-voucher" style="padding:8px 14px;font-size:12px;">
                <i class="fas fa-search"></i>
            </button>
            @if($search || $status)
                <a href="{{ route('admin.vouchers.index') }}" class="btn-create-voucher" style="padding:8px 14px;font-size:12px;background:#64748b;border-color:#64748b;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if($vouchers->isEmpty())
        <div style="text-align:center;padding:40px 20px;border:2px dashed #cbd5e1;background:#f8fafc;color:#64748b;">
            <i class="fas fa-ticket-alt" style="font-size:36px;margin-bottom:12px;color:#94a3b8;"></i>
            <h4 style="margin:0 0 6px 0;font-weight:800;color:var(--ink);">Belum ada voucher yang terdaftar</h4>
            <p style="margin:0;font-size:13px;">Gunakan form di atas untuk membuat voucher promo pertama Anda.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Kode Voucher</th>
                        <th>Judul & Deskripsi</th>
                        <th>Potongan Diskon</th>
                        <th>Min. Servis</th>
                        <th>Penggunaan / Kuota</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                        <tr>
                            {{-- KODE --}}
                            <td>
                                <div class="voucher-badge">
                                    <i class="fas fa-tag" style="color:var(--accent);"></i>
                                    <span>{{ $voucher->code }}</span>
                                </div>
                            </td>

                            {{-- NAMA & DESK --}}
                            <td>
                                <div style="font-weight:800;color:var(--ink);">{{ $voucher->title }}</div>
                                @if($voucher->description)
                                    <div style="font-size:12px;color:#64748b;margin-top:2px;max-width:260px;line-height:1.3;">
                                        {{ $voucher->description }}
                                    </div>
                                @endif
                            </td>

                            {{-- DISKON --}}
                            <td>
                                <div style="font-weight:900;color:#b45309;font-size:15px;">
                                    {{ $voucher->formatted_discount }}
                                </div>
                                <div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:700;">
                                    Tipe: {{ $voucher->discount_type === 'percentage' ? 'Persentase' : 'Nominal Tetap' }}
                                </div>
                            </td>

                            {{-- MIN. SERVIS --}}
                            <td>
                                @if($voucher->min_purchase > 0)
                                    <span style="font-weight:700;color:var(--ink);">Rp {{ number_format($voucher->min_purchase, 0, ',', '.') }}</span>
                                @else
                                    <span style="color:#64748b;font-size:12px;font-style:italic;">Tanpa Minimal</span>
                                @endif
                            </td>

                            {{-- KUOTA --}}
                            <td>
                                <div style="font-weight:800;font-size:13px;">
                                    {{ $voucher->used_count }} / {{ $voucher->quota ? $voucher->quota . ' kuota' : '∞ (Tak Terbatas)' }}
                                </div>
                                @if($voucher->quota)
                                    @php
                                        $percent = min(100, round(($voucher->used_count / $voucher->quota) * 100));
                                    @endphp
                                    <div style="background:#e2e8f0;height:6px;border-radius:10px;margin-top:4px;overflow:hidden;width:100px;">
                                        <div style="background:{{ $percent >= 100 ? '#dc2626' : 'var(--accent)' }};width:{{ $percent }}%;height:100%;"></div>
                                    </div>
                                @endif
                            </td>

                            {{-- MASA BERLAKU --}}
                            <td style="font-size:12.5px;">
                                @if($voucher->valid_until)
                                    <div>Sampai: <strong>{{ $voucher->valid_until->format('d M Y') }}</strong></div>
                                    @if($voucher->valid_until->isPast() && !$voucher->valid_until->isToday())
                                        <span style="color:#dc2626;font-size:11px;font-weight:700;">Kedaluwarsa</span>
                                    @endif
                                @else
                                    <span style="color:#16a34a;font-weight:700;">Selamanya (Aktif)</span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;" title="Klik untuk mengubah status">
                                        @if($voucher->is_active)
                                            <span style="background:#dcfce7;color:#15803d;padding:4px 10px;font-size:11.5px;font-weight:800;border:1px solid #86efac;border-radius:4px;display:inline-flex;align-items:center;gap:4px;">
                                                <i class="fas fa-check-circle"></i> Aktif
                                            </span>
                                        @else
                                            <span style="background:#fee2e2;color:#dc2626;padding:4px 10px;font-size:11.5px;font-weight:800;border:1px solid #fca5a5;border-radius:4px;display:inline-flex;align-items:center;gap:4px;">
                                                <i class="fas fa-ban"></i> Nonaktif
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>

                            {{-- AKSI --}}
                            <td style="text-align:right;">
                                <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus voucher \'{{ $voucher->code }}\'? Tindakan ini tidak dapat dibatalkan.');"
                                      style="display:inline-block;margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#fee2e2;color:#dc2626;border:1.5px solid #dc2626;padding:6px 12px;font-size:12px;font-weight:800;cursor:pointer;border-radius:3px;display:inline-flex;align-items:center;gap:4px;"
                                            title="Hapus Voucher">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINASI --}}
        <div style="margin-top:20px;">
            {{ $vouchers->links() }}
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
    function toggleDiscountFields() {
        const type = document.getElementById('discount_type').value;
        const maxDiscountGroup = document.getElementById('maxDiscountGroup');
        const discountValueLabel = document.getElementById('discountValueLabel');
        const discountValueInput = document.getElementById('discount_value');

        if (type === 'percentage') {
            maxDiscountGroup.style.display = 'block';
            discountValueLabel.innerHTML = 'Persentase Diskon (%) <span style="color:#dc2626;">*</span>';
            discountValueInput.placeholder = 'Contoh: 20 (untuk diskon 20%)';
            discountValueInput.max = 100;
        } else {
            maxDiscountGroup.style.display = 'none';
            discountValueLabel.innerHTML = 'Nilai Potongan (Rp) <span style="color:#dc2626;">*</span>';
            discountValueInput.placeholder = 'Contoh: 50000';
            discountValueInput.removeAttribute('max');
        }
    }

    function toggleForm() {
        const form = document.getElementById('createVoucherForm');
        const btn = document.getElementById('btnToggleForm');
        const icon = document.getElementById('toggleIcon');

        if (form.style.display === 'none') {
            form.style.display = 'block';
            btn.innerHTML = '<i class="fas fa-chevron-up"></i> Sembunyikan Form';
        } else {
            form.style.display = 'none';
            btn.innerHTML = '<i class="fas fa-plus"></i> Buka Form Tambah';
        }
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function() {
        toggleDiscountFields();
    });
</script>
@endsection
