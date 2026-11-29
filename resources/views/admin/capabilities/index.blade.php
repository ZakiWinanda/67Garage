@extends('admin.layout')

@section('title', 'Kelola Foto Kapabilitas & Spesifikasi')
@section('page-title', 'FOTO KAPABILITAS & SPESIFIKASI')

@section('content')

<div style="max-width:1180px;margin:0 auto;">

    {{-- SUB-TAB NAVIGATION: MEDIA & GALERI --}}
    <div style="display:flex;gap:10px;margin-bottom:24px;border-bottom:2px solid var(--ink);flex-wrap:wrap;">
        <a href="{{ route('admin.gallery') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-camera"></i> Galeri Pit &amp; Showoff
        </a>
        <a href="{{ route('admin.banners') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-images"></i> Banner Slider Beranda
        </a>
        <a href="{{ route('admin.capabilities') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:var(--ink);color:#ffffff;font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-tools"></i> Foto Kapabilitas Servis
        </a>
    </div>

    {{-- Breadcrumb & Info --}}
    <div style="margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;">
        <div>
            <div style="font-size:var(--text-xs);font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">
                <a href="{{ route('admin.dashboard') }}" style="color:var(--ink-muted);">Dashboard</a> / Foto Kapabilitas
            </div>
            <p style="margin:0;font-size:var(--text-sm);color:var(--ink-secondary);">
                Kelola foto ilustrasi untuk 3 lembar layanan pada seksi <strong>"KAPABILITAS & SPESIFIKASI PENANGANAN"</strong> di halaman beranda.
            </p>
        </div>
        <div style="display:flex;gap:0.75rem;">
            <a href="{{ url('/#layanan') }}" target="_blank" class="btn btn-outline btn-sm">
                <i class="fas fa-external-link-alt"></i> Lihat di Beranda
            </a>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div style="padding:1rem 1.25rem;background:#FEFCE8;border:2px solid var(--accent);color:var(--ink);font-weight:700;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.75rem;box-shadow:3px 3px 0px 0px var(--ink);">
            <i class="fas fa-check-circle" style="color:var(--ink);font-size:1.2rem;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div style="padding:1rem 1.25rem;background:#FEF2F2;border:2px solid var(--accent-red);color:var(--accent-red);font-weight:700;margin-bottom:1.5rem;box-shadow:3px 3px 0px 0px var(--accent-red);">
            @foreach($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Info Card --}}
    <div style="background:#FFFFFF;border:2px solid var(--ink);padding:1rem 1.25rem;margin-bottom:2rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;box-shadow:4px 4px 0px 0px var(--accent);">
        <div style="display:flex;align-items:center;gap:1rem;">
            <div style="width:42px;height:42px;background:var(--accent);border:2px solid var(--ink);display:flex;align-items:center;justify-content:center;font-size:1.25rem;">
                <i class="fas fa-camera"></i>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:800;color:var(--ink-muted);letter-spacing:0.05em;text-transform:uppercase;">TOTAL 3 SHEET LAYANAN UTAMA</div>
                <div style="font-size:1.05rem;font-weight:900;color:var(--ink);">Ganti foto tiap sheet sesuai peralatan atau dokumentasi bengkel Anda</div>
            </div>
        </div>
        <div style="font-size:0.8rem;color:var(--ink-secondary);background:#F3F4F6;padding:0.4rem 0.75rem;border:1px solid var(--line);font-weight:600;">
            Format disarankan: Landscape 4:3 / 16:9 &bull; Max 8MB
        </div>
    </div>

    {{-- Grid of 3 Capability Cards --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(340px, 1fr));gap:1.75rem;">
        @foreach($capabilities as $sheet => $item)
            <div style="background:#FFFFFF;border:2px solid var(--ink);box-shadow:5px 5px 0px 0px var(--ink);display:flex;flex-direction:column;position:relative;">
                
                {{-- Card Header --}}
                <div style="padding:1rem 1.25rem;background:#F9FAFB;border-bottom:2px solid var(--ink);display:flex;justify-content:space-between;align-items:center;">
                    <div style="display:flex;align-items:center;gap:0.6rem;">
                        <span style="font-family:var(--font-mono, monospace);font-weight:900;background:var(--ink);color:#FFF;padding:2px 8px;font-size:0.85rem;border-radius:2px;">
                            SHEET {{ $item['sheet_code'] }}
                        </span>
                        <span style="font-size:0.75rem;font-weight:800;background:var(--accent);color:var(--ink);padding:2px 8px;border:1px solid var(--ink);text-transform:uppercase;">
                            {{ $item['badge'] }}
                        </span>
                    </div>

                    @if($item['is_custom'])
                        <span style="font-size:0.7rem;font-weight:800;background:#DCFCE7;color:#166534;border:1px solid #166534;padding:2px 6px;display:inline-flex;align-items:center;gap:4px;">
                            <i class="fas fa-check"></i> FOTO KUSTOM
                        </span>
                    @else
                        <span style="font-size:0.7rem;font-weight:800;background:#F3F4F6;color:var(--ink-secondary);border:1px solid var(--line);padding:2px 6px;">
                            BAWAAN (DEFAULT)
                        </span>
                    @endif
                </div>

                {{-- Card Body: Info --}}
                <div style="padding:1.25rem 1.25rem 0.75rem;">
                    <h3 style="margin:0 0 0.5rem;font-size:1rem;font-weight:900;color:var(--ink);line-height:1.3;font-family:var(--font-sans);">
                        {{ $item['title'] }}
                    </h3>
                    <p style="margin:0;font-size:0.8rem;color:var(--ink-secondary);line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        {{ $item['desc'] }}
                    </p>
                </div>

                {{-- Photo Preview Box --}}
                <div style="padding:0.75rem 1.25rem;">
                    <div style="font-size:0.72rem;font-weight:800;color:var(--ink-muted);text-transform:uppercase;margin-bottom:0.4rem;display:flex;justify-content:space-between;">
                        <span>FOTO SAAT INI (TAMPIL DI WEB)</span>
                        <span style="font-family:var(--font-mono, monospace);font-size:0.7rem;">{{ basename($item['current_image']) }}</span>
                    </div>

                    <div style="position:relative;width:100%;height:200px;background:#111;border:2px solid var(--ink);overflow:hidden;">
                        <img id="previewImage_{{ $sheet }}" 
                             src="{{ asset($item['current_image']) }}" 
                             alt="{{ $item['title'] }}" 
                             style="width:100%;height:100%;object-fit:cover;display:block;">
                        
                        <div id="newBadge_{{ $sheet }}" style="display:none;position:absolute;top:8px;right:8px;background:var(--accent);color:var(--ink);font-size:0.7rem;font-weight:900;padding:2px 8px;border:1px solid var(--ink);box-shadow:2px 2px 0px 0px #000;">
                            PRATINJAU FOTO BARU
                        </div>
                    </div>
                </div>

                {{-- Upload & Action Form --}}
                <div style="padding:1rem 1.25rem 1.25rem;margin-top:auto;border-top:1px dashed var(--line);background:#FAFAFA;">
                    <form action="{{ route('admin.capabilities.update', $sheet) }}" method="POST" enctype="multipart/form-data" id="formCap_{{ $sheet }}">
                        @csrf

                        <div style="margin-bottom:0.75rem;">
                            <label for="fileInput_{{ $sheet }}" style="display:block;font-size:0.75rem;font-weight:800;color:var(--ink);margin-bottom:0.35rem;">
                                PILIH FOTO PENGGANTI:
                            </label>
                            <input type="file" 
                                   name="image" 
                                   id="fileInput_{{ $sheet }}" 
                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" 
                                   required
                                   onchange="previewCapabilityFile(event, {{ $sheet }})"
                                   style="width:100%;font-size:0.8rem;padding:0.4rem;border:1px solid var(--ink);background:#FFF;">
                        </div>

                        <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
                            <button type="submit" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;" id="btnSubmit_{{ $sheet }}">
                                <i class="fas fa-save"></i> Simpan Foto
                            </button>
                        </div>
                    </form>

                    {{-- Reset Button if Custom --}}
                    @if($item['is_custom'])
                        <form action="{{ route('admin.capabilities.reset', $sheet) }}" method="POST" onsubmit="return confirm('Kembalikan foto {{ $item['title'] }} ke foto bawaan (default)?');" style="margin-top:0.6rem;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;color:var(--accent-red);border-color:var(--accent-red);background:transparent;">
                                <i class="fas fa-undo"></i> Kembalikan ke Foto Default
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

</div>

<script>
function previewCapabilityFile(event, sheet) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Cek ukuran file max 8MB
        if (file.size > 8 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal adalah 8 MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImage_' + sheet);
            const badge = document.getElementById('newBadge_' + sheet);
            if (previewImg) {
                previewImg.src = e.target.result;
            }
            if (badge) {
                badge.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

@endsection
