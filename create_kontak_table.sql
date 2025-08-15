-- Script untuk membuat tabel kontak di database
-- Jalankan script ini di phpMyAdmin atau MySQL client

-- Hapus tabel jika sudah ada (untuk testing)
DROP TABLE IF EXISTS `kontak`;

-- Membuat tabel kontak
CREATE TABLE `kontak` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `subjek` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('unread','read','replied','archived') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menambahkan data contoh untuk testing
INSERT INTO `kontak` (`nama`, `email`, `telepon`, `subjek`, `pesan`, `status`, `created_at`, `ip_address`) VALUES
('Ahmad Wijaya', 'ahmad.wijaya@email.com', '081234567890', 'Pendaftaran Siswa Baru', 'Selamat pagi, saya ingin menanyakan tentang syarat pendaftaran siswa baru untuk tahun ajaran 2025/2026. Apakah masih tersedia kuota?', 'unread', NOW(), '192.168.1.100'),
('Siti Nurhaliza', 'siti.nurhaliza@email.com', '082345678901', 'Informasi Ekstrakurikuler', 'Mohon informasi mengenai kegiatan ekstrakurikuler yang tersedia di sekolah. Anak saya tertarik dengan olahraga dan seni.', 'read', DATE_SUB(NOW(), INTERVAL 1 HOUR), '192.168.1.101'),
('Budi Santoso', 'budi.santoso@email.com', '083456789012', 'Konsultasi Prestasi Anak', 'Anak saya berprestasi di bidang matematika dan sains. Apakah sekolah memiliki program khusus untuk anak berbakat?', 'replied', DATE_SUB(NOW(), INTERVAL 2 HOUR), '192.168.1.102');

-- Query untuk memeriksa struktur tabel
DESCRIBE `kontak`;

-- Query untuk melihat data yang ada
SELECT * FROM `kontak` ORDER BY created_at DESC;
