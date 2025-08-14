<?php

/**
 * Model Berita - Mengelola data berita dari database
 */
class Berita_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /**
     * Mengambil semua data berita dari database
     * @return array Array berisi semua data berita, diurutkan berdasarkan tanggal publish terbaru
     */
    public function getSemuaBerita() {
        // Data dummy sementara untuk testing
        return [
            [
                'id' => 1,
                'judul' => 'Prestasi Gemilang di Olimpiade Sains Nasional',
                'konten' => 'SMA Negeri 1 Kota Ternate meraih prestasi membanggakan dengan meraih medali emas di Olimpiade Sains Nasional bidang Matematika. Pencapaian ini membuktikan kualitas pendidikan yang unggul di sekolah kami. Tim olimpiade yang terdiri dari 3 siswa terbaik berhasil mengalahkan pesaing dari seluruh Indonesia.',
                'tanggal_publish' => '2025-01-15',
                'thumbnail' => 'olimpiade_sains.jpg'
            ],
            [
                'id' => 2,
                'judul' => 'Juara 1 Lomba Debat Bahasa Indonesia',
                'konten' => 'Tim debat SMA Negeri 1 Kota Ternate berhasil meraih juara 1 dalam Lomba Debat Bahasa Indonesia tingkat provinsi. Prestasi ini membanggakan dan menunjukkan kemampuan siswa dalam berargumentasi dan berbahasa Indonesia yang baik dan benar.',
                'tanggal_publish' => '2025-01-12',
                'thumbnail' => 'juara1_lomba.jpg'
            ],
            [
                'id' => 3,
                'judul' => 'Penerimaan Siswa Baru Tahun Ajaran 2025/2026',
                'konten' => 'Pendaftaran siswa baru untuk tahun ajaran 2025/2026 telah dibuka. Informasi lengkap mengenai persyaratan, jadwal, dan prosedur pendaftaran dapat dilihat di website resmi sekolah atau datang langsung ke kantor tata usaha. Kuota tersedia untuk 360 siswa yang terbagi dalam 12 kelas.',
                'tanggal_publish' => '2025-01-10',
                'thumbnail' => 'penerimaan_siswa_baru.jpg'
            ],
            [
                'id' => 4,
                'judul' => 'Kegiatan Kemerdekaan RI ke-79',
                'konten' => 'SMA Negeri 1 Kota Ternate mengadakan rangkaian kegiatan memperingati HUT RI ke-79 dengan berbagai lomba menarik seperti panjat pinang, balap karung, dan lomba makan kerupuk. Seluruh warga sekolah berpartisipasi dengan penuh semangat.',
                'tanggal_publish' => '2025-01-08',
                'thumbnail' => 'kegiatan_kemerdekaan.png'
            ],
            [
                'id' => 5,
                'judul' => 'Class Meeting Semester Ganjil 2024/2025',
                'konten' => 'Class Meeting atau pertandingan antar kelas telah sukses dilaksanakan dengan berbagai cabang olahraga seperti futsal, voli, basket, dan badminton. Kegiatan ini bertujuan untuk mempererat tali persaudaraan antar siswa dan mengembangkan sportivitas.',
                'tanggal_publish' => '2025-01-05',
                'thumbnail' => 'class_meeting.jpg'
            ],
            [
                'id' => 6,
                'judul' => 'Program Bakti Sosial untuk Masyarakat',
                'konten' => 'Siswa-siswi SMA Negeri 1 Kota Ternate mengadakan program bakti sosial dengan memberikan bantuan kepada masyarakat kurang mampu. Kegiatan ini sebagai wujud kepedulian sosial dan pembelajaran karakter bagi para siswa.',
                'tanggal_publish' => '2025-01-03',
                'thumbnail' => 'bakti_sosial.jpeg'
            ]
        ];
        
        // Query asli database (comment sementara)
        // $this->db->query("SELECT * FROM berita ORDER BY tanggal_publish DESC");
        // return $this->db->resultSet();
    }

    /**
     * Mengambil berita terbaru dengan batasan jumlah
     * @param int $limit Jumlah berita yang akan diambil
     * @return array Array berisi data berita terbaru sesuai limit
     */
    public function getBeritaTerbaru($limit) {
        $semuaBerita = $this->getSemuaBerita();
        return array_slice($semuaBerita, 0, $limit);
        
        // Query asli database (comment sementara)
        // $this->db->query('SELECT * FROM berita ORDER BY tanggal_publish DESC LIMIT :limit');
        // $this->db->bind('limit', $limit, PDO::PARAM_INT);
        // return $this->db->resultSet();
    }

    /**
     * Menyimpan data berita baru ke database
     * @param array $data Data berita yang akan disimpan (judul, konten, tanggal_publish, thumbnail)
     * @return bool True jika berhasil, false jika gagal
     */
    public function simpanBerita($data) {
        $this->db->query("INSERT INTO berita (judul, konten, tanggal_publish, thumbnail) VALUES (:judul, :konten, :tanggal_publish, :thumbnail)");
        // Binding data untuk keamanan dari SQL injection
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('konten', $data['konten']);
        $this->db->bind('tanggal_publish', $data['tanggal_publish']);
        $this->db->bind('thumbnail', $data['thumbnail']);
        // Eksekusi query
        return $this->db->execute();
    }

    /**
     * Mengambil satu data berita dari database berdasarkan ID
     * @param int $id ID berita yang akan diambil
     * @return array|false Data berita jika ditemukan, false jika tidak ada
     */
    public function getBeritaById($id) {
        // Query dengan WHERE clause untuk mengambil data spesifik
        $this->db->query('SELECT * FROM berita WHERE id=:id');
        
        // Binding data untuk keamanan dari SQL injection
        $this->db->bind('id', $id);
        
        // Kembalikan satu baris hasil
        return $this->db->single();
    }
}