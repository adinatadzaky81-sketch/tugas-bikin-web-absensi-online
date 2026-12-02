CREATE DATABASE IF NOT EXISTS presensi_siswa CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE presensi_siswa;

CREATE TABLE IF NOT EXISTS kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(30) NOT NULL,
    tahun_ajaran VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','guru','siswa') NOT NULL,
    kelas_id INT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kelas_id INT NOT NULL,
    hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    mata_pelajaran VARCHAR(100) NOT NULL,
    guru_id INT NULL,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS presensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir','Izin','Sakit','Alpa') NOT NULL,
    catatan VARCHAR(255) NULL,
    dicatat_oleh INT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unik_presensi (siswa_id, tanggal),
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS pengajuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jenis ENUM('Izin','Sakit') NOT NULL,
    alasan TEXT NOT NULL,
    foto_surat VARCHAR(255) NOT NULL,
    status ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan_guru VARCHAR(255) NULL,
    diproses_oleh INT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (diproses_oleh) REFERENCES users(id) ON DELETE SET NULL
);

-- Akun contoh untuk login pertama:
-- Admin: admin / password
-- Guru: guru / password
-- Siswa: siswa / password
-- Password contoh disimpan sebagai hash yang dibuat dengan password_hash().
INSERT INTO kelas (nama_kelas, tahun_ajaran)
SELECT 'XI PPLG 1', '2026/2027'
WHERE NOT EXISTS (SELECT 1 FROM kelas WHERE nama_kelas='XI PPLG 1' AND tahun_ajaran='2026/2027');

INSERT INTO users (nama, username, password, role, kelas_id)
SELECT 'Admin Sekolah', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='admin');

INSERT INTO users (nama, username, password, role, kelas_id)
SELECT 'Guru Contoh', 'guru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'guru', NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='guru');

INSERT INTO users (nama, username, password, role, kelas_id)
SELECT 'Siswa Contoh', 'siswa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'siswa',
       (SELECT id FROM kelas WHERE nama_kelas='XI PPLG 1' AND tahun_ajaran='2026/2027' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='siswa');
