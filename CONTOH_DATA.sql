-- Contoh Data untuk Testing Sistem Beasiswa MDTA Al-Hijrah
-- Jalankan setelah migrasi database

-- 1. Data Kriteria (sudah ada di seeder, ini backup)
INSERT INTO `criteria` (`code`, `name`, `type`, `weight`, `description`, `is_active`) VALUES
('C1', 'Nilai Rapor', 'benefit', 0.30, 'Rata-rata nilai rapor semester terakhir (skala 0-100)', 1),
('C2', 'Penghasilan Orang Tua', 'cost', 0.40, 'Penghasilan orang tua per bulan dalam jutaan rupiah (semakin rendah semakin prioritas)', 1),
('C3', 'Jumlah Tanggungan', 'benefit', 0.20, 'Jumlah anak/tanggungan dalam keluarga (semakin banyak semakin prioritas)', 1),
('C4', 'Kehadiran', 'benefit', 0.10, 'Persentase kehadiran siswa (0-100)', 1);

-- 2. Data Siswa Contoh
INSERT INTO `students` (`nis`, `name`, `gender`, `class`, `address`, `phone`, `parent_name`, `parent_phone`, `is_active`) VALUES
('2024001', 'Ahmad Fauzi', 'Laki-laki', 'Kelas 5', 'Jl. Mawar No. 10, Jakarta', '081234567890', 'Bapak Fauzi', '081234567891', 1),
('2024002', 'Siti Nurhaliza', 'Perempuan', 'Kelas 5', 'Jl. Melati No. 15, Jakarta', '081234567892', 'Ibu Haliza', '081234567893', 1),
('2024003', 'Muhammad Rizki', 'Laki-laki', 'Kelas 6', 'Jl. Anggrek No. 20, Jakarta', '081234567894', 'Bapak Rizki', '081234567895', 1),
('2024004', 'Fatimah Azzahra', 'Perempuan', 'Kelas 6', 'Jl. Dahlia No. 25, Jakarta', '081234567896', 'Ibu Azzahra', '081234567897', 1),
('2024005', 'Abdullah Rahman', 'Laki-laki', 'Kelas 5', 'Jl. Kenanga No. 30, Jakarta', '081234567898', 'Bapak Rahman', '081234567899', 1),
('2024006', 'Aisyah Putri', 'Perempuan', 'Kelas 6', 'Jl. Tulip No. 35, Jakarta', '081234567800', 'Ibu Putri', '081234567801', 1),
('2024007', 'Umar Faruq', 'Laki-laki', 'Kelas 5', 'Jl. Sakura No. 40, Jakarta', '081234567802', 'Bapak Faruq', '081234567803', 1),
('2024008', 'Khadijah Maryam', 'Perempuan', 'Kelas 6', 'Jl. Teratai No. 45, Jakarta', '081234567804', 'Ibu Maryam', '081234567805', 1);

-- 3. Data Periode Beasiswa
INSERT INTO `periods` (`name`, `year`, `start_date`, `end_date`, `quota`, `status`, `description`) VALUES
('Beasiswa Semester Genap 2025/2026', 2026, '2026-01-01', '2026-02-28', 5, 'open', 'Periode beasiswa untuk semester genap tahun ajaran 2025/2026'),
('Beasiswa Semester Ganjil 2026/2027', 2026, '2026-07-01', '2026-08-31', 5, 'draft', 'Periode beasiswa untuk semester ganjil tahun ajaran 2026/2027');

-- 4. Data Pendaftaran (sesuaikan ID period dengan hasil insert)
-- Asumsi period_id = 1 untuk periode pertama
INSERT INTO `applications` (`period_id`, `student_id`, `status`, `application_date`, `notes`) VALUES
(1, 1, 'pending', '2026-01-15', 'Pendaftaran beasiswa semester genap'),
(1, 2, 'pending', '2026-01-16', 'Pendaftaran beasiswa semester genap'),
(1, 3, 'pending', '2026-01-17', 'Pendaftaran beasiswa semester genap'),
(1, 4, 'pending', '2026-01-18', 'Pendaftaran beasiswa semester genap'),
(1, 5, 'pending', '2026-01-19', 'Pendaftaran beasiswa semester genap'),
(1, 6, 'pending', '2026-01-20', 'Pendaftaran beasiswa semester genap'),
(1, 7, 'pending', '2026-01-21', 'Pendaftaran beasiswa semester genap'),
(1, 8, 'pending', '2026-01-22', 'Pendaftaran beasiswa semester genap');

