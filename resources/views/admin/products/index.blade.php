@extends('admin.layout')

@section('title', 'Inventaris Produk & Dashboard Pendapatan')
@section('page-title', 'Inventaris Produk & Dashboard Pendapatan')

@section('styles')
<style>
    .inv-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(18, 18, 18, 0.7);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .inv-modal-overlay.active {
        display: flex;
    }
    .inv-modal-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        width: 100%;
        max-width: 560px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 0.15);
    }
    .inv-modal-header {
        padding: 16px 22px;
        border-bottom: 2px solid var(--ink);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--surface-tint);
    }
    .inv-modal-body {
        padding: 22px;
    }
    .form-label-sm {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--gray-700);
        margin-bottom: 5px;
    }
    .badge-stock-ok {
        background: #dcfce7;
        color: #166534;
        padding: 3px 9px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
    }
    .badge-stock-low {
        background: #fee2e2;
        color: #991b1b;
        padding: 3px 9px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Sub-nav Tab Bar */
    .admin-tab-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
        border-bottom: 2px solid var(--ink);
        padding-bottom: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        white-space: nowrap;
    }
    .admin-tab-link {
        flex-shrink: 0;
        padding: 12px 22px;
        border: 2px solid var(--ink);
        border-bottom: none;
        background: #ffffff;
        font-weight: 800;
        font-stretch: 75%;
        text-transform: uppercase;
        font-size: 13px;
        color: var(--ink);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        margin-bottom: -2px;
    }
    .admin-tab-link.active {
        background: var(--ink);
        color: #ffffff;
        border-color: var(--ink);
    }
    .admin-tab-link:hover:not(.active) {
        background: var(--surface-tint);
    }
</style>
@endsection

@section('content')

{{-- Alerts --}}
@if(session('success'))
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:13.5px;font-weight:600;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:13px;">
        <strong><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- TAB NAVIGASI: KATALOG STOK VS DASHBOARD OMSET --}}
<div class="admin-tab-bar">
    <a href="{{ route('admin.products.index', ['tab' => 'katalog']) }}"
       class="admin-tab-link {{ $activeTab === 'katalog' ? 'active' : '' }}">
        <i class="fas fa-boxes"></i> Katalog &amp; Stok Produk ({{ $stats['total'] }})
    </a>
    <a href="{{ route('admin.products.index', ['tab' => 'omset']) }}"
       class="admin-tab-link {{ $activeTab === 'omset' ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i> Dashboard Pendapatan &amp; Omset
    </a>
</div>

