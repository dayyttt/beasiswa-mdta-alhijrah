# Quick Start Guide - Sistem Beasiswa MDTA Al-Hijrah

Panduan cepat untuk memulai menggunakan sistem beasiswa.

## 🚀 Instalasi Cepat

```bash
# 1. Masuk ke folder project
cd beasiswa-mdta-alhijrah

# 2. Install dependencies
composer install

# 3. Setup environment
copy .env.example .env

# 4. Generate key
php artisan key:generate

# 5. Setup database di .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 6. Migrasi database
php artisan migrate

# 7. Isi data kriteria awal
php artisan db:seed

# 8. Jalankan aplikasi
php artisan serve
```

Buka browser: **http://localhost:8000**

## 📋 Workflow Penggunaan

### Step 1: Setup Kriteria (Sudah Otomatis)
Setelah `php artisan db:seed`, kriteria sudah terisi:
- ✅ Nilai Rapor (30%)
- ✅ Penghasilan Orang Tua (40%)
- ✅ Jumlah Tanggungan (20%)
- ✅ Kehadiran (10%)

### Step 2: Setup Bobot AHP
1. Buka menu **AHP > Perbandingan**
2. Isi nilai perbandingan (gunakan contoh di bawah atau sesuaikan)
3. Klik **Simpan Perbandingan**
4. Klik **Hitung Bobot Kriteria**
5. Pastikan CR < 0.1 (konsisten)

**Contoh Perbandingan Berpasangan:**
```
Nilai Rapor vs Penghasilan: 0.5 (Penghasilan lebih penting)
Nilai Rapor vs Tanggungan: 2 (Nilai sedikit lebih penting)
Nilai Rapor vs Kehadiran: 4 (Nilai lebih penting)

Penghasilan vs Tanggungan: 3 (Penghasilan lebih penting)
Penghasilan vs Kehadiran: 5 (Penghasilan jauh lebih penting)

Tanggungan vs Kehadiran: 3 (Tanggungan lebih penting)
```

### Step 3: Input Data Siswa
1. Buka menu **Siswa**
2. Klik **+ Tambah Siswa**
3. Isi data:
   - NIS: 2024001
   - Nama: Ahmad Fauzi
   - Jenis Kelamin: Laki-laki
   - Kelas: Kelas 5
   - (Data lainnya opsional)
4. Klik **Simpan**
5. Ulangi untuk siswa lain

### Step 4: Buat Periode Beasiswa
1. Buka menu **Periode**
2. Klik **+ Tambah Periode**
3. Isi data:
   - Nama: Beasiswa Semester Genap 2025/2026
   - Tahun: 2026
   - Tanggal Mulai: 01/01/2026
   - Tanggal Selesai: 28/02/2026
   - Kuota: 5
   - Status: Open
4. Klik **Simpan**

### Step 5: Daftarkan Siswa
1. Buka menu **Pendaftaran**
2. Klik **+ Tambah Pendaftaran**
3. Pilih periode dan siswa
4. Klik **Simpan**
5. Ulangi untuk siswa lain

### Step 6: Lakukan Penilaian
1. Di menu **Pendaftaran**, klik **Nilai** pada siswa
2. Isi nilai untuk setiap kriteria:

**Contoh Penilaian Siswa 1:**
```
Nilai Rapor: 88.0
Penghasilan Orang Tua: 1.8 (Rp 1.800.000)
Jumlah Tanggungan: 5 (5 anak)
Kehadiran: 90.0 (90%)
```

**Contoh Penilaian Siswa 2:**
```
Nilai Rapor: 92.0
Penghasilan Orang Tua: 3.5 (Rp 3.500.000)
Jumlah Tanggungan: 2 (2 anak)
Kehadiran: 96.0 (96%)
```

3. Klik **Simpan Penilaian**
4. Ulangi untuk semua siswa

### Step 7: Hitung Ranking
1. **Metode AHP:**
   - Buka menu **AHP > Ranking**
   - Pilih periode
   - Klik **Hitung Ranking**
   - Lihat hasil ranking

