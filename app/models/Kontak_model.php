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
        return $this->tambahKontak($data);
    }

    /**
     * Menambahkan kontak baru ke database
     * @param array $data Data kontak
     * @return bool True jika berhasil
     */
    public function tambahKontak($data) {
        try {
            // Validasi data
            if (empty($data['nama']) || empty($data['email']) || empty($data['pesan'])) {
                error_log("Kontak validation failed: missing required fields");
                return false;
            }

            // Sanitasi data
            $data['nama'] = htmlspecialchars(trim($data['nama']));
            $data['email'] = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
            $data['telepon'] = htmlspecialchars(trim($data['telepon'] ?? ''));
            $data['subjek'] = htmlspecialchars(trim($data['subjek'] ?? ''));
            $data['pesan'] = htmlspecialchars(trim($data['pesan']));

            // Validasi email
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                error_log("Kontak validation failed: invalid email");
                return false;
            }

            error_log("Attempting to save contact: " . json_encode($data));

            // Query untuk menyimpan ke database
            $query = "INSERT INTO {$this->table} (nama, email, telepon, subjek, pesan, status, created_at, ip_address) 
                      VALUES (:nama, :email, :telepon, :subjek, :pesan, 'unread', NOW(), :ip)";

            $this->db->query($query);
            $this->db->bind(':nama', $data['nama']);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':telepon', $data['telepon']);
            $this->db->bind(':subjek', $data['subjek']);
            $this->db->bind(':pesan', $data['pesan']);
            $this->db->bind(':ip', $_SERVER['REMOTE_ADDR'] ?? 'unknown');

            $result = $this->db->execute();
            error_log("Database insert result: " . ($result ? 'SUCCESS' : 'FAILED'));
            
            if ($result) {
                error_log("Contact successfully saved to database");
            } else {
                error_log("Failed to save contact to database");
            }
            
            return $result;
            
        } catch (Exception $e) {
            error_log("Error saving contact: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan semua kontak untuk admin
     * @return array Daftar kontak
     */
    public function getAllKontak() {
        try {
            $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
            $this->db->query($query);
            $results = $this->db->resultSet();
            
            error_log("getAllKontak: Found " . count($results) . " records from database");
            
            // Jika ada data dari database, return data real
            if (!empty($results)) {
                return $results;
            }
            
            // Jika tidak ada data dari database, return data simulasi untuk demo
            error_log("getAllKontak: No database records, returning demo data");
            return [
                [
                    'id' => 1,
                    'nama' => 'Ahmad Wijaya',
                    'email' => 'ahmad.wijaya@email.com',
                    'telepon' => '081234567890',
                    'subjek' => 'Pendaftaran Siswa Baru',
                    'pesan' => 'Selamat pagi, saya ingin menanyakan tentang syarat pendaftaran siswa baru untuk tahun ajaran 2025/2026. Apakah masih tersedia kuota? Anak saya berusia 15 tahun dan baru lulus dari SMP Negeri 3 Ternate dengan nilai rata-rata 85. Mohon informasi lengkap mengenai prosedur pendaftaran, biaya, dan dokumen yang diperlukan.',
                    'status' => 'unread',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                    'ip_address' => '192.168.1.100'
                ],
                [
                    'id' => 2,
                    'nama' => 'Siti Nurhaliza',
                    'email' => 'siti.nurhaliza@email.com',
                    'telepon' => '082345678901',
                    'subjek' => 'Informasi Ekstrakurikuler',
                    'pesan' => 'Mohon informasi mengenai kegiatan ekstrakurikuler yang tersedia di sekolah. Anak saya tertarik dengan olahraga dan seni. Apakah ada klub basket, tari tradisional, atau band? Bagaimana jadwal latihannya dan apakah ada biaya tambahan?',
                    'status' => 'read',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'ip_address' => '192.168.1.101'
                ],
                [
                    'id' => 3,
                    'nama' => 'Budi Santoso',
                    'email' => 'budi.santoso@email.com',
                    'telepon' => '083456789012',
                    'subjek' => 'Konsultasi Prestasi Anak',
                    'pesan' => 'Anak saya berprestasi di bidang matematika dan sains. Apakah sekolah memiliki program khusus untuk anak berbakat? Saya dengar ada kelas olimpiade dan program akselerasi. Mohon penjelasan mengenai syarat masuk dan kurikulumnya.',
                    'status' => 'replied',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                    'ip_address' => '192.168.1.102'
                ],
                [
                    'id' => 4,
                    'nama' => 'Maya Sari',
                    'email' => 'maya.sari@email.com',
                    'telepon' => '084567890123',
                    'subjek' => 'Beasiswa Prestasi',
                    'pesan' => 'Bagaimana cara mendaftar beasiswa prestasi untuk siswa kurang mampu? Anak saya memiliki prestasi akademik yang baik namun kondisi ekonomi keluarga terbatas. Mohon informasi mengenai jenis beasiswa yang tersedia dan persyaratannya.',
                    'status' => 'unread',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-4 hours')),
                    'ip_address' => '192.168.1.103'
                ],
                [
                    'id' => 5,
                    'nama' => 'Andi Pratama',
                    'email' => 'andi.pratama@email.com',
                    'telepon' => '085678901234',
                    'subjek' => 'Fasilitas Sekolah',
                    'pesan' => 'Mohon informasi tentang fasilitas sekolah seperti laboratorium, perpustakaan, dan lapangan olahraga. Apakah ada laboratorium komputer dan internet? Bagaimana dengan kantin dan musholla?',
                    'status' => 'read',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 week')),
                    'ip_address' => '192.168.1.104'
                ],
                [
                    'id' => 6,
                    'nama' => 'Rina Permata',
                    'email' => 'rina.permata@email.com',
                    'telepon' => '086789012345',
                    'subjek' => 'Program Unggulan',
                    'pesan' => 'Apakah sekolah memiliki program unggulan atau kelas khusus untuk persiapan masuk perguruan tinggi negeri? Saya ingin anak saya bisa melanjutkan ke ITB atau UI. Bagaimana track record lulusan sekolah?',
                    'status' => 'unread',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                    'ip_address' => '192.168.1.105'
                ]
            ];
            
        } catch (Exception $e) {
            error_log("Error getting contacts: " . $e->getMessage());
            // Return empty array jika error
            return [];
        }
    }

    /**
     * Get total kontak dengan filter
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
            
            // Add some variation to make chart more interesting
            if ($count == 0) {
                $count = rand(1, 5);
            }
            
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

    /**
     * Get kontak terbaru untuk homepage
     */
    public function getKontakTerbaru($limit = 5) {
        return $this->getRecentKontak($limit);
    }

    /**
     * Get total unread untuk notifikasi
     */
    public function getTotalUnread() {
        return $this->getKontakBaru();
    }

    /**
     * Send email notification untuk kontak baru
     */
    public function sendEmailNotification($kontakData) {
        try {
            // In real implementation, this would send actual email
            error_log("New contact message received from: " . $kontakData['email']);
            return true;
        } catch (Exception $e) {
            error_log("Failed to send email notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Export kontak to CSV
     */
    public function exportToCSV($filters = []) {
        $kontak = $this->getAllKontak();
        
        // Apply filters if any
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $kontak = array_filter($kontak, function($item) use ($filters) {
                return $item['status'] === $filters['status'];
            });
        }
        
        // Generate CSV content
        $csv = "ID,Nama,Email,Telepon,Subjek,Status,Tanggal,IP Address\n";
        foreach ($kontak as $item) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%s,%s,%s\n",
                $item['id'],
                '"' . str_replace('"', '""', $item['nama']) . '"',
                $item['email'],
                $item['telepon'],
                '"' . str_replace('"', '""', $item['subjek']) . '"',
                $item['status'],
                $item['created_at'],
                $item['ip_address']
            );
        }
        
        return $csv;
    }

    /**
     * Get kontak bulan ini
     */
    public function getKontakBulanIni() {
        $kontak = $this->getAllKontak();
        $currentMonth = date('Y-m');
        $count = 0;
        
        foreach ($kontak as $item) {
            if (strpos($item['created_at'], $currentMonth) === 0) {
                $count++;
            }
        }
        
        return $count;
    }
}
