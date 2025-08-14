<?php

class Home extends Controller {
    public function index() {
        $data['judul'] = 'Halaman Utama';

        // Ambil data kegiatan terbaru (3 item)
        $data['kegiatan'] = $this->model('Kegiatan_model')->getKegiatanTerbaru(3);

        // Ambil data berita terbaru (3 item)
        $data['berita'] = $this->model('Berita_model')->getBeritaTerbaru(3);

        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}