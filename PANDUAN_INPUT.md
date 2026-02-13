# Panduan Input Data Penilaian

## ⚠️ PENTING: Cara Input yang Benar

### 1. Nilai Rapor (C1)
**Format:** Angka desimal 0-100

**Contoh Input:**
```
85.5  ✅ Benar
90.0  ✅ Benar
78    ✅ Benar
```

**Salah:**
```
85,5  ❌ Gunakan titik, bukan koma
850   ❌ Maksimal 100
```

---

### 2. Penghasilan Orang Tua (C2)
**Format:** Rupiah penuh (akan otomatis diformat)

**Contoh Input yang BENAR:**
```
Ketik: 1500000 → Tampil: Rp 1.500.000 ✅
Ketik: 2000000 → Tampil: Rp 2.000.000 ✅
Ketik: 2500000 → Tampil: Rp 2.500.000 ✅
Ketik: 3000000 → Tampil: Rp 3.000.000 ✅
Ketik: 3500000 → Tampil: Rp 3.500.000 ✅
```

**Cara Input:**
1. Ketik angka tanpa titik atau koma: `2500000`
2. Sistem akan otomatis format menjadi: `Rp 2.500.000`
3. Nilai akan disimpan dengan benar

**Kategori Penghasilan:**
- < Rp 2.000.000 = Sangat Membutuhkan
- Rp 2.000.000 - Rp 3.000.000 = Membutuhkan
- Rp 3.000.000 - Rp 4.000.000 = Cukup Mampu
- > Rp 4.000.000 = Mampu

---

### 3. Jumlah Tanggungan (C3)
**Format:** Angka bulat (jumlah anak)

**Contoh Input:**
```
2  ✅ Benar (2 anak)
3  ✅ Benar (3 anak)
5  ✅ Benar (5 anak)
```

**Salah:**
```
2.5  ❌ Harus angka bulat
0    ❌ Minimal 1
```

---

### 4. Kehadiran (C4)
**Format:** Persentase 0-100

**Contoh Input:**
```
95.0  ✅ Benar (95%)
88.5  ✅ Benar (88.5%)
92    ✅ Benar (92%)
```

**Salah:**
```
95%   ❌ Jangan pakai simbol %
105   ❌ Maksimal 100
```

---

## 📊 Contoh Kasus Lengkap

### Siswa 1: Ahmad (Ekonomi Lemah)
```
Nilai Rapor: 88.0
Penghasilan Orang Tua: 1800000 → Tampil: Rp 1.800.000
Jumlah Tanggungan: 5
Kehadiran: 90.0
```

### Siswa 2: Fatimah (Ekonomi Mampu)
```
Nilai Rapor: 92.0
Penghasilan Orang Tua: 3500000 → Tampil: Rp 3.500.000
Jumlah Tanggungan: 2
Kehadiran: 96.0
```

### Siswa 3: Siti (Ekonomi Sedang)
```
Nilai Rapor: 90.0
Penghasilan Orang Tua: 3000000 → Tampil: Rp 3.000.000
Jumlah Tanggungan: 2
Kehadiran: 92.0
```

---

## 🔍 Cara Input Penghasilan

### Langkah-langkah:
1. **Ketik angka tanpa titik atau koma**
   - Contoh: Ketik `2500000`

2. **Sistem otomatis format**
   - Tampil: `Rp 2.500.000`

3. **Nilai tersimpan dengan benar**
   - Sistem akan konversi ke format yang tepat

### Contoh Praktis:
```
Penghasilan Rp 1.500.000:
- Ketik: 1500000
- Tampil: Rp 1.500.000 ✅

Penghasilan Rp 2.500.000:
- Ketik: 2500000
- Tampil: Rp 2.500.000 ✅

Penghasilan Rp 3.500.000:
- Ketik: 3500000
- Tampil: Rp 3.500.000 ✅
```

---

## ❌ Kesalahan Umum

### 1. Menggunakan Titik atau Koma saat Input
```
❌ SALAH: Ketik 2.500.000 (jangan pakai titik)
❌ SALAH: Ketik 2,500,000 (jangan pakai koma)
✅ BENAR: Ketik 2500000 (angka saja, sistem akan format otomatis)
```

### 2. Menambahkan Simbol
```
❌ SALAH: Ketik Rp 2500000
✅ BENAR: Ketik 2500000
```

---

## 💡 Tips

1. **Ketik angka saja**, sistem akan format otomatis
2. **Jangan pakai titik atau koma** saat mengetik
3. **Contoh:** Ketik `2500000` akan menjadi `Rp 2.500.000`
4. **Simpan slip gaji** sebagai bukti penghasilan
5. **Verifikasi tampilan** setelah input

---

## 🆘 Jika Terjadi Error

### Error: "Numeric value out of range"
**Penyebab:** Masalah dengan format input (jarang terjadi dengan sistem baru)

**Solusi:**
1. Refresh halaman
2. Input ulang dengan format yang benar
3. Contoh: Ketik `2500000` (tanpa titik/koma)
4. Sistem akan otomatis format menjadi `Rp 2.500.000`

### Error: "The value field is required"
**Penyebab:** Ada kriteria yang belum diisi

**Solusi:**
1. Scroll ke atas
2. Cek semua field sudah terisi
3. Pastikan tidak ada yang kosong

---

## 📞 Butuh Bantuan?

Jika masih bingung atau ada error:
1. Screenshot form yang diisi
2. Catat pesan error yang muncul
3. Hubungi administrator sistem

---

**Ingat:** Input yang benar = Hasil ranking yang akurat! ✅
