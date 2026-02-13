# Struktur Project Sistem Beasiswa MDTA Al-Hijrah

## Gambaran Umum

Sistem ini adalah aplikasi web berbasis Laravel untuk manajemen beasiswa menggunakan metode AHP (Analytical Hierarchy Process) dan SAW (Simple Additive Weighting).

## Struktur Folder Utama

```
beasiswa-mdta-alhijrah/
├── app/
│   ├── Http/
│   │   └── Controllers/          # Controllers untuk handle request
│   │       ├── ApplicationController.php
│   │       ├── AhpController.php
│   │       ├── SawController.php
│   │       ├── CriteriaController.php
│   │       ├── PeriodController.php
│   │       └── StudentController.php
│   ├── Models/                   # Models untuk database
│   │   ├── Application.php
│   │   ├── Assessment.php
│   │   ├── AhpComparison.php
│   │   ├── Criteria.php
│   │   ├── Period.php
│   │   ├── Result.php
│   │   └── Student.php
│   └── Services/                 # Business logic untuk metode
│       ├── AhpService.php        # Implementasi metode AHP
│       └── SawService.php        # Implementasi metode SAW
├── database/
│   ├── migrations/               # Database schema
│   │   ├── *_create_students_table.php
│   │   ├── *_create_criteria_table.php
│   │   ├── *_create_periods_table.php
│   │   ├── *_create_applications_table.php
│   │   ├── *_create_assessments_table.php
│   │   ├── *_create_ahp_comparisons_table.php
│   │   └── *_create_results_table.php
│   └── seeders/                  # Data awal
│       └── CriteriaSeeder.php
├── resources/
│   └── views/                    # Tampilan (Blade templates)
│       ├── layouts/
│       │   └── app.blade.php     # Layout utama
│       ├── dashboard.blade.php   # Halaman dashboard
│       ├── criteria/             # Views untuk kriteria
│       ├── students/             # Views untuk siswa
│       ├── periods/              # Views untuk periode
│       ├── applications/         # Views untuk pendaftaran
│       ├── ahp/                  # Views untuk AHP
│       │   ├── comparison.blade.php
│       │   └── ranking.blade.php
│       └── saw/                  # Views untuk SAW
│           └── ranking.blade.php
├── routes/
│   └── web.php                   # Routing aplikasi
├── .env.example                  # Template konfigurasi
├── README.md                     # Dokumentasi utama
├── INSTALASI.md                  # Panduan instalasi
├── METODE.md                     # Dokumentasi metode AHP & SAW
├── CONTOH_DATA.sql              # Data contoh untuk testing
└── STRUKTUR_PROJECT.md          # File ini
```

## Database Schema

### 1. students
- Data siswa MDTA
- Fields: nis, name, gender, class, address, phone, parent_name, parent_phone

### 2. criteria
- Kriteria penilaian beasiswa
- Fields: code, name, type (benefit/cost), weight, description, is_active

### 3. periods
- Periode pendaftaran beasiswa
- Fields: name, year, start_date, end_date, quota, status, description

### 4. applications
- Pendaftaran beasiswa siswa
- Fields: period_id, student_id, status, application_date, notes
- Relations: belongsTo Period, Student

### 5. assessments
- Penilaian siswa per kriteria
- Fields: application_id, criteria_id, value
- Relations: belongsTo Application, Criteria

### 6. ahp_comparisons
- Perbandingan berpasangan untuk AHP
- Fields: criteria_1_id, criteria_2_id, value
- Relations: belongsTo Criteria (2x)

### 7. results
- Hasil perhitungan ranking
- Fields: application_id, method (ahp/saw), score, rank, calculation_details
- Relations: belongsTo Application

## Flow Aplikasi

### Setup Awal
1. Admin menambah kriteria penilaian
2. Admin melakukan perbandingan berpasangan (AHP)
3. Sistem menghitung bobot kriteria
4. Admin menambah data siswa
5. Admin membuat periode beasiswa

### Proses Beasiswa
1. Siswa mendaftar (atau admin mendaftarkan)
2. Admin melakukan penilaian per kriteria
3. Admin menghitung ranking (AHP atau SAW)
4. Sistem menampilkan hasil ranking
5. Admin menentukan penerima beasiswa

## Komponen Utama

