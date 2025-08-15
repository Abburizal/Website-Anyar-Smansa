<?php

/**
 * Model Kegiatan - Mengelola data kegiatan sekolah dari database
 */
class Kegiatan_model {
    private $table = 'kegiatan';
    private $db;

    public function __construct() {
        // Instansiasi class Database untuk koneksi ke database
        $this->db = new Database;
    }

    /**
     * Mengambil semua data kegiatan dari database
     * @return array Array berisi semua data kegiatan, diurutkan berdasarkan tanggal terbaru
     */
    public function getSemuaKegiatan() {
        // Data dummy sementara menggunakan gambar yang sudah tersedia
        return [
            [
                'id' => 1,
                'judul' => 'Class Meeting 2025',
                'deskripsi' => 'Kegiatan class meeting tahunan yang diselenggarakan untuk mempererat tali persaudaraan antar siswa dan mengembangkan bakat olahraga serta seni. Berbagai kompetisi menarik seperti futsal, basket, voli, dan pentas seni menjadi agenda utama.',
                'tanggal' => '2025-01-15',
                'gambar' => 'class_meeting.jpg'
            ],
            [
                'id' => 2,
                'judul' => 'Peringatan Hari Kemerdekaan RI',
                'deskripsi' => 'Upacara bendera dan berbagai lomba dalam rangka memperingati Hari Kemerdekaan Republik Indonesia. Kegiatan ini meliputi upacara bendera, lomba panjat pinang, balap karung, dan pentas seni patriotik.',
                'tanggal' => '2024-08-17',
                'gambar' => 'kegiatan_kemerdekaan.png'
            ],
            [
                'id' => 3,
                'judul' => 'Study Tour Edukatif',
                'deskripsi' => 'Program study tour ke berbagai tempat bersejarah dan edukatif untuk menambah wawasan siswa di luar lingkungan sekolah. Destinasi meliputi museum, candi, dan tempat-tempat bersejarah lainnya.',
                'tanggal' => '2024-11-20',
                'gambar' => 'kegiatan_studitour.jpg'
            ],
            [
                'id' => 4,
                'judul' => 'Kunjungan Museum Nasional',
                'deskripsi' => 'Kegiatan kunjungan edukasi ke Museum Nasional untuk mempelajari sejarah dan budaya Indonesia. Siswa mendapat kesempatan belajar langsung tentang peradaban dan artefak bersejarah.',
                'tanggal' => '2024-10-05',
                'gambar' => 'kunjungan_museum.jpg'
            ]
        ];
        
        // Query asli database (comment sementara)
        // $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY tanggal DESC');
        // return $this->db->resultSet();
    }

    /**
     * Mengambil kegiatan terbaru dengan batasan jumlah
     * @param int $limit Jumlah kegiatan yang akan diambil
     * @return array Array berisi data kegiatan terbaru sesuai limit
     */
    public function getKegiatanTerbaru($limit) {
        $semuaKegiatan = $this->getSemuaKegiatan();
        return array_slice($semuaKegiatan, 0, $limit);
        
        // Query asli database (comment sementara)
        // $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY tanggal DESC LIMIT :limit');
        // $this->db->bind('limit', $limit, PDO::PARAM_INT);
        // return $this->db->resultSet();
    }

    /**
     * Mengambil detail kegiatan berdasarkan ID
     * @param int $id ID kegiatan yang akan diambil
     * @return array|false Data kegiatan atau false jika tidak ditemukan
     */
    public function getKegiatanById($id) {
        // Validasi input ID
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }
        
        try {
            $semuaKegiatan = $this->getSemuaKegiatan();
            
            foreach ($semuaKegiatan as $kegiatan) {
                if ($kegiatan['id'] == $id) {
                    // Tambahkan data tambahan untuk detail dengan validasi
                    $kegiatan['peserta'] = rand(50, 200);
                    $kegiatan['lokasi'] = $this->getLokasiKegiatan($kegiatan['judul']);
                    $kegiatan['koordinator'] = $this->getKoordinatorKegiatan($kegiatan['judul']);
                    $kegiatan['kontak'] = $this->getKontakKegiatan();
                    $kegiatan['deskripsi_lengkap'] = $this->generateDeskripsiLengkap($kegiatan['judul']);
                    
                    // Validasi data tambahan
                    if (empty($kegiatan['deskripsi_lengkap'])) {
                        $kegiatan['deskripsi_lengkap'] = $kegiatan['deskripsi'];
                    }
                    
                    return $kegiatan;
                }
            }
            
        } catch (Exception $e) {
            // Log error untuk debugging (dalam implementasi nyata)
            error_log("Error in getKegiatanById: " . $e->getMessage());
            return false;
        }
        
