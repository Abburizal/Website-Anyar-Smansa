<?php

class Berita extends Controller {
    public function index() {
        $data['judul'] = 'Daftar Berita';
        $data['berita'] = $this->model('Berita_model')->getSemuaBerita();

        $this->view('templates/header', $data);
        $this->view('berita/index', $data);
        $this->view('templates/footer');
    }
    public function detail($id) {
        // Siapkan data untuk view
        $data['judul'] = 'Detail Berita';
        
        // Panggil model untuk mengambil satu berita berdasarkan ID
        $data['berita'] = $this->model('Berita_model')->getBeritaById($id);

        // ✅ ERROR HANDLING - Cek apakah berita ditemukan
        if ($data['berita'] == false || empty($data['berita'])) {
            // Set flash message untuk memberitahu user
            Flasher::setFlash('Berita yang Anda cari', 'tidak ditemukan!', 'warning');
            // Redirect ke halaman daftar berita
            header('Location: ' . BASEURL . '/berita');
            exit;
        }

        // Kirim ke view jika berita ditemukan
        $this->view('templates/header', $data);
        $this->view('berita/detail', $data);
        $this->view('templates/footer');
    }
}