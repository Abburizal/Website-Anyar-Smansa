<?php

/**
 * Kelas Controller - Base controller yang menyediakan method dasar
 * untuk memuat view dan model dalam aplikasi MVC
 */
class Controller {
    /**
     * Memuat dan menampilkan view
     * @param string $view Nama view yang akan dimuat
     * @param array $data Data yang akan dikirim ke view
     */
    public function view($view, $data = []) {
        if(file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die('View tidak ditemukan.');
        }
    }

    /**
     * Memuat dan membuat instance model
     * @param string $model Nama model yang akan dimuat
     * @return object Instance dari model yang diminta
     */
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model;
    }
}