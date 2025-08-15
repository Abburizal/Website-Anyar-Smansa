<?php

/**
 * Model User - Mengelola data user dan admin dari database
 */
class User_model {
    private $table = 'users';
    private $adminTable = 'admin';
    private $db;

    public function __construct() {
        // Instansiasi class Database untuk koneksi ke database
        $this->db = new Database;
    }

    /**
     * Validasi login admin
     * @param string $username Username admin
     * @param string $password Password admin
     * @return array|false Data admin jika valid, false jika tidak
     */
    public function validateAdmin($username, $password) {
        try {
            // Data admin dummy untuk development
            $adminAccounts = [
                [
                    'id' => 1,
                    'username' => 'admin',
                    'password' => password_hash('admin123', PASSWORD_DEFAULT),
                    'nama' => 'Administrator',
                    'email' => 'admin@smansa-ternate.sch.id',
                    'role' => 'super_admin',
                    'created_at' => '2024-01-01 00:00:00'
                ],
                [
                    'id' => 2,
                    'username' => 'operator',
                    'password' => password_hash('operator123', PASSWORD_DEFAULT),
                    'nama' => 'Operator Sekolah',
                    'email' => 'operator@smansa-ternate.sch.id',
                    'role' => 'admin',
                    'created_at' => '2024-01-01 00:00:00'
                ],
                [
                    'id' => 3,
                    'username' => 'smansa',
                    'password' => password_hash('smansa2024', PASSWORD_DEFAULT),
                    'nama' => 'Admin SMA Negeri 1',
                    'email' => 'info@smansa-ternate.sch.id',
                    'role' => 'admin',
                    'created_at' => '2024-01-01 00:00:00'
                ]
            ];

            // Cari admin berdasarkan username
            foreach ($adminAccounts as $admin) {
                if ($admin['username'] === $username) {
                    // Verifikasi password
                    if (password_verify($password, $admin['password'])) {
                        // Update last login (dummy)
                        $admin['last_login'] = date('Y-m-d H:i:s');
                        return $admin;
                    }
                }
            }

            return false;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('SELECT * FROM ' . $this->adminTable . ' WHERE username = :username AND status = "active"');
            $this->db->bind('username', $username);
            $admin = $this->db->single();
            
            if ($admin && password_verify($password, $admin['password'])) {
                // Update last login
                $this->db->query('UPDATE ' . $this->adminTable . ' SET last_login = NOW() WHERE id = :id');
                $this->db->bind('id', $admin['id']);
                $this->db->execute();
                
                return $admin;
            }
            
            return false;
            */

        } catch (Exception $e) {
            error_log("Admin validation error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan data admin berdasarkan ID
     * @param int $id ID admin
     * @return array|false Data admin atau false jika tidak ditemukan
     */
    public function getAdminById($id) {
        try {
            // Data dummy
            $adminAccounts = [
                [
                    'id' => 1,
                    'username' => 'admin',
                    'nama' => 'Administrator',
                    'email' => 'admin@smansa-ternate.sch.id',
                    'role' => 'super_admin'
                ],
                [
                    'id' => 2,
                    'username' => 'operator',
                    'nama' => 'Operator Sekolah',
                    'email' => 'operator@smansa-ternate.sch.id',
                    'role' => 'admin'
                ],
                [
                    'id' => 3,
                    'username' => 'smansa',
                    'nama' => 'Admin SMA Negeri 1',
                    'email' => 'info@smansa-ternate.sch.id',
                    'role' => 'admin'
                ]
            ];

            foreach ($adminAccounts as $admin) {
                if ($admin['id'] == $id) {
                    return $admin;
                }
            }

            return false;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('SELECT * FROM ' . $this->adminTable . ' WHERE id = :id');
            $this->db->bind('id', $id);
            return $this->db->single();
            */

        } catch (Exception $e) {
            error_log("Get admin by ID error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update password admin
     * @param int $id ID admin
     * @param string $newPassword Password baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function updatePassword($id, $newPassword) {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Dummy implementation
            error_log("Password updated for admin ID: $id");
            return true;

            // Query database (uncomment ketika database sudah ready)
            /*
            $this->db->query('UPDATE ' . $this->adminTable . ' SET password = :password WHERE id = :id');
            $this->db->bind('password', $hashedPassword);
            $this->db->bind('id', $id);
            return $this->db->execute();
            */

        } catch (Exception $e) {
            error_log("Update password error: " . $e->getMessage());
            return false;
        }
    }
}
