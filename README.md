# Sistem Beasiswa MDTA Al-Hijrah

Aplikasi web manajemen beasiswa menggunakan metode **AHP (Analytical Hierarchy Process)** dan **SAW (Simple Additive Weighting)** untuk MDTA Al-Hijrah.

## Fitur Utama

### 1. Manajemen Data Master
- **Siswa**: Kelola data siswa MDTA
- **Kriteria**: Kelola kriteria penilaian beasiswa
  - Nilai Rapor (Benefit)
  - Penghasilan Orang Tua (Cost)
  - Jumlah Tanggungan (Benefit)
  - Kehadiran (Benefit)
- **Periode**: Kelola periode pendaftaran beasiswa

### 2. Manajemen Pendaftaran
- Pendaftaran beasiswa per periode
- Penilaian berdasarkan kriteria
- Status persetujuan

### 3. Metode AHP (Analytical Hierarchy Process)
- Perbandingan berpasangan kriteria
- Perhitungan bobot kriteria otomatis
- Consistency Ratio check
- Ranking berdasarkan bobot AHP

### 4. Metode SAW (Simple Additive Weighting)
- Normalisasi matriks keputusan
- Support kriteria benefit dan cost
- Perhitungan nilai preferensi
- Ranking berdasarkan metode SAW

## Teknologi

- **Framework**: Laravel 10
- **Database**: MySQL/PostgreSQL/SQLite
- **Frontend**: Blade Templates + Tailwind CSS
- **PHP**: ^8.1

## Instalasi

### 1. Clone atau Extract Project

```bash
cd beasiswa-mdta-alhijrah
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beasiswa_mdta
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate
```

### 6. (Opsional) Seed Data Contoh

Buat seeder untuk data contoh jika diperlukan.

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Troubleshooting

Jika mengalami error saat migrasi atau menjalankan aplikasi, lihat file `TROUBLESHOOTING.md` untuk solusi lengkap.

**Error Umum:**
- Database connection error → Cek konfigurasi `.env`
- Migration error → Jalankan `php artisan migrate:fresh --seed`
- Class not found → Jalankan `composer dump-autoload`

## Struktur Database

### Tables

1. **students** - Data siswa
2. **criteria** - Kriteria penilaian
3. **periods** - Periode beasiswa
4. **applications** - Pendaftaran beasiswa
5. **assessments** - Penilaian per kriteria
6. **ahp_comparisons** - Perbandingan berpasangan AHP
7. **results** - Hasil perhitungan ranking

## Cara Penggunaan

### ⚠️ PENTING: Panduan Input Data

**Sebelum melakukan penilaian, WAJIB baca:** `PANDUAN_INPUT.md`

**Kesalahan Umum:**
- ❌ Input penghasilan: 2500000 (SALAH!)
- ✅ Input penghasilan: 2.5 (BENAR - dalam juta rupiah)

### 1. Setup Kriteria
1. Buka menu **Kriteria**
2. Tambah kriteria penilaian (contoh: Nilai Akademik, Prestasi, Ekonomi Keluarga)
3. Tentukan tipe kriteria (Benefit/Cost)

### 2. Perbandingan AHP
1. Buka menu **AHP** > **Perbandingan**
2. Isi nilai perbandingan berpasangan (skala 1-9)
3. Klik **Hitung Bobot Kriteria**
4. Sistem akan menghitung bobot dan Consistency Ratio

### 3. Input Data Siswa
1. Buka menu **Siswa**
2. Tambah data siswa yang akan mendaftar

### 4. Buat Periode Beasiswa
1. Buka menu **Periode**
2. Buat periode baru dengan kuota dan tanggal

### 5. Pendaftaran & Penilaian
1. Buka menu **Pendaftaran**
2. Daftarkan siswa ke periode tertentu
3. Klik **Penilaian** untuk input nilai per kriteria

### 6. Hitung Ranking
1. **Metode AHP**: Buka menu **AHP** > **Ranking**
2. **Metode SAW**: Buka menu **SAW** > **Ranking**
3. Pilih periode dan klik **Hitung Ranking**

## Kriteria Penilaian

Sistem menggunakan 4 kriteria utama:

1. **Nilai Rapor (30%)** - Benefit
   - Rata-rata nilai rapor semester terakhir (0-100)

2. **Penghasilan Orang Tua (40%)** - Cost
   - Penghasilan per bulan dalam jutaan rupiah
   - Semakin rendah semakin prioritas

3. **Jumlah Tanggungan (20%)** - Benefit
   - Jumlah anak dalam keluarga
   - Semakin banyak semakin prioritas

4. **Kehadiran (10%)** - Benefit
   - Persentase kehadiran siswa (0-100%)

Detail lengkap ada di file `KRITERIA_BEASISWA.md`

## Metode Perhitungan

### AHP (Analytical Hierarchy Process)

1. **Perbandingan Berpasangan**: Bandingkan setiap pasangan kriteria
2. **Normalisasi Matriks**: Bagi setiap elemen dengan jumlah kolom
3. **Hitung Bobot**: Rata-rata baris matriks ternormalisasi
4. **Consistency Check**: Hitung CR (harus < 0.1)
5. **Ranking**: Skor = Σ(nilai × bobot)

### SAW (Simple Additive Weighting)

1. **Normalisasi**:
   - Benefit: rij = xij / max(xij)
   - Cost: rij = min(xij) / xij
2. **Nilai Preferensi**: Vi = Σ(wj × rij)
3. **Ranking**: Urutkan berdasarkan nilai preferensi tertinggi

## Skala Perbandingan Saaty (AHP)

| Nilai | Keterangan |
|-------|------------|
| 1 | Sama penting |
| 3 | Sedikit lebih penting |
| 5 | Lebih penting |
| 7 | Sangat lebih penting |
| 9 | Mutlak lebih penting |
| 2,4,6,8 | Nilai antara |

## Lisensi

Aplikasi ini dibuat untuk MDTA Al-Hijrah.

## Kontak

Untuk pertanyaan atau dukungan, silakan hubungi administrator MDTA Al-Hijrah.
