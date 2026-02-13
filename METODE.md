# Dokumentasi Metode AHP dan SAW

## 1. Metode AHP (Analytical Hierarchy Process)

### Pengertian

AHP adalah metode pengambilan keputusan yang dikembangkan oleh Thomas L. Saaty. Metode ini menggunakan perbandingan berpasangan untuk menentukan bobot relatif dari berbagai kriteria.

### Langkah-langkah AHP

#### 1. Perbandingan Berpasangan

Bandingkan setiap pasangan kriteria menggunakan skala Saaty:

| Nilai | Keterangan |
|-------|------------|
| 1 | Kedua kriteria sama penting |
| 3 | Kriteria pertama sedikit lebih penting |
| 5 | Kriteria pertama lebih penting |
| 7 | Kriteria pertama sangat lebih penting |
| 9 | Kriteria pertama mutlak lebih penting |
| 2,4,6,8 | Nilai antara dua penilaian yang berdekatan |

Contoh matriks perbandingan:

```
        C1    C2    C3
C1      1     3     5
C2     1/3    1     2
C3     1/5   1/2    1
```

#### 2. Normalisasi Matriks

Bagi setiap elemen dengan jumlah kolomnya:

```
Jumlah kolom:
C1: 1 + 1/3 + 1/5 = 1.533
C2: 3 + 1 + 1/2 = 4.5
C3: 5 + 2 + 1 = 8

Matriks ternormalisasi:
        C1      C2      C3
C1    0.652   0.667   0.625
C2    0.217   0.222   0.250
C3    0.130   0.111   0.125
```

#### 3. Hitung Bobot (Priority Vector)

Rata-rata setiap baris:

```
Bobot C1 = (0.652 + 0.667 + 0.625) / 3 = 0.648
Bobot C2 = (0.217 + 0.222 + 0.250) / 3 = 0.230
Bobot C3 = (0.130 + 0.111 + 0.125) / 3 = 0.122
```

#### 4. Uji Konsistensi

Hitung Consistency Ratio (CR):

```
λmax = Σ(jumlah kolom × bobot)
CI = (λmax - n) / (n - 1)
CR = CI / RI

Dimana:
- n = jumlah kriteria
- RI = Random Index (tabel)
```

Tabel Random Index (RI):

| n | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 |
|---|---|---|---|---|---|---|---|---|---|-----|
| RI| 0 | 0 |0.58|0.90|1.12|1.24|1.32|1.41|1.45|1.49|

**Kriteria konsisten: CR < 0.1**

#### 5. Perhitungan Ranking

Untuk setiap alternatif (siswa):

```
Skor = Σ(nilai kriteria × bobot kriteria)
```

Contoh:
```
Siswa A:
- Nilai Akademik (C1): 85, Bobot: 0.648
- Prestasi (C2): 75, Bobot: 0.230
- Ekonomi (C3): 60, Bobot: 0.122

Skor = (85 × 0.648) + (75 × 0.230) + (60 × 0.122)
     = 55.08 + 17.25 + 7.32
     = 79.65
```

---

## 2. Metode SAW (Simple Additive Weighting)

### Pengertian

SAW adalah metode penjumlahan terbobot yang mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua kriteria.

### Langkah-langkah SAW

#### 1. Buat Matriks Keputusan

```
        C1    C2    C3    C4
A1      85    75    2.5   90
A2      80    85    3.0   85
A3      90    70    2.0   95
```

Dimana:
- A1, A2, A3 = Alternatif (siswa)
- C1, C2, C3, C4 = Kriteria
- Nilai = Nilai penilaian

#### 2. Normalisasi Matriks

**Untuk kriteria BENEFIT (semakin besar semakin baik):**

```
rij = xij / max(xij)
```

**Untuk kriteria COST (semakin kecil semakin baik):**

```
rij = min(xij) / xij
```

