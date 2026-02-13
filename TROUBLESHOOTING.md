# Troubleshooting Guide

Panduan mengatasi masalah umum pada Sistem Beasiswa MDTA Al-Hijrah.

## Error Migrasi Database

### Error: "Failed to open the referenced table 'criteria'"

**Penyebab**: Urutan migrasi tidak sesuai dengan dependency foreign key.

**Solusi**: File migrasi sudah diperbaiki dengan urutan yang benar:
1. `2026_02_13_000001_create_students_table.php`
2. `2026_02_13_000002_create_criteria_table.php`
3. `2026_02_13_000003_create_periods_table.php`
4. `2026_02_13_000004_create_applications_table.php`
5. `2026_02_13_000005_create_assessments_table.php`
6. `2026_02_13_000006_create_ahp_comparisons_table.php`
7. `2026_02_13_000007_create_results_table.php`

Jalankan ulang migrasi:
```bash
php artisan migrate:fresh --seed
```

### Error: "Table 'criterias' doesn't exist"

**Penyebab**: Laravel secara default mencari tabel dengan nama plural, tapi tabel kita bernama `criteria` (sudah plural).

**Solusi**: Sudah diperbaiki di Model `Criteria.php` dengan menambahkan:
```php
protected $table = 'criteria';
```

## Error Koneksi Database

### Error: "SQLSTATE[HY000] [1045] Access denied"

**Penyebab**: Username atau password database salah.

**Solusi**:
1. Buka file `.env`
2. Periksa konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beasiswa_mdta
DB_USERNAME=root
DB_PASSWORD=
```
3. Pastikan MySQL service sudah berjalan
4. Pastikan database `beasiswa_mdta` sudah dibuat

### Error: "SQLSTATE[HY000] [2002] No connection could be made"

**Penyebab**: MySQL service tidak berjalan.

**Solusi**:
- **Windows**: Buka Services, cari MySQL, klik Start
- **Linux**: `sudo service mysql start`
- **Mac**: `brew services start mysql`

Atau gunakan SQLite (lebih mudah):
```env
DB_CONNECTION=sqlite
# Comment atau hapus baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Buat file database:
```bash
# Windows
type nul > database\database.sqlite

# Linux/Mac
touch database/database.sqlite
```

## Error Composer

### Error: "Class not found"

**Solusi**:
```bash
composer dump-autoload
```

### Error: "Your requirements could not be resolved"

**Solusi**:
```bash
composer install --ignore-platform-reqs
```

## Error Aplikasi

### Error: "No application encryption key"

**Solusi**:
```bash
php artisan key:generate
```

### Error: "The stream or file could not be opened"

**Penyebab**: Permission error pada folder storage.

