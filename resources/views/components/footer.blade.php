<footer class="site-footer" id="mainFooter">
    <div class="container">
        {{-- Upper Grid --}}
        <div class="footer-top-grid">
            {{-- Col 1: Invitation --}}
            <div class="footer-invitation">
                <h2>PERJALANAN ANDA TERJAGA DENGAN AMAN.</h2>
                <p style="color: #A39E93; max-width: 40ch; margin-bottom: 2rem; font-size: var(--text-base);">
                    Simpan nomor darurat kami di ponsel Anda. Kapan pun mesin mendadak mogok atau butuh servis berkala, kami siap melayani.
                </p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('booking.emergency') }}" class="btn btn-emergency">
                        Kontak Darurat 24 Jam
                    </a>
                    <a href="{{ route('booking.create') }}" class="btn btn-footer-schedule">
                        Jadwal Servis Pit
                    </a>
                </div>
            </div>

            {{-- Col 2: Spesifikasi Layanan --}}
            <div class="footer-links-col">
                <h4>DIVISI PENANGANAN</h4>
                <ul class="footer-links-list">
                    <li><a href="{{ url('/#layanan') }}">Panggilan Montir & Derek Darurat</a></li>
                    <li><a href="{{ url('/#layanan') }}">Diagnostik Komputer & Scanner ECU</a></li>
                    <li><a href="{{ url('/#layanan') }}">Tune Up Mesin & Gurah Injeksi</a></li>
                    <li><a href="{{ url('/#layanan') }}">Kaki-kaki, Suspensi & Rem ABS</a></li>
                    <li><a href="{{ url('/#layanan') }}">Penggantian Aki & Kelistrikan</a></li>
                </ul>
            </div>

            {{-- Col 3: Akses Cepat & Bengkel --}}
            <div class="footer-links-col">
                <h4>TITIK WORKSHOP</h4>
                <div style="font-size: var(--text-sm); color: #A39E93; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div>Jl. Jemursari XIX E No.16, Wonocolo, Surabaya</div>
                    <div>WhatsApp: 0812-9730-6767</div>
                    <div>Buka: Senin – Sabtu (08.00 – 17.00)</div>
                    <div style="color: var(--accent);">Layanan Darurat Jalan: Siaga 24 Jam</div>
                </div>
            </div>
        </div>

        {{-- Social Icons (WA & IG) --}}
        <div class="footer-social-icons">
            <a href="https://wa.me/6281297306767" target="_blank" rel="noopener noreferrer" class="footer-social-icon" title="WhatsApp 67 Garage" aria-label="WhatsApp">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.42 0-2.82-.37-4.06-1.08l-.29-.17-3.12.82.83-3.04-.19-.3a8.163 8.163 0 0 1-1.25-4.46c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.74-.66-1.24-1.48-1.39-1.73-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.49-.4-.42-.56-.43h-.47c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.71 4.3 3.8.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.1-.23-.17-.48-.29z"/>
                </svg>
            </a>
            <a href="https://www.instagram.com/67garagesurabaya?cplk=MXJqYWRhdnhqbGFyNw==" target="_blank" rel="noopener noreferrer" class="footer-social-icon" title="Instagram @67garagesurabaya" aria-label="Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
            </a>
        </div>

        {{-- Legal / Credits Row --}}
        <div class="footer-credits-row">
            <span>&copy; {{ date('Y') }} 67 GARAGE. INDEPENDENT WORKSHOP & ROADSIDE SERVICE.</span>
            <span>SURABAYA, JAWA TIMUR</span>
        </div>
    </div>

    {{-- The Monumental Cropped Wordmark (taste-skill signature) --}}
    <div class="footer-monument-wrap">
        <div class="footer-monument-wordmark">
            67 GARAGE
        </div>
    </div>
</footer>
