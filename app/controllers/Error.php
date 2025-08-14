<?php

/**
 * Controller Error - Menangani halaman error 404 dan error lainnya
 */
class Error extends Controller {
    /**
     * Halaman 404 - Halaman tidak ditemukan
     */
    public function notFound() {
        $data['judul'] = 'Halaman Tidak Ditemukan';
        
        $this->view('templates/header', $data);
        $this->view('error/404', $data);
        $this->view('templates/footer');
    }
}
