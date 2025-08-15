<?php

class Kegiatan extends Controller {
    
    private $kegiatanModel;
    
    public function __construct() {
        $this->kegiatanModel = $this->model('Kegiatan_model');
    }
    
    // Method default yang akan dijalankan
    public function index() {
        // 1. Siapkan data untuk View
        $data['judul'] = 'Daftar Kegiatan';
        
        try {
            // 2. Minta data dari Model dengan error handling
            $data['kegiatan'] = $this->kegiatanModel->getSemuaKegiatan();
            
            // 3. Validasi data kegiatan
            if (empty($data['kegiatan'])) {
                Flasher::setFlash('Belum ada kegiatan tersedia', 'Saat ini belum ada kegiatan yang dipublikasikan.', 'info');
            }
            
        } catch (Exception $e) {
            // Error handling jika terjadi masalah database
            Flasher::setFlash('Terjadi kesalahan sistem', 'Gagal memuat data kegiatan. Silakan coba lagi nanti.', 'danger');
            $data['kegiatan'] = []; // Set empty array sebagai fallback
        }

        // 4. Panggil View dan kirimkan data
        $this->view('templates/header', $data);
        $this->view('kegiatan/index', $data);
        $this->view('templates/footer');
    }

    // Method untuk menampilkan detail kegiatan berdasarkan ID
    public function detail($id = null) {
        // 1. Validasi input ID
        if ($id === null || $id === '' || !is_numeric($id) || $id <= 0) {
            Flasher::setFlash('ID Kegiatan tidak valid', 'Parameter ID kegiatan yang diberikan tidak sesuai format.', 'warning');
            header('Location: ' . BASEURL . '/kegiatan');
            exit;
        }

        // 2. Siapkan data untuk View
        $data['judul'] = 'Detail Kegiatan';
        
        try {
            // 3. Ambil data kegiatan berdasarkan ID dengan error handling
            $kegiatan = $this->kegiatanModel->getKegiatanById($id);
            
            // 4. Validasi kegiatan ditemukan
            if (!$kegiatan || empty($kegiatan)) {
                Flasher::setFlash('Kegiatan tidak ditemukan', 'Kegiatan dengan ID tersebut tidak ada atau telah dihapus.', 'warning');
                header('Location: ' . BASEURL . '/kegiatan');
                exit;
            }

            $data['kegiatan'] = $kegiatan;
            
            // 5. Ambil kegiatan terkait dengan error handling
            try {
                $data['kegiatan_terkait'] = $this->kegiatanModel->getKegiatanTerkait($id, 3);
            } catch (Exception $e) {
                // Jika gagal ambil kegiatan terkait, set empty array
                $data['kegiatan_terkait'] = [];
            }
            
            // 6. Update judul dengan nama kegiatan
            $data['judul'] = 'Detail: ' . $kegiatan['judul'];

        } catch (Exception $e) {
            // Error handling untuk kesalahan sistem
            Flasher::setFlash('Terjadi kesalahan sistem', 'Gagal memuat detail kegiatan. Silakan coba lagi nanti.', 'danger');
            header('Location: ' . BASEURL . '/kegiatan');
            exit;
        }

        // 7. Panggil View dan kirimkan data
        $this->view('templates/header', $data);
        $this->view('kegiatan/detail', $data);
        $this->view('templates/footer');
    }
    
    // Method untuk AJAX request (opsional untuk future enhancement)
    public function checkKegiatan() {
        // Set content type sebagai JSON
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        
        if (!$id || !is_numeric($id)) {
            echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
            exit;
        }
        
        try {
            $kegiatan = $this->kegiatanModel->getKegiatanById($id);
            
            if ($kegiatan) {
                echo json_encode([
                    'status' => 'success', 
                    'data' => [
                        'id' => $kegiatan['id'],
                        'judul' => $kegiatan['judul'],
                        'exists' => true
                    ]
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Kegiatan tidak ditemukan']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem']);
        }
        
        exit;
    }
}