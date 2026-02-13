# Panduan Instalasi Sistem Beasiswa MDTA Al-Hijrah

## Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL/SQLite
- Web Server (Apache/Nginx) atau PHP Development Server

## Langkah Instalasi

### 1. Persiapan Project

Pastikan Anda sudah berada di folder project:

```bash
cd beasiswa-mdta-alhijrah
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Copy file environment:

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="Beasiswa MDTA Al-Hijrah"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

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

### 5. Buat Database

Buat database baru di MySQL:

```sql
CREATE DATABASE beasiswa_mdta;
```

Atau gunakan SQLite (lebih mudah untuk development):

Edit `.env`:
```env
DB_CONNECTION=sqlite
# Hapus atau comment baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Buat file database:
```bash
# Windows
type nul > database\database.sqlite

# Linux/Mac
touch database/database.sqlite
```

### 6. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 7. (Opsional) Seed Data Contoh

Untuk mengisi data kriteria contoh:

```bash
php artisan db:seed
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

## Troubleshooting

### Error: "No application encryption key has been specified"

Jalankan:
```bash
php artisan key:generate
```

### Error: Database Connection

- Pastikan MySQL service sudah berjalan
- Cek konfigurasi database di file `.env`
- Pastikan database sudah dibuat

### Error: Class not found

Jalankan:
```bash
composer dump-autoload
```

### Permission Error (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
```

## Akses Aplikasi

Setelah instalasi berhasil, buka browser dan akses:

```
http://localhost:8000
```

## Menu Utama

1. **Dashboard** - Halaman utama
2. **Siswa** - Kelola data siswa
3. **Kriteria** - Kelola kriteria penilaian
4. **Periode** - Kelola periode beasiswa
5. **Pendaftaran** - Kelola pendaftaran beasiswa
6. **AHP** - Perbandingan berpasangan dan ranking AHP
7. **SAW** - Ranking menggunakan metode SAW

## Workflow Penggunaan

### Setup Awal

1. Tambah kriteria penilaian di menu **Kriteria**
2. Lakukan perbandingan berpasangan di menu **AHP > Perbandingan**
3. Hitung bobot kriteria
4. Tambah data siswa di menu **Siswa**
5. Buat periode beasiswa di menu **Periode**

### Proses Beasiswa

1. Daftarkan siswa ke periode tertentu di menu **Pendaftaran**
2. Lakukan penilaian untuk setiap pendaftar
3. Hitung ranking menggunakan metode **AHP** atau **SAW**
4. Lihat hasil ranking dan tentukan penerima beasiswa

## Catatan Penting

- Pastikan bobot kriteria sudah dihitung menggunakan AHP sebelum menghitung ranking
- Consistency Ratio (CR) pada AHP harus < 0.1 untuk hasil yang konsisten
- Backup database secara berkala
- Untuk production, set `APP_DEBUG=false` di file `.env`

## Support

Untuk bantuan lebih lanjut, hubungi administrator sistem.
