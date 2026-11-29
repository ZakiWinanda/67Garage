@extends('layouts.app')

@section('title', 'Koneksi Terputus (Offline) — 67 Garage')

@section('content')
<section style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:clamp(3rem, 6vw, 6rem) 1.5rem;background:var(--bg);">
    <div style="max-width:560px;width:100%;background:#ffffff;border:3px solid var(--ink);padding:clamp(1.75rem, 4vw, 2.5rem);box-shadow:8px 8px 0px 0px var(--accent);text-align:center;">
        
        {{-- Technical Status Pill --}}
        <div style="display:inline-flex;align-items:center;gap:8px;background:#0A0A0A;color:#FACC15;padding:6px 14px;border-radius:2px;font-family:var(--font-sans);font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;margin-bottom:1.5rem;">
            <i class="fas fa-wifi" style="opacity:0.4;"></i>
            <span>STATUS PIT: LUAR JARINGAN (OFFLINE)</span>
        </div>

        <h1 style="font-size:clamp(1.75rem, 4vw, 2.4rem);line-height:1.1;margin-bottom:1rem;color:var(--ink);">
            KONEKSI INTERNET ANDA TERPUTUS.
        </h1>

        <p style="color:var(--ink-secondary);font-size:0.95rem;line-height:1.6;margin-bottom:2rem;">
            Aplikasi 67 Garage tetap aktif di perangkat Anda, namun halaman ini membutuhkan jaringan internet untuk memuat data terbaru dari server bengkel.
        </p>

        {{-- Emergency Phone Box (Always Works Without Data!) --}}
        <div style="background:#FFFBEB;border:2px dashed #D97706;padding:1.25rem;border-radius:4px;margin-bottom:2rem;text-align:left;">
            <div style="font-size:11.5px;font-weight:900;text-transform:uppercase;color:#B45309;letter-spacing:0.05em;margin-bottom:4px;">
                <i class="fas fa-phone-alt"></i> BUTUH MEKANIK DARURAT SEGERA?
            </div>
            <div style="font-size:13px;color:#78350F;margin-bottom:12px;line-height:1.4;">
                Panggilan telepon darurat tetap dapat dilakukan langsung melalui pulsa seluler biasa tanpa koneksi internet data:
            </div>
            <a href="tel:081297306767" class="btn btn-emergency btn-block" style="display:flex;align-items:center;justify-content:center;gap:8px;padding:0.85rem;font-size:14px;">
                <i class="fas fa-phone-volume"></i> Telepon Montir: 0812-9730-6767
            </a>
        </div>

        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <button type="button" onclick="window.location.reload()" class="btn btn-primary" style="padding:0.75rem 1.5rem;font-size:13px;">
                <i class="fas fa-sync-alt"></i> Coba Muat Ulang
            </button>
            <a href="{{ url('/') }}" class="btn btn-outline" style="padding:0.75rem 1.5rem;font-size:13px;">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</section>
@endsection
