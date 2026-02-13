# Kriteria Penilaian Beasiswa MDTA Al-Hijrah

## Daftar Kriteria

Sistem beasiswa MDTA Al-Hijrah menggunakan 4 kriteria utama dalam penilaian:

### 1. Nilai Rapor (C1)
- **Kode**: C1
- **Tipe**: Benefit (semakin tinggi semakin baik)
- **Bobot**: 30%
- **Deskripsi**: Rata-rata nilai rapor semester terakhir
- **Skala**: 0 - 100
- **Contoh**:
  - Nilai 90-100: Sangat Baik
  - Nilai 80-89: Baik
  - Nilai 70-79: Cukup
  - Nilai < 70: Kurang

### 2. Penghasilan Orang Tua (C2)
- **Kode**: C2
- **Tipe**: Cost (semakin rendah semakin prioritas)
- **Bobot**: 40%
- **Deskripsi**: Penghasilan orang tua per bulan
- **Satuan**: Juta Rupiah
- **Contoh**:
  - < 2 juta: Sangat Membutuhkan
  - 2-3 juta: Membutuhkan
  - 3-4 juta: Cukup Mampu
  - > 4 juta: Mampu

**Catatan**: Kriteria ini adalah COST, artinya semakin rendah penghasilan, semakin tinggi prioritas untuk mendapat beasiswa.

### 3. Jumlah Tanggungan (C3)
- **Kode**: C3
- **Tipe**: Benefit (semakin banyak semakin prioritas)
- **Bobot**: 20%
- **Deskripsi**: Jumlah anak/tanggungan dalam keluarga
- **Satuan**: Orang
- **Contoh**:
  - 1-2 anak: Tanggungan Sedikit
  - 3-4 anak: Tanggungan Sedang
  - 5+ anak: Tanggungan Banyak

**Catatan**: Semakin banyak tanggungan, semakin besar beban ekonomi keluarga, sehingga lebih prioritas mendapat beasiswa.

### 4. Kehadiran (C4)
- **Kode**: C4
- **Tipe**: Benefit (semakin tinggi semakin baik)
- **Bobot**: 10%
- **Deskripsi**: Persentase kehadiran siswa
- **Skala**: 0 - 100%
- **Contoh**:
  - 95-100%: Sangat Rajin
  - 85-94%: Rajin
  - 75-84%: Cukup
  - < 75%: Kurang

## Prioritas Kriteria

Berdasarkan bobot yang ditetapkan, urutan prioritas kriteria adalah:

1. **Penghasilan Orang Tua (40%)** - Prioritas Utama
   - Faktor ekonomi menjadi pertimbangan terpenting
   - Beasiswa ditujukan untuk membantu siswa dari keluarga kurang mampu

2. **Nilai Rapor (30%)** - Prioritas Kedua
   - Prestasi akademik tetap menjadi pertimbangan penting
   - Memastikan beasiswa diberikan kepada siswa yang berprestasi

3. **Jumlah Tanggungan (20%)** - Prioritas Ketiga
   - Mempertimbangkan beban ekonomi keluarga
   - Keluarga dengan banyak tanggungan lebih prioritas

4. **Kehadiran (10%)** - Prioritas Keempat
   - Memastikan siswa rajin dan disiplin
   - Menunjukkan keseriusan siswa dalam belajar

## Cara Input Penilaian

### 1. Nilai Rapor
```
Input: Angka desimal 0-100
Contoh: 85.5, 90.0, 78.5
```

### 2. Penghasilan Orang Tua
```
Input: Angka dalam jutaan rupiah
Contoh: 
- 1.5 (untuk Rp 1.500.000)
- 2.0 (untuk Rp 2.000.000)
- 3.5 (untuk Rp 3.500.000)
```

### 3. Jumlah Tanggungan
```
Input: Angka bulat (jumlah anak)
Contoh: 2, 3, 4, 5
```

### 4. Kehadiran
```
Input: Persentase 0-100
Contoh: 95.0, 88.5, 92.0
```

## Contoh Kasus Penilaian

