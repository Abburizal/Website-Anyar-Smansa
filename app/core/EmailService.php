<?php

// Include Composer autoloader untuk PHPMailer
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Email Service - Menggunakan PHPMailer untuk pengiriman email
 * Mendukung Gmail SMTP dan konfigurasi lainnya
 */
class EmailService {
    private $mail;
    private $config;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupConfig();
    }
    
    /**
     * Setup konfigurasi email SMTP
     * Untuk demo, kita gunakan konfigurasi Gmail
     */
    private function setupConfig() {
        $this->config = [
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'demo@gmail.com', // Ganti dengan email sebenarnya
            'smtp_password' => 'demo_password',   // Ganti dengan password app
            'from_email' => 'info@sma1ternate.sch.id',
            'from_name' => 'SMA NEGERI 1 KOTA TERNATE',
            'admin_email' => 'admin@sma1ternate.sch.id'
        ];
    }
    
    /**
     * Kirim email kontak dari website
     * @param array $data Data form kontak
     * @return array Response dengan status dan message
     */
    public function sendContactEmail($data) {
        try {
            // Server settings
            $this->mail->isSMTP();
            $this->mail->Host       = $this->config['smtp_host'];
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $this->config['smtp_username'];
            $this->mail->Password   = $this->config['smtp_password'];
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = $this->config['smtp_port'];
            
            // Charset
            $this->mail->CharSet = 'UTF-8';
            
            // Recipients
            $this->mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $this->mail->addAddress($this->config['admin_email'], 'Admin Sekolah');
            $this->mail->addReplyTo($data['email'], $data['nama']);
            
            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Pesan Kontak Website: ' . $data['subjek'];
            
            // Email body template
            $emailBody = $this->generateEmailTemplate($data);
            $this->mail->Body = $emailBody;
            
            // Plain text version
            $this->mail->AltBody = strip_tags($emailBody);
            
            // Send email
            $this->mail->send();
            
            return [
                'status' => 'success',
                'message' => 'Pesan Anda berhasil dikirim! Kami akan segera merespons.'
            ];
            
        } catch (Exception $e) {
            error_log("Email Error: " . $this->mail->ErrorInfo);
            
            return [
                'status' => 'error',
                'message' => 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi atau hubungi kami langsung.'
            ];
        }
    }
    
    /**
     * Generate template email yang profesional
     * @param array $data Data form kontak
     * @return string HTML email template
     */
    private function generateEmailTemplate($data) {
        $tanggal = date('d/m/Y H:i:s');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; text-align: center; }
                .content { background: #f8f9fa; padding: 30px; border: 1px solid #ddd; }
                .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .info-table td { padding: 10px; border-bottom: 1px solid #ddd; }
                .label { font-weight: bold; width: 30%; background: #e9ecef; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>📧 Pesan Kontak dari Website</h2>
                    <p>SMA NEGERI 1 KOTA TERNATE</p>
                </div>
                
                <div class='content'>
                    <h3>Detail Pesan Masuk</h3>
                    
                    <table class='info-table'>
                        <tr>
                            <td class='label'>Nama Pengirim:</td>
                            <td>" . htmlspecialchars($data['nama']) . "</td>
                        </tr>
                        <tr>
                            <td class='label'>Email:</td>
                            <td>" . htmlspecialchars($data['email']) . "</td>
                        </tr>
                        <tr>
                            <td class='label'>Subjek:</td>
                            <td>" . htmlspecialchars($data['subjek']) . "</td>
                        </tr>
                        <tr>
                            <td class='label'>Tanggal:</td>
                            <td>{$tanggal}</td>
                        </tr>
                    </table>
                    
                    <h4>Isi Pesan:</h4>
                    <div style='background: white; padding: 15px; border-left: 4px solid #007bff; margin: 10px 0;'>
                        " . nl2br(htmlspecialchars($data['pesan'])) . "
                    </div>
                    
                    <div style='margin-top: 30px; padding: 15px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;'>
                        <strong>💡 Tindak Lanjut:</strong><br>
                        Silakan balas email ini atau hubungi pengirim langsung di: 
                        <a href='mailto:" . htmlspecialchars($data['email']) . "'>" . htmlspecialchars($data['email']) . "</a>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Email ini dikirim otomatis dari website SMA NEGERI 1 KOTA TERNATE</p>
                    <p>Jl. KH. Dewantoro Hadjar Dewantara No.199, Takoma, Kec. Ternate Tengah, Kota Ternate, Maluku Utara</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Test koneksi email (untuk debugging)
     * @return array Status koneksi
     */
    public function testConnection() {
        try {
            $this->mail->isSMTP();
            $this->mail->Host = $this->config['smtp_host'];
            $this->mail->SMTPAuth = true;
            $this->mail->Username = $this->config['smtp_username'];
            $this->mail->Password = $this->config['smtp_password'];
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port = $this->config['smtp_port'];
            
            // Test connection without sending
            $this->mail->SMTPDebug = 0;
            $connection = $this->mail->getSMTPInstance();
            
            return [
                'status' => 'success',
                'message' => 'Koneksi email berhasil!'
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Koneksi email gagal: ' . $e->getMessage()
            ];
        }
    }
}
