<?php

/**
 * Model Kontak - Mengelola data pesan kontak dari pengunjung website
 */
class Kontak_model {
    private $table = 'kontak';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /**
     * Menyimpan pesan kontak dari pengunjung ke database
     * @param array $data Data pesan (nama, email, subjek, pesan)
     * @return bool True jika berhasil disimpan
     */
    public function simpanPesan($data) {
        // Gunakan method tambahKontak yang lebih lengkap
        return $this->tambahKontak($data);

        // Original method (commented untuk kompatibilitas)
        /*
        $query = "INSERT INTO kontak (nama, email, subjek, pesan) 
                  VALUES (:nama, :email, :subjek, :pesan)";

        $this->db->query($query);
        // Binding data untuk keamanan dari SQL injection
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('subjek', $data['subjek']);
        $this->db->bind('pesan', $data['pesan']);

        $this->db->execute();

        // Mengembalikan true jika berhasil
        // PDO akan melempar exception jika terjadi error
        return true;
        */
    }

    /**
     * Menambahkan pesan kontak baru dengan fitur lengkap untuk admin
     * @param array $data Data kontak yang akan disimpan
     * @return bool True jika berhasil, false jika gagal
     */
    public function tambahKontak($data) {
        try {
            // Validasi data
            if (empty($data['nama']) || empty($data['email']) || empty($data['pesan'])) {
                return false;
            }

            // Sanitasi data
            $nama = htmlspecialchars(strip_tags(trim($data['nama'])));
            $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
            $telepon = htmlspecialchars(strip_tags(trim($data['telepon'] ?? '')));
            $subjek = htmlspecialchars(strip_tags(trim($data['subjek'] ?? 'Kontak dari Website')));
            $pesan = htmlspecialchars(strip_tags(trim($data['pesan'])));

            // Simpan ke file atau database
            $kontakData = [
                'id' => time() . rand(100, 999), // ID unik sederhana
                'nama' => $nama,
                'email' => $email,
                'telepon' => $telepon,
                'subjek' => $subjek,
                'pesan' => $pesan,
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s'),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ];

            // Simpan ke file JSON (temporary storage)
            $this->saveToFile($kontakData);
            
            return true;

            // Query database (uncomment ketika database sudah ready)
            /*
            $query = "INSERT INTO kontak (nama, email, telepon, subjek, pesan, status, created_at) VALUES (:nama, :email, :telepon, :subjek, :pesan, 'unread', NOW())";
            
            $this->db->query($query);
            $this->db->bind('nama', $nama);
            $this->db->bind('email', $email);
            $this->db->bind('telepon', $telepon);
            $this->db->bind('subjek', $subjek);
            $this->db->bind('pesan', $pesan);

            return $this->db->execute();
            */

        } catch (Exception $e) {
            error_log("Tambah kontak error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan semua data kontak
     * @return array Array berisi semua data kontak
     */
    public function getAllKontak() {
        try {
            // Ambil dari file JSON
            return $this->getFromFile();

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC');
            return $this->db->resultSet();
            */

        } catch (Exception $e) {
            error_log("Get all kontak error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Mendapatkan kontak dengan filter dan pencarian
     * @param string $filter Filter status (all, unread, read, replied)
     * @param string $search Kata kunci pencarian
     * @param int $page Halaman saat ini
     * @param int $limit Jumlah data per halaman
     * @return array Array berisi data kontak yang difilter
     */
    public function getKontakWithFilter($filter = 'all', $search = '', $page = 1, $limit = 10) {
        try {
            $allKontak = $this->getAllKontak();
            $filteredKontak = [];

            foreach ($allKontak as $kontak) {
                // Filter berdasarkan status
                if ($filter !== 'all' && $kontak['status'] !== $filter) {
                    continue;
                }

                // Filter berdasarkan pencarian
                if (!empty($search)) {
                    $searchLower = strtolower($search);
                    if (strpos(strtolower($kontak['nama']), $searchLower) === false &&
                        strpos(strtolower($kontak['email']), $searchLower) === false &&
                        strpos(strtolower($kontak['subjek']), $searchLower) === false &&
                        strpos(strtolower($kontak['pesan']), $searchLower) === false) {
                        continue;
                    }
                }

                $filteredKontak[] = $kontak;
            }

            // Pagination
            $offset = ($page - 1) * $limit;
            return array_slice($filteredKontak, $offset, $limit);

        } catch (Exception $e) {
            error_log("Get kontak with filter error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Mendapatkan total kontak dengan filter
     * @param string $filter Filter status
     * @param string $search Kata kunci pencarian
     * @return int Jumlah total kontak
     */
    public function getTotalWithFilter($filter = 'all', $search = '') {
        $filteredKontak = $this->getKontakWithFilter($filter, $search, 1, 999999);
        return count($filteredKontak);
    }

    /**
     * Mendapatkan kontak berdasarkan ID
     * @param int $id ID kontak
     * @return array|false Data kontak atau false jika tidak ditemukan
     */
    public function getKontakById($id) {
        try {
            $allKontak = $this->getAllKontak();
            
            foreach ($allKontak as $kontak) {
                if ($kontak['id'] == $id) {
                    return $kontak;
                }
            }

            return false;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
            $this->db->bind('id', $id);
            return $this->db->single();
            */

        } catch (Exception $e) {
            error_log("Get kontak by ID error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan kontak terbaru
     * @param int $limit Jumlah kontak yang akan diambil
     * @return array Array berisi kontak terbaru
     */
    public function getKontakTerbaru($limit = 5) {
        try {
            $allKontak = $this->getAllKontak();
            
            // Urutkan berdasarkan tanggal terbaru
            usort($allKontak, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            return array_slice($allKontak, 0, $limit);

        } catch (Exception $e) {
            error_log("Get kontak terbaru error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Mendapatkan total kontak dengan filter
     * @param string $search Search term
     * @param string $status Status filter
     * @return int Total kontak
     */
    public function getTotalKontak($search = '', $status = 'all') {
        $kontak = $this->getAllKontak();
        
        if ($search || $status !== 'all') {
            $kontak = array_filter($kontak, function($item) use ($search, $status) {
                $searchMatch = empty($search) || 
                    stripos($item['nama'], $search) !== false ||
                    stripos($item['email'], $search) !== false ||
                    stripos($item['subjek'], $search) !== false;
                
                $statusMatch = $status === 'all' || $item['status'] === $status;
                
                return $searchMatch && $statusMatch;
            });
        }
        
        return count($kontak);
    }

    /**
     * Mendapatkan total kontak yang belum dibaca
     * @return int Total kontak unread
     */
    public function getTotalUnread() {
        $allKontak = $this->getAllKontak();
        $unreadCount = 0;
        
        foreach ($allKontak as $kontak) {
            if ($kontak['status'] === 'unread') {
                $unreadCount++;
            }
        }
        
        return $unreadCount;
    }

    /**
     * Mendapatkan kontak hari ini
     * @return int Jumlah kontak hari ini
     */
    public function getKontakToday() {
        $allKontak = $this->getAllKontak();
        $todayCount = 0;
        $today = date('Y-m-d');
        
        foreach ($allKontak as $kontak) {
            if (date('Y-m-d', strtotime($kontak['created_at'])) === $today) {
                $todayCount++;
            }
        }
        
        return $todayCount;
    }

    /**
     * Mendapatkan kontak bulan ini
     * @return int Jumlah kontak bulan ini
     */
    public function getKontakThisMonth() {
        $allKontak = $this->getAllKontak();
        $monthCount = 0;
        $thisMonth = date('Y-m');
        
        foreach ($allKontak as $kontak) {
            if (date('Y-m', strtotime($kontak['created_at'])) === $thisMonth) {
                $monthCount++;
            }
        }
        
        return $monthCount;
    }

    /**
     * Mark kontak sebagai sudah dibaca
     * @param int $id ID kontak
     * @return bool True jika berhasil
     */
    public function markAsRead($id) {
        return $this->updateStatus($id, 'read');
    }

    /**
     * Update status kontak
     * @param int $id ID kontak
     * @param string $status Status baru (unread, read, replied)
     * @return bool True jika berhasil
     */
    public function updateStatus($id, $status) {
        try {
            $allKontak = $this->getAllKontak();
            $updated = false;
            
            for ($i = 0; $i < count($allKontak); $i++) {
                if ($allKontak[$i]['id'] == $id) {
                    $allKontak[$i]['status'] = $status;
                    $allKontak[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $updated = true;
                    break;
                }
            }
            
            if ($updated) {
                $this->saveAllToFile($allKontak);
                return true;
            }
            
            return false;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('UPDATE ' . $this->table . ' SET status = :status, updated_at = NOW() WHERE id = :id');
            $this->db->bind('status', $status);
            $this->db->bind('id', $id);
            return $this->db->execute();
            */

        } catch (Exception $e) {
            error_log("Update status error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus kontak
     * @param int $id ID kontak
     * @return bool True jika berhasil
     */
    public function deleteKontak($id) {
        try {
            $allKontak = $this->getAllKontak();
            $filteredKontak = [];
            $deleted = false;
            
            foreach ($allKontak as $kontak) {
                if ($kontak['id'] != $id) {
                    $filteredKontak[] = $kontak;
                } else {
                    $deleted = true;
                }
            }
            
            if ($deleted) {
                $this->saveAllToFile($filteredKontak);
                return true;
            }
            
            return false;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
            $this->db->bind('id', $id);
            return $this->db->execute();
            */

        } catch (Exception $e) {
            error_log("Delete kontak error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Simpan data kontak ke file JSON (temporary storage)
     * @param array $data Data kontak
     */
    private function saveToFile($data) {
        $filename = __DIR__ . '/../../storage/kontak.json';
        $dir = dirname($filename);
        
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $existingData = [];
        if (file_exists($filename)) {
            $json = file_get_contents($filename);
            $existingData = json_decode($json, true) ?? [];
        }
        
        $existingData[] = $data;
        file_put_contents($filename, json_encode($existingData, JSON_PRETTY_PRINT));
    }

    /**
     * Simpan semua data kontak ke file JSON
     * @param array $allData Semua data kontak
     */
    private function saveAllToFile($allData) {
        $filename = __DIR__ . '/../../storage/kontak.json';
        $dir = dirname($filename);
        
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        file_put_contents($filename, json_encode($allData, JSON_PRETTY_PRINT));
    }

    /**
     * Ambil data kontak dari file JSON
     * @return array Data kontak
     */
    private function getFromFile() {
        $filename = __DIR__ . '/../../storage/kontak.json';
        
        if (!file_exists($filename)) {
            // Generate data dummy jika file tidak ada
            return $this->generateDummyData();
        }
        
        $json = file_get_contents($filename);
        $data = json_decode($json, true) ?? [];
        
        // Jika file kosong, generate data dummy
        if (empty($data)) {
            return $this->generateDummyData();
        }
        
        return $data;
    }

    /**
     * Generate data dummy untuk demo
     * @return array Data kontak dummy
     */
    private function generateDummyData() {
        return [
            [
                'id' => 1,
                'nama' => 'Ahmad Ridwan',
                'email' => 'ahmad.ridwan@email.com',
                'telepon' => '081234567890',
                'subjek' => 'Pertanyaan tentang Pendaftaran',
                'pesan' => 'Selamat pagi, saya ingin menanyakan tentang syarat-syarat pendaftaran siswa baru untuk tahun ajaran 2025/2026. Apakah ada tes masuk khusus?',
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'ip_address' => '192.168.1.100'
            ],
            [
                'id' => 2,
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@gmail.com',
                'telepon' => '081987654321',
                'subjek' => 'Informasi Ekstrakurikuler',
                'pesan' => 'Mohon informasi tentang kegiatan ekstrakurikuler yang tersedia di sekolah, khususnya untuk bidang seni dan olahraga.',
                'status' => 'read',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'ip_address' => '192.168.1.101'
            ],
            [
                'id' => 3,
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@yahoo.com',
                'telepon' => '082345678901',
                'subjek' => 'Konsultasi Karir',
                'pesan' => 'Saya lulusan SMA Negeri 1 Ternate tahun 2020. Ingin berkonsultasi tentang program alumni dan networking untuk pengembangan karir.',
                'status' => 'replied',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'ip_address' => '192.168.1.102'
            ],
            [
                'id' => 4,
                'nama' => 'Maya Dewi',
                'email' => 'maya.dewi@outlook.com',
                'telepon' => '083456789012',
                'subjek' => 'Kerjasama Institusi',
                'pesan' => 'Kami dari Universitas Negeri Jakarta ingin menjalin kerjasama dalam program persiapan kuliah dan beasiswa untuk siswa-siswi berprestasi.',
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                'ip_address' => '192.168.1.103'
            ],
            [
                'id' => 5,
                'nama' => 'Dr. Rachmat Hidayat',
                'email' => 'rachmat.hidayat@univ.ac.id',
                'telepon' => '084567890123',
                'subjek' => 'Program Pembinaan Guru',
                'pesan' => 'Selamat siang, kami menawarkan program pelatihan dan sertifikasi untuk guru-guru dalam bidang teknologi pendidikan dan metodologi pembelajaran modern.',
                'status' => 'read',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'ip_address' => '192.168.1.104'
            ]
        ];
    }

    /**
     * Get kontak baru (unread) count
     */
    public function getKontakBaru() {
        $kontak = $this->getAllKontak();
        return count(array_filter($kontak, function($item) {
            return $item['status'] === 'unread';
        }));
    }

    /**
     * Get kontak with pagination untuk admin
     */
    public function getKontakWithPagination($page = 1, $limit = 10, $search = '', $status = 'all') {
        $kontak = $this->getAllKontak();
        
        // Filter berdasarkan search dan status
        if ($search || $status !== 'all') {
            $kontak = array_filter($kontak, function($item) use ($search, $status) {
                $searchMatch = empty($search) || 
                    stripos($item['nama'], $search) !== false ||
                    stripos($item['email'], $search) !== false ||
                    stripos($item['subjek'], $search) !== false;
                
                $statusMatch = $status === 'all' || $item['status'] === $status;
                
                return $searchMatch && $statusMatch;
            });
        }
        
        // Sort by created_at desc
        usort($kontak, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        // Pagination
        $offset = ($page - 1) * $limit;
        return array_slice($kontak, $offset, $limit);
    }

    /**
     * Get recent kontak untuk dashboard
     */
    public function getRecentKontak($limit = 5) {
        $kontak = $this->getAllKontak();
        
        // Sort by created_at desc
        usort($kontak, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return array_slice($kontak, 0, $limit);
    }

    /**
     * Get kontak by ID
     */
    public function getKontakById($id) {
        $kontak = $this->getAllKontak();
        
        foreach ($kontak as $item) {
            if ($item['id'] == $id) {
                return $item;
            }
        }
        
        return null;
    }

    /**
     * Mark kontak as read
     */
    public function markAsRead($id) {
        // In real implementation, this would update database
        // For now, we'll simulate it
        return true;
    }

    /**
     * Update status kontak
     */
    public function updateStatus($id, $status) {
        // Validate status
        $validStatuses = ['unread', 'read', 'replied', 'archived'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }
        
        // In real implementation, this would update database
        // For now, we'll simulate it
        return true;
    }

    /**
     * Delete kontak
     */
    public function deleteKontak($id) {
        // In real implementation, this would delete from database
        // For now, we'll simulate it
        return true;
    }

    /**
     * Get monthly statistics untuk chart
     */
    public function getMonthlyStats() {
        $kontak = $this->getAllKontak();
        $monthlyStats = [];
        
        // Generate data untuk 12 bulan terakhir
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-{$i} months"));
            $monthName = date('M Y', strtotime("-{$i} months"));
            
            $count = count(array_filter($kontak, function($item) use ($month) {
                return date('Y-m', strtotime($item['created_at'])) === $month;
            }));
            
            $monthlyStats[] = [
                'month' => $monthName,
                'count' => $count
            ];
        }
        
        return $monthlyStats;
    }

    /**
     * Get status statistics
     */
    public function getStatusStats() {
        $kontak = $this->getAllKontak();
        
        $stats = [
            'unread' => 0,
            'read' => 0,
            'replied' => 0,
            'archived' => 0
        ];
        
        foreach ($kontak as $item) {
            if (isset($stats[$item['status']])) {
                $stats[$item['status']]++;
            }
        }
        
        return $stats;
    }
}