### Controllers
- **ApplicationController**: CRUD pendaftaran & penilaian
- **AhpController**: Perbandingan berpasangan & ranking AHP
- **SawController**: Ranking menggunakan SAW
- **CriteriaController**: CRUD kriteria
- **PeriodController**: CRUD periode
- **StudentController**: CRUD siswa

### Services
- **AhpService**: 
  - buildComparisonMatrix()
  - normalizeMatrix()
  - calculateWeights()
  - calculateConsistencyRatio()
  - calculateRanking()

- **SawService**:
  - normalizeMatrix()
  - calculateRanking()

### Models
Semua model menggunakan Eloquent ORM dengan relationships yang sesuai.

## Fitur Utama

### 1. Manajemen Data Master
- ✅ CRUD Siswa
- ✅ CRUD Kriteria (dengan tipe benefit/cost)
- ✅ CRUD Periode Beasiswa

### 2. Manajemen Pendaftaran
- ✅ Pendaftaran siswa ke periode
- ✅ Penilaian per kriteria
- ✅ Status approval

### 3. Metode AHP
- ✅ Perbandingan berpasangan (skala Saaty 1-9)
- ✅ Perhitungan bobot otomatis
- ✅ Uji konsistensi (Consistency Ratio)
- ✅ Ranking berdasarkan bobot AHP

### 4. Metode SAW
- ✅ Normalisasi matriks (benefit/cost)
- ✅ Perhitungan nilai preferensi
- ✅ Ranking berdasarkan SAW

### 5. Dashboard & Reporting
- ✅ Dashboard dengan statistik
- ✅ Tampilan ranking
- ✅ Detail perhitungan

## Teknologi

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL/PostgreSQL/SQLite
- **Architecture**: MVC Pattern
- **ORM**: Eloquent

## API Endpoints (Routes)

```
GET  /                              -> Dashboard
GET  /dashboard                     -> Dashboard

GET  /criteria                      -> List kriteria
GET  /criteria/create               -> Form tambah kriteria
POST /criteria                      -> Simpan kriteria
GET  /criteria/{id}/edit            -> Form edit kriteria
PUT  /criteria/{id}                 -> Update kriteria
DELETE /criteria/{id}               -> Hapus kriteria

GET  /students                      -> List siswa
GET  /students/create               -> Form tambah siswa
POST /students                      -> Simpan siswa
GET  /students/{id}/edit            -> Form edit siswa
PUT  /students/{id}                 -> Update siswa
DELETE /students/{id}               -> Hapus siswa

GET  /periods                       -> List periode
GET  /periods/create                -> Form tambah periode
POST /periods                       -> Simpan periode
GET  /periods/{id}/edit             -> Form edit periode
PUT  /periods/{id}                  -> Update periode
DELETE /periods/{id}                -> Hapus periode

GET  /applications                  -> List pendaftaran
GET  /applications/create           -> Form tambah pendaftaran
POST /applications                  -> Simpan pendaftaran
GET  /applications/{id}/edit        -> Form edit pendaftaran
PUT  /applications/{id}             -> Update pendaftaran
DELETE /applications/{id}           -> Hapus pendaftaran
GET  /applications/{id}/assess      -> Form penilaian
POST /applications/{id}/assess      -> Simpan penilaian

GET  /ahp/comparison                -> Perbandingan berpasangan
POST /ahp/comparison                -> Simpan perbandingan
POST /ahp/calculate-weights         -> Hitung bobot
GET  /ahp/ranking                   -> Ranking AHP

GET  /saw/ranking                   -> Ranking SAW
```

## Keamanan

- CSRF Protection (Laravel default)
- Input Validation
- SQL Injection Protection (Eloquent ORM)
- XSS Protection (Blade escaping)

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- [ ] Authentication & Authorization
- [ ] Export hasil ke PDF/Excel
- [ ] Notifikasi email
- [ ] History perubahan data
- [ ] Multi-user dengan role
- [ ] API untuk mobile app
- [ ] Grafik visualisasi
- [ ] Backup otomatis

## Maintenance

### Backup Database
```bash
# MySQL
mysqldump -u root -p beasiswa_mdta > backup.sql

# Restore
mysql -u root -p beasiswa_mdta < backup.sql
```

### Update Dependencies
```bash
composer update
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Support

Untuk pertanyaan atau issue, hubungi administrator sistem.
