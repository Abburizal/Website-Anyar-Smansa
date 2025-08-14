<?php

class Tentang extends Controller {
    public function index() {
        // Data untuk judul halaman
        $data['judul'] = 'Tentang Kami';

        // Langsung panggil view tanpa perlu model
        $this->view('templates/header', $data);
        $this->view('tentang/index', $data); // Perhatikan path view-nya
        $this->view('templates/footer');
    }
}