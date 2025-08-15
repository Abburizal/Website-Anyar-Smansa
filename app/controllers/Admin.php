<?php

/**
 * Controller Admin - Mengelola panel admin
 */
class Admin extends Controller {
    
    public function __construct() {
        // Check if user is logged in
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
        
        $this->kontakModel = $this->model('Kontak_model');
        $this->beritaModel = $this->model('Berita_model');
        $this->kegiatanModel = $this->model('Kegiatan_model');
    }

    /**
     * Dashboard utama admin
     */
    public function index() {
        // Get statistics data
        $data['title'] = 'Dashboard Admin - SMA Negeri 1 Kota Ternate';
        $data['total_kontak'] = $this->kontakModel->getTotalKontak();
        $data['kontak_baru'] = $this->kontakModel->getKontakBaru();
        $data['total_berita'] = count($this->beritaModel->getSemuaBerita());
        $data['total_kegiatan'] = count($this->kegiatanModel->getSemuaKegiatan());
        $data['recent_kontak'] = $this->kontakModel->getRecentKontak(5);
        
        // Get monthly statistics for chart
        $data['monthly_stats'] = $this->kontakModel->getMonthlyStats();
        
        // Add admin info
        $data['admin'] = [
            'name' => $_SESSION['admin_name'] ?? 'Administrator',
            'role' => $_SESSION['admin_role'] ?? 'admin'
        ];
        
        $this->view('admin/dashboard', $data);
    }

    /**
     * Manajemen kontak - daftar semua pesan
     */
    public function kontak() {
        $data['title'] = 'Manajemen Kontak - Admin Panel';
        
        // Handle search and filter
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? 'all';
        $limit = $_GET['limit'] ?? 10;
        $page = $_GET['page'] ?? 1;
        
        $data['kontak_list'] = $this->kontakModel->getKontakWithPagination($page, $limit, $search, $status);
        $data['total_kontak'] = $this->kontakModel->getTotalKontak($search, $status);
        $data['total_pages'] = ceil($data['total_kontak'] / $limit);
        $data['current_page'] = $page;
        $data['search'] = $search;
        $data['status'] = $status;
        $data['limit'] = $limit;
        
        $this->view('admin/kontak/index', $data);
    }

    /**
     * Detail pesan kontak
     */
    public function kontak_detail($id) {
        if (!$id || !is_numeric($id)) {
            header('Location: ' . BASEURL . '/admin/kontak');
            exit;
        }
        
        $kontak = $this->kontakModel->getKontakById($id);
        if (!$kontak) {
            Flasher::setFlash('Error', 'Pesan kontak tidak ditemukan.', 'danger');
            header('Location: ' . BASEURL . '/admin/kontak');
            exit;
        }
        
        // Mark as read
        $this->kontakModel->markAsRead($id);
        
        $data['title'] = 'Detail Kontak - Admin Panel';
        $data['kontak'] = $kontak;
        
        $this->view('admin/kontak/detail', $data);
    }

    /**
     * Update status pesan kontak
     */
    public function kontak_update_status() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? '';
            $status = $_POST['status'] ?? '';
            
