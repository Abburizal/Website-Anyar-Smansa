<?php

/**
 * Kelas Flasher - Mengelola pesan flash (notifikasi sementara)
 * Digunakan untuk menampilkan pesan sukses, error, atau info setelah operasi tertentu
 */
class Flasher {
    /**
     * Menyimpan pesan flash ke dalam session
     * @param string $pesan Isi pesan yang akan ditampilkan
     * @param string $aksi Aksi yang dilakukan (contoh: "berhasil ditambahkan")
     * @param string $tipe Tipe alert Bootstrap (success, danger, warning, info)
     */
    public static function setFlash($pesan, $aksi, $tipe) {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe
        ];
    }

    /**
     * Menampilkan pesan flash jika ada dalam session
     * Menggunakan format alert Bootstrap 5 dengan tombol close
     */
    public static function flash() {
        if (isset($_SESSION['flash'])) {
            echo '<div class="alert alert-' . $_SESSION['flash']['tipe'] . ' alert-dismissible fade show" role="alert">
                    ' . $_SESSION['flash']['pesan'] . ' <strong>' . $_SESSION['flash']['aksi'] . '</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            // Hapus flash message setelah ditampilkan
            unset($_SESSION['flash']);
        }
    }
}