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
}