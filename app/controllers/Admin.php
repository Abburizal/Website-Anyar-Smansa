<?php
class Admin extends Controller {
    public function index() {
        // Halaman utama admin
        $this->kontak();
    }

    public function kontak() {
        $data['judul'] = 'Admin - Pesan Masuk';
        $data['pesan'] = $this->model('Kontak_model')->getSemuaPesan();

        $this->view('templates/header_admin', $data); // Pakai header khusus admin
        $this->view('admin/kontak', $data);
        $this->view('templates/footer');
    }
    public function getSemuaPesan() {
    $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY diterima_pada DESC');
    return $this->db->resultSet();
}
}