        return false;
        
        // Query asli database (comment sementara)
        // try {
        //     $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        //     $this->db->bind('id', $id);
        //     return $this->db->single();
        // } catch (Exception $e) {
        //     return false;
        // }
    }

    /**
     * Mengambil kegiatan terkait (exclude ID yang sedang dilihat)
     * @param int $excludeId ID kegiatan yang akan dikecualikan
     * @param int $limit Jumlah kegiatan terkait yang akan diambil
     * @return array Array berisi kegiatan terkait
     */
    public function getKegiatanTerkait($excludeId, $limit = 3) {
        try {
            // Validasi input
            if (!is_numeric($excludeId) || !is_numeric($limit) || $limit <= 0) {
                return [];
            }
            
            $semuaKegiatan = $this->getSemuaKegiatan();
            $kegiatanTerkait = [];
            
            foreach ($semuaKegiatan as $kegiatan) {
                if ($kegiatan['id'] != $excludeId && count($kegiatanTerkait) < $limit) {
                    // Tambahkan data minimal untuk related items
                    $kegiatanTerkait[] = [
                        'id' => $kegiatan['id'],
                        'judul' => $kegiatan['judul'],
                        'deskripsi' => substr($kegiatan['deskripsi'], 0, 100) . '...',
                        'tanggal' => $kegiatan['tanggal'],
                        'gambar' => $kegiatan['gambar']
                    ];
                }
            }
            
            return $kegiatanTerkait;
            
        } catch (Exception $e) {
            // Log error untuk debugging
            error_log("Error in getKegiatanTerkait: " . $e->getMessage());
            return [];
        }
        
        // Query asli database (comment sementara)
        // try {
        //     $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id != :excludeId ORDER BY tanggal DESC LIMIT :limit');
        //     $this->db->bind('excludeId', $excludeId);
        //     $this->db->bind('limit', $limit, PDO::PARAM_INT);
        //     return $this->db->resultSet();
        // } catch (Exception $e) {
        //     return [];
        // }
    }

    /**
     * Generate deskripsi lengkap untuk detail kegiatan
     * @param string $judul Judul kegiatan
     * @return string Deskripsi lengkap
     */
    private function generateDeskripsiLengkap($judul) {
        if (empty($judul)) {
            return 'Deskripsi akan segera tersedia.';
        }
        
        $deskripsiTemplate = [
            'Study Tour' => 'Kegiatan study tour ini bertujuan untuk memberikan pengalaman belajar di luar kelas kepada siswa-siswi SMA Negeri 1 Kota Ternate. Melalui kunjungan ke berbagai tempat bersejarah dan edukatif, siswa dapat memperluas wawasan dan pengetahuan mereka. Kegiatan ini juga membantu mempererat hubungan antar siswa dan guru dalam suasana yang lebih santai namun tetap edukatif.',

            'Class Meeting' => 'Class Meeting merupakan ajang kompetisi antar kelas yang diadakan setiap semester. Berbagai cabang olahraga dan lomba akademik menjadi ajang adu prestasi siswa. Kegiatan ini tidak hanya bertujuan untuk meningkatkan sportivitas, tetapi juga mempererat tali persaudaraan antar siswa serta mengembangkan bakat dan minat mereka di bidang olahraga.',

            'Olimpiade' => 'Olimpiade Sains Nasional adalah kompetisi bergengsi tingkat nasional yang mempertandingkan kemampuan siswa dalam bidang sains. Tim olimpiade SMA Negeri 1 Kota Ternate telah mempersiapkan diri dengan latihan intensif dan bimbingan dari guru-guru terbaik. Prestasi yang diraih menunjukkan kualitas pendidikan yang unggul di sekolah kami.',

            'Kemerdekaan' => 'Peringatan Hari Kemerdekaan Republik Indonesia merupakan momen penting untuk menumbuhkan rasa cinta tanah air dan semangat nasionalisme siswa. Berbagai kegiatan patriotik seperti upacara bendera, lomba tradisional, dan pentas seni diadakan untuk memeriahkan hari bersejarah ini.',

            'Museum' => 'Kunjungan edukatif ke museum merupakan metode pembelajaran yang efektif untuk memberikan pengalaman langsung kepada siswa dalam memahami sejarah dan budaya bangsa. Siswa dapat melihat secara langsung berbagai artefak bersejarah dan mendapat penjelasan dari pemandu ahli.',

            'default' => 'Kegiatan ini merupakan salah satu program unggulan SMA Negeri 1 Kota Ternate yang bertujuan untuk mengembangkan potensi siswa secara optimal. Dengan melibatkan seluruh warga sekolah, kegiatan ini diharapkan dapat memberikan manfaat yang maksimal bagi perkembangan karakter dan prestasi siswa.'
        ];

        foreach ($deskripsiTemplate as $keyword => $deskripsi) {
            if ($keyword === 'default') continue;
            if (stripos($judul, $keyword) !== false) {
                return $deskripsi;
            }
        }

        return $deskripsiTemplate['default'];
    }
    
    /**
     * Mendapatkan lokasi kegiatan berdasarkan jenis kegiatan
     * @param string $judul Judul kegiatan
     * @return string Lokasi kegiatan
     */
    private function getLokasiKegiatan($judul) {
        $lokasiMap = [
            'Class Meeting' => 'Lapangan Sekolah & Aula SMA Negeri 1 Kota Ternate',
            'Study Tour' => 'Berbagai Destinasi Edukatif',
            'Museum' => 'Museum Nasional & Museum Daerah',
            'Kemerdekaan' => 'Halaman Utama SMA Negeri 1 Kota Ternate',
            'default' => 'SMA Negeri 1 Kota Ternate'
        ];
        
        foreach ($lokasiMap as $keyword => $lokasi) {
            if ($keyword === 'default') continue;
            if (stripos($judul, $keyword) !== false) {
                return $lokasi;
            }
        }
        
        return $lokasiMap['default'];
    }
    
    /**
     * Mendapatkan koordinator kegiatan berdasarkan jenis
     * @param string $judul Judul kegiatan
     * @return string Nama koordinator
     */
    private function getKoordinatorKegiatan($judul) {
        $koordinatorMap = [
            'Class Meeting' => 'Tim OSIS & Guru Olahraga',
            'Study Tour' => 'Tim Kesiswaan & Wali Kelas',
            'Museum' => 'Guru Sejarah & Budaya',
            'Kemerdekaan' => 'Panitia HUT RI Sekolah',
            'Olimpiade' => 'Tim Pembina Olimpiade',
            'default' => 'Tim Kesiswaan SMA Negeri 1 Kota Ternate'
        ];
        
        foreach ($koordinatorMap as $keyword => $koordinator) {
            if ($keyword === 'default') continue;
            if (stripos($judul, $keyword) !== false) {
                return $koordinator;
            }
        }
        
        return $koordinatorMap['default'];
    }
    
    /**
     * Mendapatkan kontak untuk informasi kegiatan
     * @return string Nomor kontak
     */
    private function getKontakKegiatan() {
        $kontakList = [
            '+62 921 1234 567 (Tim Kesiswaan)',
            '+62 921 2345 678 (OSIS)',
            '+62 921 3456 789 (Tata Usaha)'
        ];
        
        return $kontakList[array_rand($kontakList)];
    }
    
    /**
     * Cek apakah kegiatan ada berdasarkan ID (untuk AJAX)
     * @param int $id ID kegiatan
     * @return bool True jika ada, false jika tidak
     */
    public function kegiatanExists($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                return false;
            }
            
            $kegiatan = $this->getKegiatanById($id);
            return $kegiatan !== false;
            
        } catch (Exception $e) {
            return false;
        }
    }
}