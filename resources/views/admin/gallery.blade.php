@extends('admin.layout')

@section('title', 'Kelola Galeri Bengkel')
@section('page-title', 'Kelola Galeri Bengkel')

@section('styles')
<style>
    .gallery-admin-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 24px;
        box-shadow: 4px 4px 0px 0px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }
    .gallery-upload-dropzone {
        border: 2px dashed var(--ink-muted);
        padding: 24px 20px;
        text-align: center;
        background: var(--bg);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .gallery-upload-dropzone:hover {
        border-color: var(--accent);
        background: var(--surface-tint);
    }
    .gallery-preview-container {
        display: none;
        margin-top: 14px;
        position: relative;
        overflow: hidden;
        max-height: 260px;
        border: 2px solid var(--ink);
    }
    .gallery-preview-container img {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }
    .gallery-item-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 4px 0px 0px rgba(0,0,0,0.06);
    }
    .gallery-item-card:hover {
        border-color: var(--accent);
    }
    .gallery-item-img {
        width: 100%;
        height: 190px;
        object-fit: cover;
        background: #f1f5f9;
    }
    .category-badge-chip {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
    }
</style>
@endsection

@section('content')

<div style="max-width:1150px;margin:0 auto;">

    {{-- SUB-TAB NAVIGATION: MEDIA & GALERI --}}
    <div style="display:flex;gap:10px;margin-bottom:24px;border-bottom:2px solid var(--ink);flex-wrap:wrap;">
        <a href="{{ route('admin.gallery') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:var(--ink);color:#ffffff;font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-camera"></i> Galeri Pit &amp; Showoff
        </a>
        <a href="{{ route('admin.banners') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-images"></i> Banner Slider Beranda
        </a>
        <a href="{{ route('admin.capabilities') }}"
           style="padding:12px 22px;border:2px solid var(--ink);border-bottom:none;background:#ffffff;color:var(--ink);font-weight:800;font-size:13px;text-transform:uppercase;text-decoration:none;display:inline-flex;align-items:center;gap:8px;margin-bottom:-2px;">
            <i class="fas fa-tools"></i> Foto Kapabilitas Servis
        </a>
    </div>

    {{-- Breadcrumb & Title --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
        <div>
            <h2 style="font-family:var(--font-heading);font-size:24px;font-weight:900;color:var(--gray-900);letter-spacing:0.5px;margin:0 0 6px 0;">
                <i class="fas fa-images" style="color:#f59e0b;"></i> KELOLA GALERI SHOWOFF BENGKEL
            </h2>
            <p style="font-size:13px;color:var(--gray-500);margin:0;">
                Unggah dan kelola foto hasil pengerjaan, servis mesin, fasilitas bengkel, dan unit showoff untuk ditampilkan di beranda website.
            </p>
        </div>
        <div>
            <a href="{{ url('/#galeri') }}" target="_blank" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;font-size:13px;text-decoration:none;">
                <i class="fas fa-eye"></i> Lihat di Beranda Website
            </a>
        </div>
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

    {{-- 1. UPLOAD FORM CARD --}}
    <div class="gallery-admin-card">
        <h3 style="font-family:var(--font-heading);font-size:17px;font-weight:900;color:var(--gray-900);margin:0 0 16px 0;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-plus-circle" style="color:#16a34a;"></i> TAMBAH FOTO SHOWOFF BARU
        </h3>

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" id="adminGalleryUploadForm">
            @csrf

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                {{-- Left: File Upload Dropzone --}}
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;color:var(--gray-700);margin-bottom:6px;">
                        Pilih Foto Bengkel / Hasil Servis <span style="color:#dc2626;">*</span>
                    </label>

                    <div class="gallery-upload-dropzone" onclick="document.getElementById('galleryImageInput').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size:36px;color:#f59e0b;margin-bottom:8px;"></i>
                        <div style="font-size:14px;font-weight:700;color:var(--gray-800);">Klik untuk Memilih Foto</div>
                        <div style="font-size:12px;color:var(--gray-500);margin-top:4px;">Format JPG, PNG, WEBP (Maksimal 5MB)</div>
                    </div>
                    <input type="file" name="image" id="galleryImageInput" accept="image/*" style="display:none;" required onchange="previewGalleryImage(this)">

                    <div class="gallery-preview-container" id="adminPreviewWrap">
                        <img id="adminPreviewImg" src="" alt="Pratinjau Foto">
                        <button type="button" onclick="clearPreview()" style="position:absolute;top:8px;right:8px;background:rgba(0,0,0,0.7);color:#fff;border:none;padding:4px 8px;border-radius:6px;cursor:pointer;font-size:11px;">
                            <i class="fas fa-times"></i> Ganti
                        </button>
                    </div>
                </div>

                {{-- Right: Information (Title, Category, Description) --}}
                <div>
                    <div style="margin-bottom:14px;">
                        <label for="galleryTitle" style="display:block;font-size:13px;font-weight:700;color:var(--gray-700);margin-bottom:6px;">
                            Judul Pengerjaan / Mobil <span style="font-size:11px;font-weight:400;color:var(--gray-500);">(Contoh: Overhaul Mesin Fortuner)</span>
                        </label>
                        <input type="text" name="title" id="galleryTitle" class="form-control" placeholder="Contoh: Restorasi Kaki-Kaki Honda Civic" style="width:100%;padding:10px 14px;border:1px solid var(--gray-300);border-radius:8px;font-size:14px;">
                    </div>

                    <div style="margin-bottom:14px;">
                        <label for="galleryCategory" style="display:block;font-size:13px;font-weight:700;color:var(--gray-700);margin-bottom:6px;">
                            Kategori Showoff
                        </label>
                        <select name="category" id="galleryCategory" style="width:100%;padding:10px 14px;border:1px solid var(--gray-300);border-radius:8px;font-size:14px;background:#fff;">
                            <option value="Servis Mesin">🔧 Servis Mesin & Overhaul</option>
                            <option value="Kaki-Kaki & Ban">🏎️ Kaki-Kaki & Understeel</option>
                            <option value="AC & Kelistrikan">❄️ AC & Sistem Kelistrikan</option>
                            <option value="Showoff & Modifikasi" selected>✨ Showoff & Modifikasi</option>
                            <option value="Fasilitas Bengkel">🏢 Fasilitas & Area Kerja Bengkel</option>
                        </select>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label for="galleryDescription" style="display:block;font-size:13px;font-weight:700;color:var(--gray-700);margin-bottom:6px;">
                            Keterangan Tambahan <span style="font-size:11px;font-weight:400;color:var(--gray-500);">(Opsional)</span>
                        </label>
                        <textarea name="description" id="galleryDescription" rows="2" class="form-control" placeholder="Penjelasan singkat mengenai pengerjaan yang dilakukan..." style="width:100%;padding:10px 14px;border:1px solid var(--gray-300);border-radius:8px;font-size:13px;"></textarea>
                    </div>

                    <button type="submit" class="btn-primary" style="width:100%;padding:12px;font-size:14px;font-weight:800;border:none;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="fas fa-cloud-upload-alt"></i> Unggah Sekarang ke Galeri
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- 2. EXISTING GALLERY LIST --}}
    <div class="gallery-admin-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
            <h3 style="font-family:var(--font-heading);font-size:17px;font-weight:900;color:var(--gray-900);margin:0;">
                <i class="fas fa-photo-video" style="color:#2563eb;"></i> DAFTAR FOTO AKTIF ({{ $galleries->total() }} FOTO)
            </h3>
            <span style="font-size:12px;color:var(--gray-500);">Foto langsung tayang secara real-time di halaman depan</span>
        </div>

        @if($galleries->count() > 0)
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:16px;">
                @foreach($galleries as $item)
                    <div class="gallery-item-card">
                        <div style="position:relative;">
                            <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="gallery-item-img">
                            <div style="position:absolute;top:8px;left:8px;">
                                <span class="category-badge-chip">{{ $item->category }}</span>
                            </div>
                        </div>

                        <div style="padding:12px 14px;display:flex;flex-direction:column;flex:1;">
                            <h4 style="font-size:14px;font-weight:700;color:var(--gray-900);margin:0 0 4px 0;line-height:1.3;">
                                {{ $item->title }}
                            </h4>
                            @if($item->description)
                                <p style="font-size:12px;color:var(--gray-500);margin:0 0 10px 0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                    {{ $item->description }}
                                </p>
                            @else
                                <div style="margin-bottom:10px;"></div>
                            @endif

                            <div style="margin-top:auto;display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--gray-100);padding-top:10px;">
                                <span style="font-size:11px;color:var(--gray-400);">
                                    <i class="fas fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}
                                </span>

                                <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini dari galeri?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:5px 10px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:24px;">
                {{ $galleries->links() }}
            </div>
        @else
            <div style="text-align:center;padding:48px 20px;background:#f8fafc;border-radius:12px;border:1px dashed #cbd5e1;">
                <i class="fas fa-images" style="font-size:42px;color:#94a3b8;margin-bottom:12px;"></i>
                <h4 style="font-size:16px;font-weight:700;color:var(--gray-800);margin:0 0 6px 0;">Belum Ada Foto di Galeri</h4>
                <p style="font-size:13px;color:var(--gray-500);margin:0;">Gunakan formulir di atas untuk mengunggah foto showoff bengkel perdana Anda.</p>
            </div>
        @endif
    </div>

</div>

@endsection

@section('scripts')
<script>
    function previewGalleryImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('adminPreviewImg').src = e.target.result;
                document.getElementById('adminPreviewWrap').style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearPreview() {
        document.getElementById('galleryImageInput').value = '';
        document.getElementById('adminPreviewWrap').style.display = 'none';
        document.getElementById('adminPreviewImg').src = '';
    }
</script>
@endsection
