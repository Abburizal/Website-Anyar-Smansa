<?php

/**
 * Controller Kontak - Enhanced dengan EmailService dan AJAX support
 */
class Kontak extends Controller {

    // Fungsi untuk menampilkan halaman form
    public function index() {
        $data['judul'] = 'Kontak Kami';
        $this->view('templates/header', $data);
        $this->view('kontak/index');
        $this->view('templates/footer');
    }

    // Fungsi untuk memproses data dari form (Enhanced dengan EmailService)
    public function kirim() {
        // Set header untuk JSON response (AJAX support)
        header('Content-Type: application/json');
        
        // Cek apakah data dikirim dengan metode POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Validasi input
            $validation = $this->validateInput($_POST);
            if (!$validation['valid']) {
                echo json_encode([
                    'status' => 'error',
                    'message' => $validation['message']
                ]);
                return;
            }
            
            // Sanitize input data
            $data = [
                'nama' => htmlspecialchars(trim($_POST['nama'])),
                'email' => filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL),
                'subjek' => htmlspecialchars(trim($_POST['subjek'])),
                'pesan' => htmlspecialchars(trim($_POST['pesan']))
            ];
            
            try {
                // 1. Simpan ke database
                $dbResult = $this->model('Kontak_model')->simpanPesan($data);
                
                if ($dbResult) {
                    // 2. Kirim email menggunakan EmailService
                    require_once '../app/core/EmailService.php';
                    $emailService = new EmailService();
                    $emailResult = $emailService->sendContactEmail($data);
                    
                    // 3. Response berdasarkan hasil email
                    if ($emailResult['status'] === 'success') {
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Pesan berhasil dikirim! Email notifikasi telah dikirim ke admin.'
                        ]);
                    } else {
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Pesan berhasil disimpan, namun email notifikasi gagal dikirim.'
                        ]);
                    }
                    
                    // Set flash message untuk non-AJAX fallback
                    Flasher::setFlash('Pesan Anda', 'berhasil dikirim!', 'success');
                    
                } else {
                    throw new Exception('Gagal menyimpan pesan ke database');
                }
                
            } catch (Exception $e) {
                error_log("Contact Form Error: " . $e->getMessage());
                
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat memproses pesan. Silakan coba lagi.'
                ]);
                
                // Set flash message untuk non-AJAX fallback
                Flasher::setFlash('Pesan Anda', 'gagal dikirim!', 'danger');
            }
            
        } else {
            // Method tidak diizinkan
            echo json_encode([
                'status' => 'error',
                'message' => 'Method tidak diizinkan'
            ]);
        }
        
        // Fallback redirect untuk non-AJAX request
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
            header('Location: ' . BASEURL . '/kontak');
            exit;
        }
    }
    
    /**
     * Validasi input form kontak
     * @param array $input Data input dari form
     * @return array Result validasi
     */
    private function validateInput($input) {
        $errors = [];
        
        // Validasi nama
        if (empty(trim($input['nama']))) {
            $errors[] = 'Nama wajib diisi';
        } elseif (strlen(trim($input['nama'])) < 2) {
            $errors[] = 'Nama minimal 2 karakter';
        }
        
        // Validasi email
        if (empty(trim($input['email']))) {
            $errors[] = 'Email wajib diisi';
        } elseif (!filter_var(trim($input['email']), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid';
        }
        
        // Validasi subjek
        if (empty(trim($input['subjek']))) {
            $errors[] = 'Subjek wajib diisi';
        } elseif (strlen(trim($input['subjek'])) < 3) {
            $errors[] = 'Subjek minimal 3 karakter';
        }
        
        // Validasi pesan
        if (empty(trim($input['pesan']))) {
            $errors[] = 'Pesan wajib diisi';
        } elseif (strlen(trim($input['pesan'])) < 10) {
            $errors[] = 'Pesan minimal 10 karakter';
        }
        
        return [
            'valid' => empty($errors),
            'message' => empty($errors) ? 'Valid' : implode(', ', $errors)
        ];
    }
    
    /**
     * Test email configuration (untuk debugging)
     */
    public function testEmail() {
        if ($_ENV['APP_ENV'] !== 'development') {
            die('Not allowed in production');
        }
        
        require_once '../app/core/EmailService.php';
        $emailService = new EmailService();
        $result = $emailService->testConnection();
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
