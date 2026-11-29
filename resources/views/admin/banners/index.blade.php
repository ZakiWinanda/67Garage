@extends('admin.layout')

@section('title', 'Kelola Banner Slider Beranda')
@section('page-title', 'BANNER SLIDER BERANDA')

@section('content')

<div style="max-width:1100px;margin:0 auto;">

    {{-- SUB-TAB NAVIGATION: MEDIA & GALERI --}}
    <div style="display:flex;gap:10px;margin-bottom:24px;border-bottom:2px solid var(--ink);flex-wrap:wrap;">
        <a href="{{ route('admin.gallery') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-camera"></i> Galeri Pit &amp; Showoff
        </a>
        <a href="{{ route('admin.banners') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:var(--ink);color:#ffffff;font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-images"></i> Banner Slider Beranda
        </a>
        <a href="{{ route('admin.capabilities') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-tools"></i> Foto Kapabilitas Servis
        </a>
    </div>

    {{-- Breadcrumb & Info --}}
    <div style="margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;">
        <div>
            <div style="font-size:var(--text-xs);font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">
                <a href="{{ route('admin.dashboard') }}" style="color:var(--ink-muted);">Dashboard</a> / Banner Slider
            </div>
            <p style="margin:0;font-size:var(--text-sm);color:var(--ink-secondary);">
                Kelola foto banner bergerak di bagian atas beranda. Anda bisa menambahkan 1, 2, 3 atau lebih foto sesuai kebutuhan.
            </p>
        </div>
        <div style="display:flex;gap:0.75rem;">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
            <a href="#uploadCard" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Banner Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="padding:1rem 1.25rem;background:#FEFCE8;border:2px solid var(--accent);color:var(--ink);font-weight:700;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.75rem;">
            <i class="fas fa-check-circle" style="color:var(--ink);"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div style="padding:1rem 1.25rem;background:#FEF2F2;border:2px solid var(--accent-red);color:var(--accent-red);font-weight:700;margin-bottom:1.5rem;">
            @foreach($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Active Banners Status Bar --}}
    <div style="background:#FFFFFF;border:2px solid var(--ink);padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;box-shadow:4px 4px 0px 0px var(--accent);">
        <div style="display:flex;align-items:center;gap:1.5rem;">
            <div>
                <span style="font-size:0.75rem;font-weight:700;color:var(--ink-muted);text-transform:uppercase;display:block;">TOTAL FOTO BANNER</span>
                <span style="font-size:1.5rem;font-weight:900;font-family:var(--font-sans);" class="tabular">{{ $banners->count() }} FOTO</span>
            </div>
            <div style="height:32px;width:1px;background:var(--line);"></div>
            <div>
                <span style="font-size:0.75rem;font-weight:700;color:var(--ink-muted);text-transform:uppercase;display:block;">STATUS ANIMASI SLIDER</span>
                <span style="font-size:0.9rem;font-weight:800;color:{{ $banners->where('is_active', true)->count() > 1 ? 'var(--accent-green)' : 'var(--ink)' }};">
                    @if($banners->where('is_active', true)->count() > 1)
                        <i class="fas fa-play-circle"></i> SLIDER OTOMATIS AKTIF ({{ $banners->where('is_active', true)->count() }} FOTO BERGERAK)
                    @elseif($banners->where('is_active', true)->count() === 1)
                        <i class="fas fa-image"></i> 1 FOTO DIAM (STATIS)
                    @else
                        <i class="fas fa-exclamation-triangle" style="color:var(--accent-red);"></i> BELUM ADA FOTO AKTIF (MENGGUNAKAN DEFAULT)
                    @endif
                </span>
            </div>
        </div>
    </div>

    {{-- Grid of Existing Banners --}}
    <div style="margin-bottom:2.5rem;">
        <h3 style="font-family:var(--font-sans);font-weight:900;font-stretch:75%;font-size:1.15rem;text-transform:uppercase;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
            <i class="fas fa-images" style="color:var(--accent);"></i> DAFTAR FOTO BANNER ({{ $banners->count() }})
        </h3>

        @if($banners->isEmpty())
            <div style="background:#FFFFFF;border:2px dashed var(--ink);padding:3rem 2rem;text-align:center;color:var(--ink-muted);">
                <i class="fas fa-images fa-3x" style="margin-bottom:1rem;color:var(--ink-muted);"></i>
                <p style="font-weight:700;margin-bottom:1rem;">Belum ada foto banner yang diunggah.</p>
                <a href="#uploadCard" class="btn btn-primary btn-sm">Unggah Banner Pertama</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(320px, 1fr));gap:20px;">
                @foreach($banners as $index => $banner)
                <div style="background:#FFFFFF;border:2px solid var(--ink);box-shadow:5px 5px 0px 0px {{ $banner->is_active ? 'var(--accent)' : 'var(--line)' }};display:flex;flex-direction:column;overflow:hidden;">
                    
                    {{-- Banner Image Preview --}}
                    <div style="position:relative;height:190px;background:#0A0A0A;overflow:hidden;border-bottom:2px solid var(--ink);">
                        <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title }}" style="width:100%;height:100%;object-fit:cover;">
                        <span style="position:absolute;top:10px;left:10px;background:#0A0A0A;color:#FFFFFF;padding:0.2rem 0.5rem;font-size:0.7rem;font-weight:800;border:1px solid #FFFFFF;">
                            SLIDE #{{ $index + 1 }}
                        </span>
                        <span style="position:absolute;top:10px;right:10px;background:{{ $banner->is_active ? 'var(--accent)' : 'var(--bg-subtle)' }};color:var(--ink);padding:0.2rem 0.5rem;font-size:0.7rem;font-weight:800;border:1px solid var(--ink);">
                            {{ $banner->is_active ? 'TAMPIL DI SLIDER' : 'NONAKTIF' }}
                        </span>
                    </div>

                    {{-- Banner Details & Actions --}}
                    <div style="padding:1rem;display:flex;flex-direction:column;gap:0.75rem;flex:1;justify-content:space-between;">
                        <div>
                            <div style="font-weight:800;font-size:0.95rem;color:var(--ink);margin-bottom:0.25rem;">
                                {{ $banner->title ?: 'Banner 67 Garage #' . ($index + 1) }}
                            </div>
                            <div style="font-size:0.7rem;color:var(--ink-muted);word-break:break-all;">
                                {{ $banner->image_path }}
                            </div>
                        </div>

                        <div style="display:flex;gap:0.5rem;align-items:center;border-top:1px solid var(--line);padding-top:0.75rem;">
                            {{-- Toggle Active --}}
                            <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST" style="margin:0;flex:1;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm btn-block" style="justify-content:center;font-size:0.75rem;">
                                    <i class="fas {{ $banner->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    {{ $banner->is_active ? 'Sembunyikan' : 'Aktifkan' }}
                                </button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus foto banner ini dari carousel?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline btn-sm" style="color:var(--accent-red);border-color:var(--accent-red);padding:0.45rem 0.75rem;" title="Hapus Banner">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Upload Form Card --}}
    <div id="uploadCard" style="background:#FFFFFF;border:2px solid var(--ink);box-shadow:6px 6px 0px 0px var(--ink);max-width:720px;">
        <div style="padding:1.25rem;border-bottom:2px solid var(--ink);background:var(--bg-subtle);display:flex;align-items:center;gap:0.75rem;">
            <i class="fas fa-cloud-upload-alt fa-lg" style="color:var(--ink);"></i>
            <div>
                <span style="font-weight:900;font-stretch:75%;font-size:1.05rem;text-transform:uppercase;color:var(--ink);">
                    TAMBAH FOTO BANNER BARU
                </span>
                <span style="display:block;font-size:var(--text-xs);color:var(--ink-secondary);">
                    Tambahkan 1, 2, 3 foto atau lebih untuk membuat slider beranda berganti otomatis.
                </span>
            </div>
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" style="padding:1.5rem;">
            @csrf

            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:var(--text-xs);font-weight:800;text-transform:uppercase;margin-bottom:0.5rem;color:var(--ink);">
                    JUDUL / KETERANGAN BANNER (OPSIONAL)
                </label>
                <input type="text" name="title" class="form-input" placeholder="Contoh: Fasilitas Pit Stop & Lift Hidrolik Modern">
            </div>

            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:var(--text-xs);font-weight:800;text-transform:uppercase;margin-bottom:0.5rem;color:var(--ink);">
                    PILIH FILE FOTO BANNER <span style="color:var(--accent-red);">*</span>
                </label>
                <input type="file" name="image" class="form-input" accept="image/*" required onchange="previewBannerUpload(this)">
            </div>

            {{-- Live Upload Preview --}}
            <div id="bannerUploadPreviewBox" style="display:none;margin-bottom:1.5rem;">
                <div style="font-size:var(--text-xs);font-weight:700;color:var(--ink-secondary);text-transform:uppercase;margin-bottom:0.4rem;">
                    Pratinjau Foto Banner:
                </div>
                <div style="position:relative;width:100%;height:220px;background:#0A0A0A;border:2px dashed var(--ink);overflow:hidden;">
                    <img id="bannerUploadPreviewImg" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>

            <div style="background:var(--bg-subtle);border-left:4px solid var(--accent);padding:0.875rem 1rem;margin-bottom:1.5rem;font-size:var(--text-xs);color:var(--ink);">
                <strong>Saran Format:</strong> Gunakan foto mendatar (rasio 16:9 atau 21:9) dengan resolusi minimal 1920 &times; 800 piksel agar tampak sinematik dan tajam.
            </div>

            <button type="submit" class="btn btn-primary" style="font-size:var(--text-sm);padding:0.75rem 1.5rem;">
                <i class="fas fa-check"></i> UNGGAH & MASUKKAN KE SLIDER
            </button>
        </form>
    </div>

</div>

@endsection

@section('scripts')
<script>
function previewBannerUpload(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('bannerUploadPreviewImg').src = e.target.result;
            document.getElementById('bannerUploadPreviewBox').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
