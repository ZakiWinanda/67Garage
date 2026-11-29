# Black Box Testing Otomatis (Equivalence Partitioning) — 67 Garage

Folder ini berisi skrip pengujian **Black Box Testing** menggunakan **Python + Selenium** dengan teknik **Equivalence Partitioning** untuk seluruh **16 Use Case** pada laporan Tugas Akhir Anda (Iterasi Pertama & Iterasi Kedua).

## Metode: Equivalence Partitioning
Setiap fitur dengan input pengguna dibagi menjadi dua kelas partisi ekuivalensi:
1. **Valid Partition** — Data uji representatif yang memenuhi syarat/aturan validasi sistem dan harus diterima/disimpan (`PASS`).
2. **Invalid Partition** — Data uji representatif yang melanggar aturan sistem (misal: email duplikat, password < 8 karakter, kolom wajib kosong, berkas non-gambar `.txt`, harga negatif, kode voucher salah/duplikat, atau akses rute tanpa hak akses) dan harus ditolak dengan aman oleh sistem (`PASS`).

## Pemetaan Use Case Laporan
- **Iterasi Pertama (`test_iterasi_1.py`)**: `UC-01` s/d `UC-07`
- **Iterasi Kedua (`test_iterasi_2.py`)**: `UC-08` s/d `UC-16`

## Cara Menjalankan
Pastikan server Laravel (`php artisan serve`) dan MySQL XAMPP berjalan, lalu jalankan:
```powershell
cd selenium_tests
python run_all_tests.py
```
Atau mode *headless* (tanpa membuka jendela Chrome):
```powershell
$env:HEADLESS="1"; python run_all_tests.py
```

Hasil pengujian otomatis tercatat dalam format tabel **Equivalence Partitioning** di file `BLACKBOX_REPORT.md`.
