@extends('admin.layout')

@section('title', 'Kelola Paket Servis')
@section('page-title', 'Kelola Paket Servis')

@section('styles')
<style>
    .svc-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(18, 18, 18, 0.7);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .svc-modal-overlay.active {
        display: flex;
    }
    .svc-modal-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        width: 100%;
        max-width: 560px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 0.15);
    }
    .svc-modal-header {
        padding: 16px 22px;
        border-bottom: 2px solid var(--ink);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--surface-tint);
    }
    .svc-modal-body {
        padding: 22px;
    }
    .form-label-sm {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--gray-700);
        margin-bottom: 5px;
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

@if(session('error'))
    <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:13.5px;font-weight:600;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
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

{{-- Top Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:20px;">
    <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
        <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--gray-500);">Total Paket Servis</div>
        <div style="font-size:26px;font-weight:900;color:var(--ink);margin-top:4px;">{{ $stats['total'] }}</div>
    </div>
    <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
        <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#16a34a;">Paket Aktif</div>
        <div style="font-size:26px;font-weight:900;color:#166534;margin-top:4px;">{{ $stats['active'] }}</div>
    </div>
    <div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;">
        <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#dc2626;">Paket Nonaktif</div>
        <div style="font-size:26px;font-weight:900;color:#dc2626;margin-top:4px;">{{ $stats['inactive'] }}</div>
    </div>
</div>

{{-- Filter & Add Action Bar --}}
<div style="background:#ffffff;border:2px solid var(--ink);padding:16px 20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <form method="GET" action="{{ route('admin.services.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;flex:1;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama paket atau deskripsi..." class="form-input" style="max-width:260px;font-size:13px;">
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
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    <button type="button" onclick="openAddServiceModal()" style="background:#0f172a;color:#ffffff;border:2px solid #0f172a;padding:10px 18px;font-size:13px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:8px;">
        <i class="fas fa-plus"></i> Tambah Paket Servis
    </button>
</div>

{{-- Table --}}
<div style="background:#ffffff;border:2px solid var(--ink);overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Nama Paket Servis</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Estimasi Durasi</th>
                    <th>Dipakai</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>
                        <div style="font-weight:700;color:var(--ink);">{{ $service->name }}</div>
                        @if($service->description)
                            <div style="font-size:11.5px;color:var(--gray-500);max-width:340px;">{{ Str::limit($service->description, 90) }}</div>
                        @endif
                    </td>
                    <td>
                        <span style="background:var(--surface-tint);border:1px solid var(--line);padding:3px 9px;font-size:11.5px;font-weight:600;border-radius:4px;">
                            {{ $service->category }}
                        </span>
                    </td>
                    <td style="font-weight:800;color:var(--ink);white-space:nowrap;">
                        {{ $service->formatted_price }}
                    </td>
                    <td style="white-space:nowrap;color:var(--gray-700);font-weight:600;">
                        <i class="far fa-clock" style="color:var(--gray-400);"></i> {{ $service->estimated_duration }} menit
                    </td>
                    <td style="font-size:12px;color:var(--gray-600);">
                        {{ $service->bookings_count }}x booking
                    </td>
                    <td>
                        @if($service->is_active)
                            <span style="background:#dcfce7;color:#166534;padding:3px 9px;border-radius:100px;font-size:11px;font-weight:700;">Aktif</span>
                        @else
                            <span style="background:#f3f4f6;color:#6b7280;padding:3px 9px;border-radius:100px;font-size:11px;font-weight:700;">Nonaktif</span>
                        @endif
                    </td>
                    <td style="text-align:right;white-space:nowrap;">
                        <button type="button"
                                onclick='openEditServiceModal(@json($service))'
                                class="btn btn-outline btn-sm"
                                title="Edit Paket Servis">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form method="POST" action="{{ route('admin.services.toggle', $service) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" title="{{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                <i class="fas {{ $service->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display:inline;" onsubmit="return confirm('Hapus paket servis {{ addslashes($service->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fecaca;" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">
                        <i class="fas fa-wrench" style="font-size:32px;margin-bottom:10px;display:block;"></i>
                        Belum ada paket servis terdaftar. Klik "Tambah Paket Servis" untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--gray-200);">
            {{ $services->links() }}
        </div>
    @endif
</div>

{{-- MODAL TAMBAH / EDIT PAKET SERVIS --}}
<div class="svc-modal-overlay" id="serviceModalOverlay" onclick="if(event.target === this) closeServiceModal()">
    <div class="svc-modal-card">
        <div class="svc-modal-header">
            <h3 style="margin:0;font-size:16px;font-weight:900;text-transform:uppercase;" id="serviceModalTitle">
                Tambah Paket Servis
            </h3>
            <button type="button" onclick="closeServiceModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--gray-500);">&times;</button>
        </div>
        <div class="svc-modal-body">
            <form id="serviceModalForm" method="POST" action="{{ route('admin.services.store') }}">
                @csrf
                <input type="hidden" name="_method" id="serviceModalMethod" value="POST">

                <div style="margin-bottom:14px;">
                    <label class="form-label-sm">Nama Paket Servis <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="name" id="svcName" class="form-input" required placeholder="Contoh: Tune Up Mesin Injeksi" style="width:100%;">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                    <div>
                        <label class="form-label-sm">Kategori <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="category" id="svcCategory" class="form-input" required list="serviceCategorySuggestions" placeholder="Contoh: Perawatan Rutin" style="width:100%;">
                        <datalist id="serviceCategorySuggestions">
                            <option value="Perawatan Rutin">
                            <option value="Pengereman">
                            <option value="AC Mobil">
                            <option value="Kaki-kaki">
                            <option value="Kelistrikan">
                            <option value="Inspeksi">
                            <option value="Layanan Darurat">
                        </datalist>
                    </div>
                    <div>
                        <label class="form-label-sm">Estimasi Durasi (Menit) <span style="color:#dc2626;">*</span></label>
                        <input type="number" name="estimated_duration" id="svcDuration" class="form-input" required min="5" max="1440" value="60" placeholder="60" style="width:100%;">
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label-sm">Harga Paket (Rp) <span style="color:#dc2626;">*</span></label>
                    <input type="number" name="price" id="svcPrice" class="form-input" required min="0" step="1000" placeholder="150000" style="width:100%;">
                </div>

                <div style="margin-bottom:18px;">
                    <label class="form-label-sm">Deskripsi Pengerjaan (Opsional)</label>
                    <textarea name="description" id="svcDesc" rows="3" class="form-input" placeholder="Rincian pekerjaan dalam paket servis ini..." style="width:100%;"></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button type="button" onclick="closeServiceModal()" class="btn btn-outline btn-sm">Batal</button>
                    <button type="submit" style="background:#0f172a;color:#fff;border:none;padding:10px 20px;font-weight:700;cursor:pointer;font-size:13px;">
                        <i class="fas fa-save"></i> Simpan Paket Servis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openAddServiceModal() {
    document.getElementById('serviceModalTitle').textContent = 'Tambah Paket Servis';
    document.getElementById('serviceModalForm').action = "{{ route('admin.services.store') }}";
    document.getElementById('serviceModalMethod').value = 'POST';
    document.getElementById('svcName').value = '';
    document.getElementById('svcCategory').value = '';
    document.getElementById('svcDuration').value = '60';
    document.getElementById('svcPrice').value = '';
    document.getElementById('svcDesc').value = '';
    document.getElementById('serviceModalOverlay').classList.add('active');
}

function openEditServiceModal(service) {
    document.getElementById('serviceModalTitle').textContent = 'Edit Paket: ' + service.name;
    document.getElementById('serviceModalForm').action = "{{ url('/admin/services') }}/" + service.id;
    document.getElementById('serviceModalMethod').value = 'PUT';
    document.getElementById('svcName').value = service.name || '';
    document.getElementById('svcCategory').value = service.category || '';
    document.getElementById('svcDuration').value = service.estimated_duration ?? 60;
    document.getElementById('svcPrice').value = parseInt(service.price || 0, 10);
    document.getElementById('svcDesc').value = service.description || '';
    document.getElementById('serviceModalOverlay').classList.add('active');
}

function closeServiceModal() {
    document.getElementById('serviceModalOverlay').classList.remove('active');
}
</script>
@endsection
