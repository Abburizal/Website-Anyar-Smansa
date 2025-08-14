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
    }
}