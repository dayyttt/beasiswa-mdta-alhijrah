# Perubahan Interface AHP - Dropdown Deskriptif

## Masalah Sebelumnya
User bingung dengan input numerik (0.11-9) untuk perbandingan berpasangan AHP.

## Solusi
Mengubah input numerik menjadi dropdown dengan pilihan deskriptif yang mudah dipahami.

## Perubahan yang Dilakukan

### 1. Interface Perbandingan (comparison.blade.php)
- ✅ Mengganti input numerik dengan dropdown
- ✅ Menambahkan pilihan deskriptif:
  - "C1 MUTLAK lebih penting dari C2" (nilai: 9)
  - "C1 SANGAT lebih penting dari C2" (nilai: 7)
  - "C1 LEBIH penting dari C2" (nilai: 5)
  - "C1 SEDIKIT lebih penting dari C2" (nilai: 3)
  - "C1 dan C2 SAMA penting" (nilai: 1)
  - "C2 SEDIKIT lebih penting dari C1" (nilai: 0.333)
  - "C2 LEBIH penting dari C1" (nilai: 0.2)
  - "C2 SANGAT lebih penting dari C1" (nilai: 0.143)
  - "C2 MUTLAK lebih penting dari C1" (nilai: 0.111)

### 2. Desain Visual
- ✅ Card gradient untuk setiap pasangan kriteria
- ✅ Badge "VS" di tengah untuk mempertegas perbandingan
- ✅ Warna berbeda untuk setiap kriteria (biru vs hijau)
- ✅ Info box dengan panduan penggunaan
- ✅ Tampilan hasil perhitungan yang lebih informatif

### 3. Database Migration
- ✅ Mengubah kolom `value` dari `decimal(5,2)` menjadi `decimal(5,3)`
- ✅ Mendukung nilai desimal 3 digit (0.333, 0.143, 0.111)

## Cara Menggunakan

1. Buka halaman **Perbandingan Berpasangan AHP**
2. Untuk setiap pasangan kriteria, pilih dari dropdown:
   - Kriteria mana yang lebih penting
   - Seberapa penting (sedikit, lebih, sangat, mutlak)
3. Klik **Simpan Perbandingan**
4. Klik **Hitung Bobot Kriteria**
5. Sistem akan menampilkan:
   - Bobot setiap kriteria
   - Consistency Ratio (CR)
   - Status konsistensi (harus CR < 0.1)

## Nilai Reciprocal (Kebalikan)

Sistem otomatis menghitung nilai kebalikan:
- Jika C1 lebih penting dari C2 dengan nilai 3
- Maka C2 lebih penting dari C1 dengan nilai 1/3 = 0.333

Nilai kebalikan yang digunakan:
- 1/3 = 0.333
- 1/5 = 0.2
- 1/7 = 0.143
- 1/9 = 0.111

## Keuntungan

✅ User tidak perlu memahami skala numerik AHP
✅ Pilihan lebih intuitif dan mudah dipahami
✅ Mengurangi kesalahan input
✅ Interface lebih user-friendly
✅ Perhitungan tetap akurat sesuai metode AHP
