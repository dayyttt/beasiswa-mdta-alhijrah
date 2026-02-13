# Verifikasi Perhitungan AHP

## ✅ Checklist Implementasi AHP

### 1. Matriks Perbandingan Berpasangan
- ✅ Diagonal = 1 (kriteria dibanding dirinya sendiri)
- ✅ Reciprocal: jika A vs B = 3, maka B vs A = 1/3
- ✅ Menggunakan skala Saaty (1-9)

### 2. Normalisasi Matriks
- ✅ Hitung jumlah setiap kolom
- ✅ Bagi setiap elemen dengan jumlah kolomnya
- ✅ Hasil: matriks ternormalisasi

### 3. Perhitungan Bobot (Priority Vector)
- ✅ Hitung rata-rata setiap baris
- ✅ Hasil: bobot untuk setiap kriteria
- ✅ Total bobot = 1.0

### 4. Uji Konsistensi (CR)
- ✅ Hitung λmax (lambda max)
- ✅ Hitung CI = (λmax - n) / (n - 1)
- ✅ Hitung CR = CI / RI
- ✅ CR < 0.1 = Konsisten ✅
- ✅ CR ≥ 0.1 = Tidak Konsisten ❌

## 📊 Contoh Perhitungan Manual

### Langkah 1: Matriks Perbandingan
Misalkan ada 4 kriteria dengan perbandingan:

```
        C1    C2    C3    C4
C1      1     0.5   2     4
C2      2     1     3     5
C3      0.5   0.33  1     3
C4      0.25  0.2   0.33  1
```

### Langkah 2: Jumlah Kolom
```
C1: 1 + 2 + 0.5 + 0.25 = 3.75
C2: 0.5 + 1 + 0.33 + 0.2 = 2.03
C3: 2 + 3 + 1 + 0.33 = 6.33
C4: 4 + 5 + 3 + 1 = 13
```

### Langkah 3: Normalisasi
```
        C1          C2          C3          C4
C1      1/3.75      0.5/2.03    2/6.33      4/13
        = 0.267     = 0.246     = 0.316     = 0.308

C2      2/3.75      1/2.03      3/6.33      5/13
        = 0.533     = 0.493     = 0.474     = 0.385

C3      0.5/3.75    0.33/2.03   1/6.33      3/13
        = 0.133     = 0.163     = 0.158     = 0.231

C4      0.25/3.75   0.2/2.03    0.33/6.33   1/13
        = 0.067     = 0.099     = 0.052     = 0.077
```

### Langkah 4: Hitung Bobot (Rata-rata Baris)
```
C1: (0.267 + 0.246 + 0.316 + 0.308) / 4 = 0.284 (28.4%)
C2: (0.533 + 0.493 + 0.474 + 0.385) / 4 = 0.471 (47.1%)
C3: (0.133 + 0.163 + 0.158 + 0.231) / 4 = 0.171 (17.1%)
C4: (0.067 + 0.099 + 0.052 + 0.077) / 4 = 0.074 (7.4%)

Total: 0.284 + 0.471 + 0.171 + 0.074 = 1.000 ✅
```

### Langkah 5: Uji Konsistensi

**Hitung λmax:**
```
Untuk setiap kolom:
Kolom 1: (1×0.284 + 2×0.471 + 0.5×0.171 + 0.25×0.074) / 0.284 = 4.12
Kolom 2: (0.5×0.284 + 1×0.471 + 0.33×0.171 + 0.2×0.074) / 0.471 = 4.08
Kolom 3: (2×0.284 + 3×0.471 + 1×0.171 + 0.33×0.074) / 0.171 = 4.15
Kolom 4: (4×0.284 + 5×0.471 + 3×0.171 + 1×0.074) / 0.074 = 4.10

λmax = (4.12 + 4.08 + 4.15 + 4.10) / 4 = 4.11
```

**Hitung CI:**
```
CI = (λmax - n) / (n - 1)
CI = (4.11 - 4) / (4 - 1)
CI = 0.11 / 3
CI = 0.037
```