### Kasus 1: Siswa Berprestasi dari Keluarga Kurang Mampu
```
Nama: Ahmad Fauzi
- Nilai Rapor: 88.0
- Penghasilan Orang Tua: 1.8 juta (rendah)
- Jumlah Tanggungan: 5 anak (banyak)
- Kehadiran: 90.0%

Analisis: Sangat layak mendapat beasiswa karena:
- Penghasilan orang tua rendah (prioritas tinggi)
- Tanggungan banyak (beban ekonomi besar)
- Nilai rapor baik
- Kehadiran baik
```

### Kasus 2: Siswa Sangat Berprestasi dari Keluarga Mampu
```
Nama: Fatimah Azzahra
- Nilai Rapor: 92.0 (tertinggi)
- Penghasilan Orang Tua: 3.5 juta (cukup tinggi)
- Jumlah Tanggungan: 2 anak (sedikit)
- Kehadiran: 96.0%

Analisis: Kurang prioritas karena:
- Meskipun nilai sangat tinggi
- Penghasilan orang tua cukup tinggi
- Tanggungan sedikit
- Lebih cocok untuk siswa dari keluarga kurang mampu
```

### Kasus 3: Siswa dengan Kondisi Seimbang
```
Nama: Siti Nurhaliza
- Nilai Rapor: 90.0
- Penghasilan Orang Tua: 3.0 juta
- Jumlah Tanggungan: 2 anak
- Kehadiran: 92.0%

Analisis: Prioritas sedang karena:
- Nilai rapor sangat baik
- Penghasilan orang tua sedang
- Tanggungan sedang
- Kehadiran baik
```

## Perbandingan Berpasangan AHP

Untuk menentukan bobot kriteria secara objektif, gunakan perbandingan berpasangan:

### Contoh Perbandingan
```
Penghasilan vs Nilai Rapor: 2
(Penghasilan sedikit lebih penting dari Nilai Rapor)

Penghasilan vs Tanggungan: 3
(Penghasilan lebih penting dari Tanggungan)

Penghasilan vs Kehadiran: 5
(Penghasilan jauh lebih penting dari Kehadiran)

Nilai Rapor vs Tanggungan: 2
(Nilai Rapor sedikit lebih penting dari Tanggungan)

Nilai Rapor vs Kehadiran: 4
(Nilai Rapor lebih penting dari Kehadiran)

Tanggungan vs Kehadiran: 3
(Tanggungan lebih penting dari Kehadiran)
```

## Tips Penilaian

1. **Objektif**: Gunakan data yang akurat dan terverifikasi
2. **Konsisten**: Gunakan skala yang sama untuk semua siswa
3. **Dokumentasi**: Simpan bukti pendukung (slip gaji, rapor, dll)
4. **Verifikasi**: Lakukan verifikasi data sebelum input
5. **Update**: Perbarui data secara berkala

## Validasi Data

### Penghasilan Orang Tua
- Minta slip gaji atau surat keterangan penghasilan
- Verifikasi dengan data RT/RW jika perlu
- Pertimbangkan penghasilan total keluarga

### Nilai Rapor
- Gunakan rapor semester terakhir
- Hitung rata-rata semua mata pelajaran
- Verifikasi dengan guru wali kelas

### Jumlah Tanggungan
- Hitung semua anak dalam keluarga
- Termasuk yang masih sekolah dan belum bekerja
- Verifikasi dengan Kartu Keluarga

### Kehadiran
- Ambil dari data absensi sekolah
- Hitung persentase kehadiran semester terakhir
- Verifikasi dengan guru wali kelas

## Kesimpulan

Sistem penilaian beasiswa MDTA Al-Hijrah dirancang untuk:
- Membantu siswa dari keluarga kurang mampu
- Tetap mempertimbangkan prestasi akademik
- Memperhatikan beban ekonomi keluarga
- Memastikan siswa rajin dan disiplin

Dengan menggunakan metode AHP dan SAW, penilaian dilakukan secara objektif, transparan, dan dapat dipertanggungjawabkan.