2. **Metode SAW:**
   - Buka menu **SAW > Ranking**
   - Pilih periode
   - Klik **Hitung Ranking**
   - Lihat hasil ranking

## 📊 Contoh Data Lengkap

### 3 Siswa dengan Profil Berbeda

**Siswa 1: Ahmad (Ekonomi Lemah, Tanggungan Banyak)**
```
NIS: 2024001
Nama: Ahmad Fauzi
Kelas: Kelas 5

Penilaian:
- Nilai Rapor: 88.0
- Penghasilan: 1.8 juta (rendah)
- Tanggungan: 5 anak (banyak)
- Kehadiran: 90.0%

Prediksi: PRIORITAS TINGGI (ekonomi lemah + tanggungan banyak)
```

**Siswa 2: Fatimah (Prestasi Tinggi, Ekonomi Mampu)**
```
NIS: 2024002
Nama: Fatimah Azzahra
Kelas: Kelas 6

Penilaian:
- Nilai Rapor: 92.0 (tertinggi)
- Penghasilan: 3.5 juta (tinggi)
- Tanggungan: 2 anak (sedikit)
- Kehadiran: 96.0%

Prediksi: PRIORITAS RENDAH (meskipun nilai tinggi, ekonomi mampu)
```

**Siswa 3: Siti (Seimbang)**
```
NIS: 2024003
Nama: Siti Nurhaliza
Kelas: Kelas 5

Penilaian:
- Nilai Rapor: 90.0
- Penghasilan: 3.0 juta (sedang)
- Tanggungan: 2 anak (sedang)
- Kehadiran: 92.0%

Prediksi: PRIORITAS SEDANG
```

## 🎯 Tips Cepat

### Input Penghasilan
```
1.5 = Rp 1.500.000
2.0 = Rp 2.000.000
2.5 = Rp 2.500.000
3.0 = Rp 3.000.000
```

### Kategori Penghasilan
```
< 2 juta   → Sangat Membutuhkan
2-3 juta   → Membutuhkan
3-4 juta   → Cukup Mampu
> 4 juta   → Mampu
```

### Skala Perbandingan AHP
```
1 = Sama penting
3 = Sedikit lebih penting
5 = Lebih penting
7 = Sangat lebih penting
9 = Mutlak lebih penting
```

## ⚠️ Troubleshooting Cepat

### Database Error
```bash
# Cek koneksi database di .env
# Pastikan MySQL running
# Atau gunakan SQLite (lebih mudah)
```

### Bobot Tidak Konsisten (CR > 0.1)
```
1. Revisi nilai perbandingan
2. Pastikan logis (jika A > B dan B > C, maka A > C)
3. Hitung ulang
```

### Ranking Tidak Muncul
```
1. Pastikan sudah ada pendaftaran
2. Pastikan semua siswa sudah dinilai
3. Pastikan bobot kriteria sudah dihitung
```

## 📚 Dokumentasi Lengkap

- **README.md** - Dokumentasi utama
- **INSTALASI.md** - Panduan instalasi detail
- **METODE.md** - Penjelasan metode AHP & SAW
- **KRITERIA_BEASISWA.md** - Detail kriteria penilaian
- **STRUKTUR_PROJECT.md** - Struktur kode
- **CONTOH_DATA.sql** - Data contoh untuk import

## 🆘 Butuh Bantuan?

1. Baca dokumentasi di folder project
2. Cek file CONTOH_DATA.sql untuk data contoh
3. Hubungi administrator sistem

## ✅ Checklist Setup

- [ ] Composer install
- [ ] Copy .env.example
- [ ] Generate key
- [ ] Setup database
- [ ] Migrate database
- [ ] Seed kriteria
- [ ] Setup perbandingan AHP
- [ ] Hitung bobot kriteria
- [ ] Input data siswa
- [ ] Buat periode
- [ ] Daftarkan siswa
- [ ] Lakukan penilaian
- [ ] Hitung ranking

Selamat menggunakan Sistem Beasiswa MDTA Al-Hijrah! 🎓
