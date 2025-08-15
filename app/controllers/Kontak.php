<?php

/**
 * Controller Kontak - Enhanced dengan EmailService dan AJAX support
 */
class Kontak extends Controller {

    // Fungsi untuk menampilkan halaman form
    public function index() {
        // Generate CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        $data['judul'] = 'Kontak Kami';
        $data['csrf_token'] = $_SESSION['csrf_token'];
        $this->view('templates/header', $data);
        $this->view('kontak/index', $data);
        $this->view('templates/footer');
    }

    // Fungsi untuk memproses data dari form (Enhanced dengan EmailService)
    public function kirim() {
        // Set header untuk JSON response (AJAX support)
        header('Content-Type: application/json');
        
        // Debug logging
        error_log("=== KONTAK FORM SUBMISSION START ===");
        error_log("Method: " . $_SERVER['REQUEST_METHOD']);
        error_log("POST data: " . json_encode($_POST));
        
        // Cek apakah data dikirim dengan metode POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            try {
                // Basic validation dulu
                if (empty($_POST['nama']) || empty($_POST['email']) || 
                    empty($_POST['subjek']) || empty($_POST['pesan'])) {
                    
                    error_log("Validation failed: missing fields");
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Semua field harus diisi!'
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
                
                error_log("Data after sanitization: " . json_encode($data));
                
                // Validasi email
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    error_log("Email validation failed: " . $data['email']);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Format email tidak valid!'
                    ]);
                    return;
                }
                
                // Validasi panjang minimal
                if (strlen($data['nama']) < 2) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Nama minimal 2 karakter!'
                    ]);
                    return;
                }
                
                if (strlen($data['pesan']) < 10) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Pesan minimal 10 karakter!'
                    ]);
                    return;
                }
                
                // Simpan ke database
                error_log("Attempting to save to database...");
                $kontakModel = $this->model('Kontak_model');
                $dbResult = $kontakModel->simpanPesan($data);
                
                error_log("Database save result: " . ($dbResult ? 'SUCCESS' : 'FAILED'));
                
                if ($dbResult) {
                    // Berhasil disimpan ke database
                    error_log("=== KONTAK FORM SUBMISSION SUCCESS ===");
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Pesan berhasil dikirim! Terima kasih atas pesan Anda. Data telah tersimpan dan akan segera ditindaklanjuti.'
                    ]);
                    
                    // Set flash message untuk non-AJAX fallback
                    Flasher::setFlash('Pesan Anda', 'berhasil dikirim!', 'success');
                    
                } else {
                    throw new Exception('Gagal menyimpan pesan ke database');
                }
                
            } catch (Exception $e) {
                error_log("=== KONTAK FORM SUBMISSION ERROR ===");
                error_log("Error details: " . $e->getMessage());
                error_log("Stack trace: " . $e->getTraceAsString());
                
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat memproses pesan. Detail: ' . $e->getMessage()
                ]);
                
                // Set flash message untuk non-AJAX fallback
                Flasher::setFlash('Pesan Anda', 'gagal dikirim! ' . $e->getMessage(), 'danger');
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
    
    /**
     * Rate limiting untuk mencegah spam
     */
    private function rateLimitCheck() {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = 'contact_form_' . $ip;
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'last_attempt' => time()];
        }
        
        $now = time();
        $session_data = $_SESSION[$key];
        
        // Reset counter jika sudah lebih dari 1 jam
        if (($now - $session_data['last_attempt']) > 3600) {
            $_SESSION[$key] = ['count' => 1, 'last_attempt' => $now];
            return;
        }
        
        // Cek batas maksimal (5 submissions per jam)
        if ($session_data['count'] >= 5) {
            http_response_code(429);
            echo json_encode([
                'status' => 'error',
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi dalam 1 jam.'
            ]);
            exit;
        }
        
        // Increment counter
        $_SESSION[$key]['count']++;
        $_SESSION[$key]['last_attempt'] = $now;
    }
}
