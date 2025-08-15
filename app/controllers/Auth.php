<?php

/**
 * Controller Auth - Mengelola autentikasi admin
 */
class Auth extends Controller {
    
    public function __construct() {
        $this->model = $this->model('User_model');
    }

    /**
     * Halaman login admin
     */
    public function index() {
        // Mulai session jika belum
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Jika sudah login, redirect ke dashboard
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            header('Location: ' . BASEURL . '/admin');
            exit;
        }

        // Generate CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        $data['title'] = 'Login Admin - SMA Negeri 1 Kota Ternate';
        $data['csrf_token'] = $_SESSION['csrf_token'];
        
        $this->view('auth/login', $data);
    }

    /**
     * Proses login admin
     */
    public function login() {
        // Mulai session jika belum
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // CSRF Protection
                if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                    // Debug informasi untuk development
                    if (ENVIRONMENT === 'development') {
                        error_log("CSRF Debug - POST token: " . ($_POST['csrf_token'] ?? 'NOT SET'));
                        error_log("CSRF Debug - SESSION token: " . ($_SESSION['csrf_token'] ?? 'NOT SET'));
                    }
                    
                    // Generate token baru untuk attempt berikutnya
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    
                    Flasher::setFlash('Gagal', 'Token keamanan tidak valid! Silakan coba lagi.', 'danger');
                    header('Location: ' . BASEURL . '/auth');
                    exit;
                }

                // Rate limiting check
                $this->checkRateLimit();

                // Ambil data dari form
                $username = trim($_POST['username'] ?? '');
                $password = trim($_POST['password'] ?? '');

                // Validasi input
                if (empty($username) || empty($password)) {
                    $this->recordFailedAttempt();
                    Flasher::setFlash('Gagal', 'Username dan password harus diisi!', 'danger');
                    header('Location: ' . BASEURL . '/auth');
                    exit;
                }

                // Validasi admin
                if ($this->model->validateAdmin($username, $password)) {
                    // Login berhasil
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_username'] = $username;
                    $_SESSION['admin_name'] = 'Administrator'; // Default admin name
                    $_SESSION['admin_role'] = 'admin'; // Default admin role
                    $_SESSION['admin_login_time'] = date('Y-m-d H:i:s');
                    
                    // Regenerate session ID untuk keamanan
                    session_regenerate_id(true);
                    
                    // Reset failed attempts
                    unset($_SESSION['failed_attempts']);
                    unset($_SESSION['last_attempt_time']);
                    
                    // Keep the same CSRF token (don't regenerate immediately)
                    // $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    
                    // Log successful login
                    error_log("Admin login successful: $username at " . date('Y-m-d H:i:s'));
                    
                    Flasher::setFlash('Berhasil', 'Login berhasil! Selamat datang di panel admin.', 'success');
                    header('Location: ' . BASEURL . '/admin');
                    exit;
                } else {
                    // Login gagal
                    $this->recordFailedAttempt();
                    Flasher::setFlash('Gagal', 'Username atau password salah!', 'danger');
                    header('Location: ' . BASEURL . '/auth');
                    exit;
                }
            } catch (Exception $e) {
                error_log("Login error: " . $e->getMessage());
                Flasher::setFlash('Error', 'Terjadi kesalahan sistem. Silakan coba lagi.', 'danger');
                header('Location: ' . BASEURL . '/auth');
                exit;
            }
        } else {
            // Method tidak diizinkan
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    /**
     * Logout admin
     */
    public function logout() {
        // Log logout
        if (isset($_SESSION['admin_username'])) {
            error_log("Admin logout: " . $_SESSION['admin_username'] . " at " . date('Y-m-d H:i:s'));
        }
        
        // Destroy session
        session_destroy();
        session_start();
        
        // Generate new CSRF token
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        Flasher::setFlash('Berhasil', 'Anda telah berhasil logout.', 'success');
        header('Location: ' . BASEURL . '/auth');
        exit;
    }

    /**
     * Check rate limiting untuk mencegah brute force
     */
    private function checkRateLimit() {
        $maxAttempts = 5;
        $timeWindow = 900; // 15 menit
        
        if (!isset($_SESSION['failed_attempts'])) {
            $_SESSION['failed_attempts'] = 0;
        }
        
        if (!isset($_SESSION['last_attempt_time'])) {
            $_SESSION['last_attempt_time'] = time();
        }
        
        // Reset counter jika sudah melewati time window
        if (time() - $_SESSION['last_attempt_time'] > $timeWindow) {
            $_SESSION['failed_attempts'] = 0;
            $_SESSION['last_attempt_time'] = time();
        }
        
        // Check jika sudah melewati batas
        if ($_SESSION['failed_attempts'] >= $maxAttempts) {
            $remainingTime = $timeWindow - (time() - $_SESSION['last_attempt_time']);
            $minutes = ceil($remainingTime / 60);
            
            Flasher::setFlash('Gagal', "Terlalu banyak percobaan login. Coba lagi dalam $minutes menit.", 'danger');
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    /**
     * Record failed login attempt
     */
    private function recordFailedAttempt() {
        if (!isset($_SESSION['failed_attempts'])) {
            $_SESSION['failed_attempts'] = 0;
        }
        
        $_SESSION['failed_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        
        // Log failed attempt
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        error_log("Failed login attempt from IP: $ip at " . date('Y-m-d H:i:s') . " (Attempt: " . $_SESSION['failed_attempts'] . ")");
    }
}