Contoh:
```
C1 (Benefit): max = 90
- A1: 85/90 = 0.944
- A2: 80/90 = 0.889
- A3: 90/90 = 1.000

C3 (Cost): min = 2.0
- A1: 2.0/2.5 = 0.800
- A2: 2.0/3.0 = 0.667
- A3: 2.0/2.0 = 1.000
```

Matriks ternormalisasi:
```
        C1      C2      C3      C4
A1    0.944   0.882   0.800   0.947
A2    0.889   1.000   0.667   0.895
A3    1.000   0.824   1.000   1.000
```

#### 3. Perhitungan Nilai Preferensi

```
Vi = Σ(wj × rij)
```

Dimana:
- Vi = Nilai preferensi alternatif ke-i
- wj = Bobot kriteria ke-j
- rij = Nilai ternormalisasi

Contoh dengan bobot: C1=0.30, C2=0.25, C3=0.25, C4=0.20

```
V1 = (0.944×0.30) + (0.882×0.25) + (0.800×0.25) + (0.947×0.20)
   = 0.283 + 0.221 + 0.200 + 0.189
   = 0.893

V2 = (0.889×0.30) + (1.000×0.25) + (0.667×0.25) + (0.895×0.20)
   = 0.267 + 0.250 + 0.167 + 0.179
   = 0.863

V3 = (1.000×0.30) + (0.824×0.25) + (1.000×0.25) + (1.000×0.20)
   = 0.300 + 0.206 + 0.250 + 0.200
   = 0.956
```

#### 4. Ranking

Urutkan berdasarkan nilai preferensi tertinggi:

```
Ranking:
1. A3 = 0.956
2. A1 = 0.893
3. A2 = 0.863
```

---

## Perbandingan AHP vs SAW

| Aspek | AHP | SAW |
|-------|-----|-----|
| Kompleksitas | Lebih kompleks | Lebih sederhana |
| Penentuan Bobot | Perbandingan berpasangan | Manual atau dari AHP |
| Konsistensi | Ada uji konsistensi (CR) | Tidak ada |
| Normalisasi | Tidak perlu | Perlu normalisasi |
| Waktu Perhitungan | Lebih lama | Lebih cepat |
| Akurasi | Lebih akurat | Cukup akurat |

## Implementasi di Sistem

### Menggunakan AHP

1. Masuk ke menu **AHP > Perbandingan**
2. Isi nilai perbandingan berpasangan
3. Klik **Hitung Bobot Kriteria**
4. Cek Consistency Ratio (harus < 0.1)
5. Masuk ke **AHP > Ranking**
6. Pilih periode dan klik **Hitung Ranking**

### Menggunakan SAW

1. Pastikan bobot kriteria sudah diset (bisa dari AHP atau manual)
2. Masuk ke menu **SAW > Ranking**
3. Pilih periode dan klik **Hitung Ranking**
4. Sistem akan otomatis melakukan normalisasi dan perhitungan

## Referensi

1. Saaty, T.L. (1980). The Analytic Hierarchy Process. McGraw-Hill.
2. Fishburn, P.C. (1967). Additive Utilities with Incomplete Product Set: Applications to Priorities and Assignments.
3. Kusumadewi, S., Hartati, S., Harjoko, A., & Wardoyo, R. (2006). Fuzzy Multi-Attribute Decision Making (FUZZY MADM).

## Tips Penggunaan

1. **Untuk AHP:**
   - Lakukan perbandingan dengan hati-hati
   - Pastikan CR < 0.1 untuk hasil yang konsisten
   - Jika CR > 0.1, revisi perbandingan

2. **Untuk SAW:**
   - Pastikan tipe kriteria (benefit/cost) sudah benar
   - Bobot kriteria harus total = 1
   - Normalisasi otomatis dilakukan sistem

3. **Umum:**
   - Gunakan kedua metode untuk validasi hasil
   - Dokumentasikan alasan pemilihan nilai perbandingan
   - Review hasil secara berkala