            if ($this->kontakModel->updateStatus($id, $status)) {
                echo json_encode(['success' => true, 'message' => 'Status berhasil diupdate']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupdate status']);
            }
        }
    }

    /**
     * Hapus pesan kontak
     */
    public function kontak_delete($id) {
        if (!$id || !is_numeric($id)) {
            Flasher::setFlash('Error', 'ID tidak valid.', 'danger');
            header('Location: ' . BASEURL . '/admin/kontak');
            exit;
        }
        
        if ($this->kontakModel->deleteKontak($id)) {
            Flasher::setFlash('Berhasil', 'Pesan kontak berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Error', 'Gagal menghapus pesan kontak.', 'danger');
        }
        
        header('Location: ' . BASEURL . '/admin/kontak');
        exit;
    }

    /**
     * Manajemen berita
     */
    public function berita() {
        $data['title'] = 'Manajemen Berita - Admin Panel';
        $data['berita_list'] = $this->beritaModel->getSemuaBerita();
        
        $this->view('admin/berita/index', $data);
    }

    /**
     * Tambah berita baru
     */
    public function berita_add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form submission
            $result = $this->beritaModel->addBerita($_POST);
            if ($result) {
                Flasher::setFlash('Berhasil', 'Berita berhasil ditambahkan.', 'success');
                header('Location: ' . BASEURL . '/admin/berita');
                exit;
            } else {
                Flasher::setFlash('Error', 'Gagal menambahkan berita.', 'danger');
            }
        }
        
        $data['title'] = 'Tambah Berita - Admin Panel';
        $this->view('admin/berita/add', $data);
    }

    /**
     * Edit berita
     */
    public function berita_edit($id) {
        if (!$id || !is_numeric($id)) {
            header('Location: ' . BASEURL . '/admin/berita');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form submission
            $result = $this->beritaModel->updateBerita($id, $_POST);
            if ($result) {
                Flasher::setFlash('Berhasil', 'Berita berhasil diupdate.', 'success');
                header('Location: ' . BASEURL . '/admin/berita');
                exit;
            } else {
                Flasher::setFlash('Error', 'Gagal mengupdate berita.', 'danger');
            }
        }
        
        $data['title'] = 'Edit Berita - Admin Panel';
        $data['berita'] = $this->beritaModel->getBeritaById($id);
        
        $this->view('admin/berita/edit', $data);
    }

    /**
     * Hapus berita
     */
    public function berita_delete($id) {
        if (!$id || !is_numeric($id)) {
            Flasher::setFlash('Error', 'ID tidak valid.', 'danger');
            header('Location: ' . BASEURL . '/admin/berita');
            exit;
        }
        
        if ($this->beritaModel->deleteBerita($id)) {
            Flasher::setFlash('Berhasil', 'Berita berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Error', 'Gagal menghapus berita.', 'danger');
        }
        
        header('Location: ' . BASEURL . '/admin/berita');
        exit;
    }

    /**
     * Manajemen kegiatan
     */
    public function kegiatan() {
        $data['title'] = 'Manajemen Kegiatan - Admin Panel';
        $data['kegiatan_list'] = $this->kegiatanModel->getSemuaKegiatan();
        
        $this->view('admin/kegiatan/index', $data);
    }

    /**
     * Tambah kegiatan baru
     */
    public function kegiatan_add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form submission
            $result = $this->kegiatanModel->addKegiatan($_POST);
            if ($result) {
                Flasher::setFlash('Berhasil', 'Kegiatan berhasil ditambahkan.', 'success');
                header('Location: ' . BASEURL . '/admin/kegiatan');
                exit;
            } else {
                Flasher::setFlash('Error', 'Gagal menambahkan kegiatan.', 'danger');
            }
        }
        
        $data['title'] = 'Tambah Kegiatan - Admin Panel';
        $this->view('admin/kegiatan/add', $data);
    }

    /**
     * Edit kegiatan
     */
    public function kegiatan_edit($id) {
        if (!$id || !is_numeric($id)) {
            header('Location: ' . BASEURL . '/admin/kegiatan');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form submission
            $result = $this->kegiatanModel->updateKegiatan($id, $_POST);
            if ($result) {
                Flasher::setFlash('Berhasil', 'Kegiatan berhasil diupdate.', 'success');
                header('Location: ' . BASEURL . '/admin/kegiatan');
                exit;
            } else {
                Flasher::setFlash('Error', 'Gagal mengupdate kegiatan.', 'danger');
            }
        }
        
        $data['title'] = 'Edit Kegiatan - Admin Panel';
        $data['kegiatan'] = $this->kegiatanModel->getKegiatanById($id);
        
        $this->view('admin/kegiatan/edit', $data);
    }

    /**
     * Hapus kegiatan
     */
    public function kegiatan_delete($id) {
        if (!$id || !is_numeric($id)) {
            Flasher::setFlash('Error', 'ID tidak valid.', 'danger');
            header('Location: ' . BASEURL . '/admin/kegiatan');
            exit;
        }
        
        if ($this->kegiatanModel->deleteKegiatan($id)) {
            Flasher::setFlash('Berhasil', 'Kegiatan berhasil dihapus.', 'success');
        } else {
            Flasher::setFlash('Error', 'Gagal menghapus kegiatan.', 'danger');
        }
        
        header('Location: ' . BASEURL . '/admin/kegiatan');
        exit;
    }

    /**
     * Settings admin
     */
    public function settings() {
        $data['title'] = 'Pengaturan - Admin Panel';
        
        // Add admin info
        $data['admin'] = [
            'name' => $_SESSION['admin_name'] ?? 'Administrator',
            'username' => $_SESSION['admin_username'] ?? 'admin',
            'email' => $_SESSION['admin_email'] ?? 'admin@sman1-ternate.sch.id',
            'role' => $_SESSION['admin_role'] ?? 'admin',
            'bio' => $_SESSION['admin_bio'] ?? 'Administrator SMA Negeri 1 Kota Ternate'
        ];
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle settings update
            $website_name = $_POST['website_name'] ?? '';
            $website_description = $_POST['website_description'] ?? '';
            $contact_email = $_POST['contact_email'] ?? '';
            $contact_phone = $_POST['contact_phone'] ?? '';
            
            // In real implementation, save to database or config file
            Flasher::setFlash('Berhasil', 'Pengaturan berhasil disimpan.', 'success');
        }
        
        // Get current settings (dummy data for now)
        $data['settings'] = [
            'website_name' => 'SMA Negeri 1 Kota Ternate',
            'website_description' => 'Sekolah Menengah Atas unggulan di Kota Ternate dengan fasilitas modern dan tenaga pengajar berkualitas.',
            'contact_email' => 'info@sman1ternate.sch.id',
            'contact_phone' => '(0921) 3121234',
            'address' => 'Jl. Pahlawan No. 123, Ternate, Maluku Utara',
            'social_facebook' => 'https://facebook.com/sman1ternate',
            'social_instagram' => 'https://instagram.com/sman1ternate',
            'social_youtube' => 'https://youtube.com/sman1ternate'
        ];
        
        $this->view('admin/settings', $data);
    }

    /**
     * Profile admin
     */
    public function profile() {
        $data['title'] = 'Profile Admin - Admin Panel';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle profile update
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $old_password = $_POST['old_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            // Validate and update profile
            if (!empty($new_password)) {
                if ($new_password !== $confirm_password) {
                    Flasher::setFlash('Error', 'Password baru dan konfirmasi tidak cocok.', 'danger');
                } else {
                    // In real implementation, verify old password and update
                    Flasher::setFlash('Berhasil', 'Profile berhasil diupdate.', 'success');
                }
            } else {
                // Update without password change
                Flasher::setFlash('Berhasil', 'Profile berhasil diupdate.', 'success');
            }
        }
        
        $data['admin_info'] = [
            'username' => $_SESSION['admin_username'] ?? 'admin',
            'email' => 'admin@sman1ternate.sch.id',
            'login_time' => $_SESSION['admin_login_time'] ?? date('Y-m-d H:i:s'),
            'last_login' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'total_logins' => 156
        ];
        
        $this->view('admin/profile', $data);
    }

    /**
     * Media management
     */
    public function media() {
        $data['title'] = 'Manajemen Media - Admin Panel';
        
        // Get media files (dummy data for now)
        $data['media_files'] = [
            [
                'id' => 1,
                'filename' => 'logo_sma1_ternate.jpg',
                'path' => BASEURL . '/img/logo_sma1_ternate.jpg',
                'size' => '2.5 MB',
                'type' => 'image/jpeg',
                'uploaded_at' => date('Y-m-d H:i:s', strtotime('-1 week'))
            ],
            [
                'id' => 2,
                'filename' => 'profil_sma1_ternate.jpg',
                'path' => BASEURL . '/img/profil_sma1_ternate.jpg',
                'size' => '3.2 MB',
                'type' => 'image/jpeg',
                'uploaded_at' => date('Y-m-d H:i:s', strtotime('-2 weeks'))
            ],
            [
                'id' => 3,
                'filename' => 'kegiatan_kemerdekaan.png',
                'path' => BASEURL . '/img/kegiatan_kemerdekaan.png',
                'size' => '1.8 MB',
                'type' => 'image/png',
                'uploaded_at' => date('Y-m-d H:i:s', strtotime('-3 weeks'))
            ]
        ];
        
        $this->view('admin/media', $data);
    }

    /**
     * Upload media file
     */
    public function media_upload() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['media_file'])) {
            $upload_dir = '../public/img/';
            $file = $_FILES['media_file'];
            
            // Validate file
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($file['type'], $allowed_types)) {
                Flasher::setFlash('Error', 'Tipe file tidak diizinkan.', 'danger');
                header('Location: ' . BASEURL . '/admin/media');
                exit;
            }
            
            // Generate unique filename
            $filename = time() . '_' . $file['name'];
            $upload_path = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                Flasher::setFlash('Berhasil', 'File berhasil diupload.', 'success');
            } else {
                Flasher::setFlash('Error', 'Gagal mengupload file.', 'danger');
            }
        }
        
        header('Location: ' . BASEURL . '/admin/media');
        exit;
    }

    /**
     * Delete media file
     */
    public function media_delete($filename) {
        if (empty($filename)) {
            Flasher::setFlash('Error', 'Filename tidak valid.', 'danger');
            header('Location: ' . BASEURL . '/admin/media');
            exit;
        }
        
        $file_path = '../public/img/' . $filename;
        if (file_exists($file_path)) {
            if (unlink($file_path)) {
                Flasher::setFlash('Berhasil', 'File berhasil dihapus.', 'success');
            } else {
                Flasher::setFlash('Error', 'Gagal menghapus file.', 'danger');
            }
        } else {
            Flasher::setFlash('Error', 'File tidak ditemukan.', 'danger');
        }
        
        header('Location: ' . BASEURL . '/admin/media');
        exit;
    }

    /**
     * Analytics dashboard
     */
    public function analytics() {
        $data['title'] = 'Analytics - Admin Panel';
        
        // Get analytics data (dummy data for now)
        $data['analytics'] = [
            'total_visitors' => 15420,
            'monthly_visitors' => 3250,
            'weekly_visitors' => 845,
            'daily_visitors' => 120,
            'bounce_rate' => 35.2,
            'avg_session_duration' => '00:03:45',
            'top_pages' => [
                ['page' => '/home', 'views' => 4520, 'percentage' => 35.2],
                ['page' => '/berita', 'views' => 2840, 'percentage' => 22.1],
                ['page' => '/kegiatan', 'views' => 1960, 'percentage' => 15.3],
                ['page' => '/tentang', 'views' => 1420, 'percentage' => 11.1],
                ['page' => '/kontak', 'views' => 980, 'percentage' => 7.6]
            ]
        ];
        
        $this->view('admin/analytics', $data);
    }

    /**
     * Update profil admin
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $admin_name = trim($_POST['admin_name'] ?? '');
                $admin_username = trim($_POST['admin_username'] ?? '');
                $admin_email = trim($_POST['admin_email'] ?? '');
                $admin_role = trim($_POST['admin_role'] ?? '');
                $admin_bio = trim($_POST['admin_bio'] ?? '');
                
                // Validasi input
                if (empty($admin_name) || empty($admin_username) || empty($admin_email)) {
                    Flasher::setFlash('Gagal', 'Semua field wajib diisi!', 'danger');
                    header('Location: ' . BASEURL . '/admin/settings');
                    exit;
                }
                
                // Update session data
                $_SESSION['admin_name'] = $admin_name;
                $_SESSION['admin_username'] = $admin_username;
                $_SESSION['admin_email'] = $admin_email;
                $_SESSION['admin_role'] = $admin_role;
                $_SESSION['admin_bio'] = $admin_bio;
                
                Flasher::setFlash('Berhasil', 'Profil admin berhasil diperbarui!', 'success');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
                
            } catch (Exception $e) {
                error_log("Update profile error: " . $e->getMessage());
                Flasher::setFlash('Error', 'Terjadi kesalahan sistem.', 'danger');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Ganti password admin
     */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $current_password = trim($_POST['current_password'] ?? '');
                $new_password = trim($_POST['new_password'] ?? '');
                $confirm_password = trim($_POST['confirm_password'] ?? '');
                
                // Validasi input
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    Flasher::setFlash('Gagal', 'Semua field password harus diisi!', 'danger');
                    header('Location: ' . BASEURL . '/admin/settings');
                    exit;
                }
                
                if ($new_password !== $confirm_password) {
                    Flasher::setFlash('Gagal', 'Password baru dan konfirmasi password tidak sama!', 'danger');
                    header('Location: ' . BASEURL . '/admin/settings');
                    exit;
                }
                
                if (strlen($new_password) < 8) {
                    Flasher::setFlash('Gagal', 'Password minimal 8 karakter!', 'danger');
                    header('Location: ' . BASEURL . '/admin/settings');
                    exit;
                }
                
                // Verifikasi password lama (dummy untuk sekarang)
                if ($current_password !== 'admin123') {
                    Flasher::setFlash('Gagal', 'Password saat ini salah!', 'danger');
                    header('Location: ' . BASEURL . '/admin/settings');
                    exit;
                }
                
                // Simpan password baru (dummy - dalam implementasi real harus di-hash)
                // $_SESSION['admin_password'] = password_hash($new_password, PASSWORD_DEFAULT);
                
                Flasher::setFlash('Berhasil', 'Password berhasil diubah!', 'success');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
                
            } catch (Exception $e) {
                error_log("Change password error: " . $e->getMessage());
                Flasher::setFlash('Error', 'Terjadi kesalahan sistem.', 'danger');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Update pengaturan sistem
     */
    public function updateSystem() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Ambil data form
                $settings = [
                    'site_name' => trim($_POST['site_name'] ?? ''),
                    'site_tagline' => trim($_POST['site_tagline'] ?? ''),
                    'site_description' => trim($_POST['site_description'] ?? ''),
                    'school_phone' => trim($_POST['school_phone'] ?? ''),
                    'school_email' => trim($_POST['school_email'] ?? ''),
                    'school_address' => trim($_POST['school_address'] ?? ''),
                    'smtp_host' => trim($_POST['smtp_host'] ?? ''),
                    'smtp_port' => trim($_POST['smtp_port'] ?? '')
                ];
                
                // Simpan ke session (dalam implementasi real simpan ke database)
                $_SESSION['system_settings'] = $settings;
                
                Flasher::setFlash('Berhasil', 'Pengaturan sistem berhasil disimpan!', 'success');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
                
            } catch (Exception $e) {
                error_log("Update system error: " . $e->getMessage());
                Flasher::setFlash('Error', 'Terjadi kesalahan sistem.', 'danger');
                header('Location: ' . BASEURL . '/admin/settings');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Export data kontak ke Excel
     */
    public function exportKontak() {
        try {
            $kontakList = $this->kontakModel->getAllKontak();
            
            // Set headers untuk download Excel
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="data_kontak_' . date('Y-m-d') . '.xls"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Output Excel content
            echo '<table border="1">';
            echo '<tr>';
            echo '<th>No</th>';
            echo '<th>Nama</th>';
            echo '<th>Email</th>';
            echo '<th>Telepon</th>';
            echo '<th>Subjek</th>';
            echo '<th>Pesan</th>';
            echo '<th>Status</th>';
            echo '<th>Tanggal</th>';
            echo '</tr>';
            
            $no = 1;
            foreach ($kontakList as $kontak) {
                echo '<tr>';
                echo '<td>' . $no++ . '</td>';
                echo '<td>' . htmlspecialchars($kontak['nama']) . '</td>';
                echo '<td>' . htmlspecialchars($kontak['email']) . '</td>';
                echo '<td>' . htmlspecialchars($kontak['telepon']) . '</td>';
                echo '<td>' . htmlspecialchars($kontak['subjek']) . '</td>';
                echo '<td>' . htmlspecialchars($kontak['pesan']) . '</td>';
                echo '<td>' . htmlspecialchars($kontak['status']) . '</td>';
                echo '<td>' . $kontak['created_at'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
            exit;
            
        } catch (Exception $e) {
            error_log("Export kontak error: " . $e->getMessage());
            Flasher::setFlash('Error', 'Gagal export data kontak.', 'danger');
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Backup database
     */
    public function backupDatabase() {
        try {
            // Set headers untuk download SQL
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="backup_database_' . date('Y-m-d_H-i-s') . '.sql"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Output SQL backup (dummy content)
            echo "-- Database Backup SMA Negeri 1 Kota Ternate\n";
            echo "-- Generated on: " . date('Y-m-d H:i:s') . "\n\n";
            echo "-- Table structure for table `kontak`\n";
            echo "CREATE TABLE IF NOT EXISTS `kontak` (\n";
            echo "  `id` int(11) NOT NULL AUTO_INCREMENT,\n";
            echo "  `nama` varchar(255) NOT NULL,\n";
            echo "  `email` varchar(255) NOT NULL,\n";
            echo "  `telepon` varchar(20) DEFAULT NULL,\n";
            echo "  `subjek` varchar(255) NOT NULL,\n";
            echo "  `pesan` text NOT NULL,\n";
            echo "  `status` enum('unread','read','replied') DEFAULT 'unread',\n";
            echo "  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,\n";
            echo "  PRIMARY KEY (`id`)\n";
            echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8;\n\n";
            
            echo "-- Sample data would be exported here in real implementation\n";
            echo "-- End of backup\n";
            exit;
            
        } catch (Exception $e) {
            error_log("Backup database error: " . $e->getMessage());
            Flasher::setFlash('Error', 'Gagal backup database.', 'danger');
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Generate laporan statistik
     */
    public function generateReport() {
        try {
            $stats = [
                'total_kontak' => $this->kontakModel->getTotalKontak(),
                'kontak_baru' => $this->kontakModel->getKontakBaru(),
                'kontak_bulan_ini' => $this->kontakModel->getKontakBulanIni(),
                'total_berita' => count($this->beritaModel->getSemuaBerita()),
                'total_kegiatan' => count($this->kegiatanModel->getSemuaKegiatan())
            ];
            
            // Set headers untuk download PDF (dalam implementasi real gunakan library PDF)
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="laporan_statistik_' . date('Y-m-d') . '.txt"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Output report content
            echo "LAPORAN STATISTIK WEBSITE SMA NEGERI 1 KOTA TERNATE\n";
            echo "Generated on: " . date('Y-m-d H:i:s') . "\n";
            echo str_repeat("=", 50) . "\n\n";
            echo "STATISTIK KONTAK:\n";
            echo "- Total Kontak: " . $stats['total_kontak'] . "\n";
            echo "- Kontak Baru: " . $stats['kontak_baru'] . "\n";
            echo "- Kontak Bulan Ini: " . $stats['kontak_bulan_ini'] . "\n\n";
            echo "STATISTIK KONTEN:\n";
            echo "- Total Berita: " . $stats['total_berita'] . "\n";
            echo "- Total Kegiatan: " . $stats['total_kegiatan'] . "\n\n";
            echo "End of Report\n";
            exit;
            
        } catch (Exception $e) {
            error_log("Generate report error: " . $e->getMessage());
            Flasher::setFlash('Error', 'Gagal generate laporan.', 'danger');
            header('Location: ' . BASEURL . '/admin/settings');
            exit;
        }
    }

    /**
     * Toggle maintenance mode
     */
    public function toggleMaintenance() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $currentStatus = $_SESSION['maintenance_mode'] ?? false;
                $newStatus = !$currentStatus;
                $_SESSION['maintenance_mode'] = $newStatus;
                
                $message = $newStatus ? 'Mode maintenance diaktifkan' : 'Mode maintenance dinonaktifkan';
                
                echo json_encode([
                    'success' => true, 
                    'message' => $message,
                    'status' => $newStatus
                ]);
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Gagal mengubah mode maintenance'
                ]);
            }
        }
    }
}