**Solusi**:
```bash
# Windows (jalankan sebagai Administrator)
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T

# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Error 500 - Internal Server Error

**Solusi**:
1. Set `APP_DEBUG=true` di file `.env`
2. Refresh halaman untuk melihat error detail
3. Periksa log di `storage/logs/laravel.log`

## Error AHP

### Consistency Ratio (CR) > 0.1

**Penyebab**: Perbandingan berpasangan tidak konsisten.

**Solusi**:
1. Revisi nilai perbandingan
2. Pastikan logis: Jika A > B dan B > C, maka A harus > C
3. Gunakan nilai yang tidak terlalu ekstrem
4. Contoh konsisten:
```
Penghasilan vs Nilai: 2 (sedikit lebih penting)
Penghasilan vs Tanggungan: 3 (lebih penting)
Nilai vs Tanggungan: 2 (sedikit lebih penting)
```

### Bobot tidak berubah setelah hitung

**Solusi**:
1. Pastikan sudah klik "Simpan Perbandingan" terlebih dahulu
2. Baru klik "Hitung Bobot Kriteria"
3. Refresh halaman

## Error Ranking

### Ranking tidak muncul

**Penyebab**: Data belum lengkap.

**Solusi**:
1. Pastikan ada pendaftaran di periode yang dipilih
2. Pastikan semua pendaftar sudah dinilai (semua kriteria terisi)
3. Pastikan bobot kriteria sudah dihitung (untuk AHP)

### Nilai ranking aneh/tidak masuk akal

**Penyebab**: 
- Bobot kriteria belum dihitung dengan benar
- Tipe kriteria (benefit/cost) salah

**Solusi**:
1. Periksa bobot kriteria di menu Kriteria
2. Pastikan tipe kriteria benar:
   - Nilai Rapor: Benefit
   - Penghasilan: Cost (semakin rendah semakin baik)
   - Tanggungan: Benefit
   - Kehadiran: Benefit
3. Hitung ulang bobot menggunakan AHP

## Error Input Data

### Error: "Numeric value out of range" saat input penilaian

**Penyebab**: Input penghasilan orang tua dalam rupiah penuh (contoh: 2500000) padahal seharusnya dalam jutaan (2.5).

**Solusi**:
1. **PENTING:** Penghasilan harus diinput dalam JUTA rupiah, bukan rupiah penuh!
2. Contoh yang BENAR:
   - Penghasilan Rp 1.500.000 → Input: **1.5**
   - Penghasilan Rp 2.000.000 → Input: **2.0**
   - Penghasilan Rp 2.500.000 → Input: **2.5**
   - Penghasilan Rp 3.500.000 → Input: **3.5**

3. Rumus: `Input = Penghasilan (Rp) ÷ 1.000.000`

**Lihat file `PANDUAN_INPUT.md` untuk panduan lengkap!**

### Error: "Duplicate entry"

**Penyebab**: Data sudah ada (NIS siswa, atau siswa sudah daftar di periode yang sama).

**Solusi**:
- Gunakan NIS yang berbeda
- Atau edit data yang sudah ada
- Untuk pendaftaran: Satu siswa hanya bisa daftar sekali per periode

### Error: "The end date must be after start date"

**Solusi**: Pastikan tanggal selesai lebih besar dari tanggal mulai.

## Tips Debugging

### Melihat Query SQL

Tambahkan di file yang ingin di-debug:
```php
\DB::enableQueryLog();
// ... kode anda
dd(\DB::getQueryLog());
```

### Clear Cache

Jika ada perubahan tidak muncul:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### Reset Database

Untuk memulai dari awal:
```bash
php artisan migrate:fresh --seed
```

**Peringatan**: Ini akan menghapus semua data!

## Kontak Support

Jika masalah masih berlanjut:
1. Cek file log: `storage/logs/laravel.log`
2. Screenshot error message
3. Hubungi administrator sistem

## Checklist Debugging

Saat mengalami error, cek:
- [ ] File `.env` sudah dikonfigurasi dengan benar
- [ ] Database service sudah berjalan
- [ ] Database sudah dibuat
- [ ] Migrasi sudah dijalankan
- [ ] Composer dependencies sudah terinstall
- [ ] Application key sudah di-generate
- [ ] Permission folder storage sudah benar
- [ ] Cache sudah di-clear

## Backup & Restore

### Backup Database

```bash
# MySQL
mysqldump -u root -p beasiswa_mdta > backup.sql

# SQLite
copy database\database.sqlite backup.sqlite
```

### Restore Database

```bash
# MySQL
mysql -u root -p beasiswa_mdta < backup.sql

# SQLite
copy backup.sqlite database\database.sqlite
```

## Performance Issues

### Aplikasi lambat

**Solusi**:
1. Enable cache:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. Optimize autoloader:
```bash
composer dump-autoload --optimize
```

3. Gunakan queue untuk perhitungan berat (advanced)

### Database lambat

**Solusi**:
1. Tambahkan index pada kolom yang sering di-query
2. Optimize tabel MySQL:
```sql
OPTIMIZE TABLE students, criteria, applications;
```

## Keamanan

### Untuk Production

1. Set di `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Gunakan HTTPS
3. Set password database yang kuat
4. Backup database secara berkala
5. Update Laravel dan dependencies secara berkala

## Referensi

- Laravel Documentation: https://laravel.com/docs
- Stack Overflow: https://stackoverflow.com/questions/tagged/laravel
- Laravel Community: https://laracasts.com/discuss
