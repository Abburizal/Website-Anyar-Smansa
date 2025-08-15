<?php

/**
 * Kelas Database - Wrapper PDO untuk operasi database
 * Menyediakan method untuk koneksi, query, dan binding parameter dengan aman
 */
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $db_name = DB_NAME;

    private $dbh;   // Database handler (PDO instance)
    private $stmt;  // Prepared statement

    public function __construct() {
        // Data Source Name untuk koneksi MySQL
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name;

        // Opsi untuk koneksi PDO
        $option = [
            PDO::ATTR_PERSISTENT => true,           // Koneksi persisten
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION  // Tampilkan error sebagai exception
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $option);
        } catch(PDOException $e) {
            die($e->getMessage());
        }
    }

    /**
     * Menyiapkan query SQL untuk dieksekusi
     * @param string $query Query SQL yang akan dijalankan
     */
    public function query($query) {
        $this->stmt = $this->dbh->prepare($query);
    }

    /**
     * Binding parameter untuk prepared statement (mencegah SQL injection)
     * @param string $param Nama parameter (contoh: :nama)
     * @param mixed $value Nilai yang akan di-bind
     * @param int|null $type Tipe data PDO (otomatis detect jika null)
     */
    public function bind($param, $value, $type = null) {
        if(is_null($type)) {
            // Auto-detect tipe data berdasarkan value
            switch(true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    /**
     * Eksekusi prepared statement
     * @return bool True jika berhasil, false jika gagal
     */
    public function execute() {
        return $this->stmt->execute();
    }

    /**
     * Mengambil banyak baris hasil query sebagai array asosiatif
     * @return array Array berisi hasil query
     */
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil satu baris hasil query sebagai array asosiatif
     * @return array|false Array berisi satu baris hasil, atau false jika tidak ada
     */
    public function single() {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }
}