@if($activeTab === 'omset')
    {{-- =========================================================================
         DASHBOARD PENDAPATAN & OMSET PRODUK
         ========================================================================= --}}

    {{-- 4 Kartu Metrik Omset --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;margin-bottom:24px;">
        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px var(--accent);">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);display:flex;justify-content:space-between;align-items:center;">
                <span>Omset Produk Tambahan</span>
                <i class="fas fa-box-open" style="color:var(--accent);"></i>
            </div>
            <div style="font-size:24px;font-weight:900;color:var(--ink);margin-top:8px;">
                Rp {{ number_format($revenueStats['product_revenue'], 0, ',', '.') }}
            </div>
            <div style="font-size:11.5px;color:#16a34a;margin-top:4px;font-weight:700;">
                <i class="fas fa-check-circle"></i> Sparepart di luar paket (Servis Selesai)
            </div>
        </div>

        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px #2563eb;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);display:flex;justify-content:space-between;align-items:center;">
                <span>Total Omset Bengkel</span>
                <i class="fas fa-cash-register" style="color:#2563eb;"></i>
            </div>
            <div style="font-size:24px;font-weight:900;color:#1e3a8a;margin-top:8px;">
                Rp {{ number_format($revenueStats['total_workshop'], 0, ',', '.') }}
            </div>
            <div style="font-size:11.5px;color:var(--gray-500);margin-top:4px;">
                Servis + sparepart (Servis Selesai)
            </div>
        </div>

        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px #16a34a;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);display:flex;justify-content:space-between;align-items:center;">
                <span>Total Sparepart Terjual</span>
                <i class="fas fa-tags" style="color:#16a34a;"></i>
            </div>
            <div style="font-size:24px;font-weight:900;color:#166534;margin-top:8px;">
                {{ number_format($revenueStats['items_sold'], 0, ',', '.') }} <span style="font-size:14px;font-weight:600;color:var(--gray-500);">Unit</span>
            </div>
            <div style="font-size:11.5px;color:#166534;margin-top:4px;">
                Item terjual pada servis selesai
            </div>
        </div>

        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px #f59e0b;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);display:flex;justify-content:space-between;align-items:center;">
                <span>Nilai Aset Stok Gudang</span>
                <i class="fas fa-warehouse" style="color:#f59e0b;"></i>
            </div>
            <div style="font-size:24px;font-weight:900;color:#92400e;margin-top:8px;">
                Rp {{ number_format($revenueStats['asset_value'], 0, ',', '.') }}
            </div>
            <div style="font-size:11.5px;color:var(--gray-500);margin-top:4px;">
                Estimasi nilai barang ready
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Top Selling Products & Riwayat Penjualan --}}
    <div style="display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start;margin-bottom:24px;">

        {{-- KOLOM KIRI: PRODUK TERLARIS --}}
        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px rgba(0,0,0,0.06);">
            <h3 style="margin:0 0 14px 0;font-size:15px;font-weight:900;text-transform:uppercase;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-trophy" style="color:#f59e0b;"></i> Produk Terlaris
            </h3>

            @forelse($topProducts as $rank => $tp)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;background:var(--surface-tint);border:1px solid var(--line);border-radius:6px;margin-bottom:8px;">
                    <div>
                        <div style="font-weight:800;font-size:13px;color:var(--ink);">
                            <span style="display:inline-block;width:20px;height:20px;background:var(--ink);color:#ffffff;border-radius:50%;text-align:center;line-height:20px;font-size:11px;margin-right:6px;">
                                {{ $rank + 1 }}
                            </span>
                            {{ $tp->product_name }}
                        </div>
                        <div style="font-size:11.5px;color:var(--gray-500);margin-left:26px;">
                            Terjual: <strong>{{ $tp->total_qty }} unit</strong>
                        </div>
                    </div>
                    <div style="font-weight:900;color:#b45309;font-size:13px;">
                        Rp {{ number_format((float)$tp->total_revenue, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <div style="text-align:center;padding:24px;color:var(--gray-400);font-size:12.5px;">
                    Belum ada riwayat penjualan produk.
                </div>
            @endforelse
        </div>

        {{-- KOLOM KANAN: LOG RIWAYAT PENJUALAN PRODUK TERBARU --}}
        <div style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px rgba(0,0,0,0.06);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
                <h3 style="margin:0;font-size:15px;font-weight:900;text-transform:uppercase;display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-history" style="color:#2563eb;"></i> Riwayat Penjualan Produk Tambahan
                </h3>
                <span style="font-size:12px;color:var(--gray-500);">Menampilkan {{ $recentSales->count() }} transaksi terakhir</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table" style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <thead>
                        <tr>
                            <th>Tgl</th>
                            <th>No. Booking</th>
                            <th>Pelanggan</th>
                            <th>Barang Tambahan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                        <tr>
                            <td style="color:var(--gray-500);font-size:11.5px;white-space:nowrap;">
                                {{ $sale->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                <a href="{{ route('admin.bookings.index', ['search' => $sale->booking?->booking_code]) }}"
                                   style="font-family:monospace;font-weight:800;color:#1e3a8a;text-decoration:none;">
                                    #{{ $sale->booking?->booking_code }}
                                </a>
                            </td>
                            <td style="font-weight:600;color:var(--ink);">
                                {{ $sale->booking?->user?->name ?? 'Pelanggan' }}
                            </td>
                            <td>
                                <div style="font-weight:700;">{{ $sale->product_name }}</div>
                                <div style="font-size:11px;color:var(--gray-500);">@ {{ $sale->formatted_unit_price }}</div>
                            </td>
                            <td style="font-weight:800;text-align:center;">
                                {{ $sale->quantity }}
                            </td>
                            <td style="font-weight:900;color:#b45309;">
                                {{ $sale->formatted_subtotal }}
                            </td>
                            <td>
                                @if($sale->booking)
                                    @php $st = $sale->booking->status_label; @endphp
                                    <span style="display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:100px;background:{{ $st['bg'] }};color:{{ $st['color'] }};white-space:nowrap;">
                                        <i class="fas {{ $st['icon'] }}"></i> {{ $st['label'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:24px;color:var(--gray-400);">
                                Belum ada produk tambahan yang tercatat pada booking servis.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@else
    {{-- =========================================================================
         KATALOG & STOK PRODUK (VIEW DEFAULT)
         ========================================================================= --}}

    {{-- Top Summary Cards --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:20px;">
        <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);">Total Item Produk</div>
            <div style="font-size:26px;font-weight:900;color:var(--ink);margin-top:4px;">{{ $stats['total'] }}</div>
        </div>
        <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#16a34a;">Produk Aktif</div>
            <div style="font-size:26px;font-weight:900;color:#166534;margin-top:4px;">{{ $stats['active'] }}</div>
        </div>
        <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#dc2626;">Stok Menipis (&le; 5)</div>
            <div style="font-size:26px;font-weight:900;color:#dc2626;margin-top:4px;">{{ $stats['low_stock'] }}</div>
        </div>
        <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#b45309;">Total Omset Produk</div>
            <div style="font-size:22px;font-weight:900;color:#b45309;margin-top:4px;">
                Rp {{ number_format($revenueStats['product_revenue'], 0, ',', '.') }}
            </div>
            <div style="font-size:11px;color:var(--gray-500);margin-top:2px;">Dari servis selesai</div>
        </div>
    </div>

    {{-- Filter & Add Action Bar --}}
    <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <form method="GET" action="{{ route('admin.products.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;flex:1;">
            <input type="hidden" name="tab" value="katalog">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama produk atau SKU..." class="form-input" style="max-width:260px;font-size:13px;">
            <select name="category" class="form-input" style="max-width:200px;font-size:13px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-search"></i> Cari
            </button>
            @if($search || $category)
                <a href="{{ route('admin.products.index', ['tab' => 'katalog']) }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <button type="button" onclick="openAddProductModal()" style="background:#0f172a;color:#ffffff;border:2px solid #0f172a;padding:10px 18px;font-size:13px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:8px;">
            <i class="fas fa-plus"></i> Tambah Produk Baru
        </button>
    </div>

    {{-- Table --}}
    <div style="background:#ffffff;border:2px solid var(--ink);overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="data-table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk / Sparepart</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td style="font-family:monospace;font-weight:700;color:#475569;font-size:12px;">
                            {{ $p->sku ?: '-' }}
                        </td>
                        <td>
                            <div style="font-weight:700;color:var(--ink);">{{ $p->name }}</div>
                            @if($p->description)
                                <div style="font-size:11.5px;color:var(--gray-500);margin-top:2px;">{{ Str::limit($p->description, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            <span style="background:#f1f5f9;color:#334155;padding:3px 8px;border-radius:4px;font-size:11.5px;font-weight:600;">
                                {{ $p->category ?: 'Umum' }}
                            </span>
                        </td>
                        <td style="font-weight:800;color:#b45309;font-size:13px;">
                            {{ $p->formatted_price }} <span style="font-weight:500;color:var(--gray-500);font-size:11px;">/ {{ $p->unit }}</span>
                        </td>
                        <td>
                            <span class="{{ $p->stock <= 5 ? 'badge-stock-low' : 'badge-stock-ok' }}">
                                {{ $p->stock }} {{ $p->unit }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.products.toggle', $p) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" style="border:none;cursor:pointer;padding:4px 10px;border-radius:100px;font-size:11px;font-weight:700;background:{{ $p->is_active ? '#dcfce7' : '#f3f4f6' }};color:{{ $p->is_active ? '#166534' : '#6b7280' }};">
                                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:6px;align-items:center;">
                                <button type="button"
                                        onclick='openEditProductModal(@json($p))'
                                        style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->name }} dari inventaris?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;padding:6px 10px;border-radius:6px;font-size:12px;cursor:pointer;">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">
                            <i class="fas fa-box-open" style="font-size:32px;margin-bottom:10px;display:block;"></i>
                            Belum ada produk tambahan di inventaris. Klik "Tambah Produk Baru" untuk mulai mengisi data.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div style="padding:16px 20px;border-top:1px solid var(--gray-200);">
                {{ $products->links() }}
            </div>
        @endif
    </div>

@endif

{{-- MODAL TAMBAH / EDIT PRODUK --}}
<div class="inv-modal-overlay" id="productModalOverlay" onclick="if(event.target === this) closeProductModal()">
    <div class="inv-modal-card">
        <div class="inv-modal-header">
            <h3 style="margin:0;font-size:16px;font-weight:900;text-transform:uppercase;" id="productModalTitle">
                Tambah Produk Baru
            </h3>
            <button type="button" onclick="closeProductModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--gray-500);">&times;</button>
        </div>
        <div class="inv-modal-body">
            <form id="productModalForm" method="POST" action="{{ route('admin.products.store') }}">
                @csrf
                <input type="hidden" name="_method" id="productModalMethod" value="POST">

                <div style="margin-bottom:14px;">
                    <label class="form-label-sm">Nama Produk / Sparepart <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="name" id="prodName" class="form-input" required placeholder="Contoh: Busi NGK Iridium / Kampas Rem Depan" style="width:100%;">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                    <div>
                        <label class="form-label-sm">Kode SKU (Opsional)</label>
                        <input type="text" name="sku" id="prodSku" class="form-input" placeholder="Contoh: PRT-BSI-001" style="width:100%;">
                    </div>
                    <div>
                        <label class="form-label-sm">Kategori</label>
                        <input type="text" name="category" id="prodCategory" class="form-input" list="categorySuggestions" placeholder="Contoh: Pengapian & Busi" style="width:100%;">
                        <datalist id="categorySuggestions">
                            <option value="Pengapian & Busi">
                            <option value="Rem & Kaki-Kaki">
                            <option value="Oli & Pelumas">
                            <option value="Filter">
                            <option value="Kelistrikan & Aki">
                            <option value="Lainnya">
                        </datalist>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:12px;margin-bottom:14px;">
                    <div>
                        <label class="form-label-sm">Harga Satuan (Rp) <span style="color:#dc2626;">*</span></label>
                        <input type="number" name="price" id="prodPrice" class="form-input" required min="0" step="500" placeholder="115000" style="width:100%;">
                    </div>
                    <div>
                        <label class="form-label-sm">Stok Awal <span style="color:#dc2626;">*</span></label>
                        <input type="number" name="stock" id="prodStock" class="form-input" required min="0" value="10" style="width:100%;">
                    </div>
                    <div>
                        <label class="form-label-sm">Satuan <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="unit" id="prodUnit" class="form-input" required value="pcs" placeholder="pcs / set / botol" style="width:100%;">
                    </div>
                </div>

                <div style="margin-bottom:18px;">
                    <label class="form-label-sm">Keterangan Singkat (Opsional)</label>
                    <textarea name="description" id="prodDesc" rows="2" class="form-input" placeholder="Catatan spesifikasi barang..." style="width:100%;"></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button type="button" onclick="closeProductModal()" class="btn btn-outline btn-sm">Batal</button>
                    <button type="submit" style="background:#0f172a;color:#fff;border:none;padding:10px 20px;font-weight:700;cursor:pointer;font-size:13px;">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openAddProductModal() {
    document.getElementById('productModalTitle').textContent = 'Tambah Produk Baru';
    document.getElementById('productModalForm').action = "{{ route('admin.products.store') }}";
    document.getElementById('productModalMethod').value = 'POST';
    document.getElementById('prodName').value = '';
    document.getElementById('prodSku').value = '';
    document.getElementById('prodCategory').value = '';
    document.getElementById('prodPrice').value = '';
    document.getElementById('prodStock').value = '10';
    document.getElementById('prodUnit').value = 'pcs';
    document.getElementById('prodDesc').value = '';
    document.getElementById('productModalOverlay').classList.add('active');
}

function openEditProductModal(product) {
    document.getElementById('productModalTitle').textContent = 'Edit Produk: ' + product.name;
    document.getElementById('productModalForm').action = "{{ url('/admin/products') }}/" + product.id;
    document.getElementById('productModalMethod').value = 'PUT';
    document.getElementById('prodName').value = product.name || '';
    document.getElementById('prodSku').value = product.sku || '';
    document.getElementById('prodCategory').value = product.category || '';
    document.getElementById('prodPrice').value = parseInt(product.price || 0, 10);
    document.getElementById('prodStock').value = product.stock ?? 0;
    document.getElementById('prodUnit').value = product.unit || 'pcs';
    document.getElementById('prodDesc').value = product.description || '';
    document.getElementById('productModalOverlay').classList.add('active');
}

function closeProductModal() {
    document.getElementById('productModalOverlay').classList.remove('active');
}
</script>
@endsection