**Hitung CR:**
```
RI untuk n=4 adalah 0.90

CR = CI / RI
CR = 0.037 / 0.90
CR = 0.041

CR < 0.1 ✅ KONSISTEN!
```

## 🔍 Cara Verifikasi di Sistem

### 1. Cek Matriks Perbandingan
- Buka halaman AHP > Perbandingan
- Pastikan nilai reciprocal benar
- Contoh: Jika C1 vs C2 = 2, maka C2 vs C1 harus = 0.5

### 2. Cek Bobot Hasil
- Setelah klik "Hitung Bobot Kriteria"
- Lihat bobot di tabel bawah
- **Total bobot harus = 1.0**
- Contoh: 0.30 + 0.40 + 0.20 + 0.10 = 1.00 ✅

### 3. Cek Consistency Ratio
- Lihat pesan setelah hitung bobot
- **CR harus < 0.1**
- Jika CR ≥ 0.1, revisi perbandingan

### 4. Cek Bobot di Database
```sql
SELECT code, name, weight FROM criteria WHERE is_active = 1;
```

Hasil harus:
```
C1 | Nilai Rapor           | 0.30
C2 | Penghasilan Orang Tua | 0.40
C3 | Jumlah Tanggungan     | 0.20
C4 | Kehadiran             | 0.10
```

## ⚠️ Tanda Perhitungan Salah

### 1. Total Bobot ≠ 1.0
```
❌ SALAH: 0.30 + 0.40 + 0.20 + 0.15 = 1.05
✅ BENAR: 0.30 + 0.40 + 0.20 + 0.10 = 1.00
```

### 2. CR ≥ 0.1
```
❌ TIDAK KONSISTEN: CR = 0.15
✅ KONSISTEN: CR = 0.041
```

### 3. Bobot Negatif atau > 1
```
❌ SALAH: weight = -0.1 atau weight = 1.5
✅ BENAR: 0 < weight < 1
```

### 4. Reciprocal Tidak Benar
```
❌ SALAH: C1 vs C2 = 3, tapi C2 vs C1 = 2
✅ BENAR: C1 vs C2 = 3, maka C2 vs C1 = 0.333
```

## 📝 Contoh Input yang Benar

### Untuk 4 Kriteria (C1, C2, C3, C4)

**Prioritas: C2 > C1 > C3 > C4**

```
C1 vs C2: 0.5  (C2 lebih penting dari C1)
C1 vs C3: 2    (C1 sedikit lebih penting dari C3)
C1 vs C4: 4    (C1 lebih penting dari C4)

C2 vs C3: 3    (C2 lebih penting dari C3)
C2 vs C4: 5    (C2 jauh lebih penting dari C4)

C3 vs C4: 3    (C3 lebih penting dari C4)
```

**Hasil yang Diharapkan:**
```
C2: ~40% (tertinggi)
C1: ~30%
C3: ~20%
C4: ~10% (terendah)
```

## 🎯 Tips Mendapat CR < 0.1

1. **Konsisten dalam perbandingan**
   - Jika A > B dan B > C, maka A harus > C
   - Jika A = 3×B dan B = 2×C, maka A ≈ 6×C

2. **Jangan terlalu ekstrem**
   - Hindari nilai 9 kecuali benar-benar mutlak
   - Gunakan nilai 3, 5, 7 untuk lebih konsisten

3. **Logis dan terukur**
   - Berdasarkan data atau expert judgment
   - Bukan asal-asalan

4. **Iterasi jika perlu**
   - Jika CR > 0.1, revisi perbandingan
   - Fokus pada perbandingan yang paling tidak konsisten

## ✅ Kesimpulan

Implementasi AHP di sistem sudah BENAR jika:
- ✅ Total bobot = 1.0
- ✅ CR < 0.1
- ✅ Bobot sesuai prioritas yang diinginkan
- ✅ Reciprocal benar (otomatis di sistem)

Jika ada yang tidak sesuai, kemungkinan:
- Input perbandingan tidak konsisten
- Perlu revisi nilai perbandingan
