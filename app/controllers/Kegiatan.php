<?php

class Kegiatan extends Controller {
    // Method default yang akan dijalankan
    public function index() {
        // 1. Siapkan data untuk View
        $data['judul'] = 'Daftar Kegiatan';
        
        // 2. Minta data dari Model
        $data['kegiatan'] = $this->model('Kegiatan_model')->getSemuaKegiatan();

        // 3. Panggil View dan kirimkan data
        $this->view('templates/header', $data);
        $this->view('kegiatan/index', $data);
        $this->view('templates/footer');
    }
}