-- 5. Data Penilaian (Assessments)
-- Format: application_id, criteria_id, value
-- Siswa 1 (Ahmad Fauzi)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(1, 1, 85.5),  -- Nilai Rapor
(1, 2, 2.5),   -- Penghasilan Orang Tua (2.5 juta)
(1, 3, 3),     -- Jumlah Tanggungan (3 anak)
(1, 4, 95.0);  -- Kehadiran

-- Siswa 2 (Siti Nurhaliza)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(2, 1, 90.0),  -- Nilai Rapor
(2, 2, 3.0),   -- Penghasilan Orang Tua (3 juta)
(2, 3, 2),     -- Jumlah Tanggungan (2 anak)
(2, 4, 92.0);  -- Kehadiran

-- Siswa 3 (Muhammad Rizki)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(3, 1, 88.0),  -- Nilai Rapor
(3, 2, 1.8),   -- Penghasilan Orang Tua (1.8 juta - paling rendah)
(3, 3, 5),     -- Jumlah Tanggungan (5 anak - paling banyak)
(3, 4, 90.0);  -- Kehadiran

-- Siswa 4 (Fatimah Azzahra)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(4, 1, 92.0),  -- Nilai Rapor (tertinggi)
(4, 2, 3.5),   -- Penghasilan Orang Tua (3.5 juta)
(4, 3, 2),     -- Jumlah Tanggungan (2 anak)
(4, 4, 96.0);  -- Kehadiran

-- Siswa 5 (Abdullah Rahman)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(5, 1, 82.0),  -- Nilai Rapor
(5, 2, 2.2),   -- Penghasilan Orang Tua (2.2 juta)
(5, 3, 4),     -- Jumlah Tanggungan (4 anak)
(5, 4, 88.0);  -- Kehadiran

-- Siswa 6 (Aisyah Putri)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(6, 1, 87.0),  -- Nilai Rapor
(6, 2, 2.8),   -- Penghasilan Orang Tua (2.8 juta)
(6, 3, 3),     -- Jumlah Tanggungan (3 anak)
(6, 4, 93.0);  -- Kehadiran

-- Siswa 7 (Umar Faruq)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(7, 1, 84.0),  -- Nilai Rapor
(7, 2, 2.0),   -- Penghasilan Orang Tua (2 juta)
(7, 3, 4),     -- Jumlah Tanggungan (4 anak)
(7, 4, 89.0);  -- Kehadiran

-- Siswa 8 (Khadijah Maryam)
INSERT INTO `assessments` (`application_id`, `criteria_id`, `value`) VALUES
(8, 1, 91.0),  -- Nilai Rapor
(8, 2, 3.2),   -- Penghasilan Orang Tua (3.2 juta)
(8, 3, 2),     -- Jumlah Tanggungan (2 anak)
(8, 4, 94.0);  -- Kehadiran

-- 6. Data Perbandingan Berpasangan AHP (Contoh)
-- Menggunakan skala Saaty 1-9
-- Format: criteria_1_id, criteria_2_id, value
-- Prioritas: Penghasilan Orang Tua > Nilai Rapor > Jumlah Tanggungan > Kehadiran
INSERT INTO `ahp_comparisons` (`criteria_1_id`, `criteria_2_id`, `value`) VALUES
-- C1 (Nilai Rapor) vs C2, C3, C4
(1, 2, 0.50),  -- C1 kurang penting dari C2 (Penghasilan lebih prioritas)
(1, 3, 2.00),  -- C1 sedikit lebih penting dari C3 (Nilai lebih penting dari tanggungan)
(1, 4, 4.00),  -- C1 lebih penting dari C4 (Nilai lebih penting dari kehadiran)

-- C2 (Penghasilan) vs C3, C4
(2, 3, 3.00),  -- C2 lebih penting dari C3 (Ekonomi prioritas utama)
(2, 4, 5.00),  -- C2 lebih penting dari C4 (Ekonomi jauh lebih penting dari kehadiran)

-- C3 (Tanggungan) vs C4
(3, 4, 3.00);  -- C3 lebih penting dari C4 (Tanggungan lebih penting dari kehadiran)

-- CATATAN:
-- Setelah insert data ini, lakukan:
-- 1. Akses menu AHP > Perbandingan
-- 2. Klik "Hitung Bobot Kriteria"
-- 3. Akses menu AHP > Ranking atau SAW > Ranking
-- 4. Pilih periode dan klik "Hitung Ranking"
