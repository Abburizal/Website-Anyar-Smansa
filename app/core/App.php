<?php

/**
 * Kelas App - Router utama untuk menangani URL dan mengarahkan ke controller yang tepat
 * Menggunakan pola MVC (Model-View-Controller)
 */
class App {
    protected $controller = 'Home';  // Controller default
    protected $method = 'index';     // Method default
    protected $params = [];          // Parameter dari URL

    public function __construct() {
        // Parsing URL untuk mendapatkan controller, method, dan parameter
        $url = $this->parseURL();
        
        // Mengecek dan memuat controller berdasarkan URL
        // Jika controller tidak ada, gunakan controller default (Home)
        if(isset($url[0])) {
            // Capitalize first letter untuk match dengan nama file controller
            $controllerName = ucfirst(strtolower($url[0]));
            $controllerFile = '../app/controllers/' . $controllerName . '.php';
            
            if(file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        // Memuat file controller dan membuat instance
        $controllerPath = '../app/controllers/' . $this->controller . '.php';
        
        require_once $controllerPath;
        $this->controller = new $this->controller;

        // Mengecek dan mengatur method berdasarkan URL
        // Jika method tidak ada, gunakan method default (index)
        if(isset($url[1])) {
            if(method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Mengumpulkan parameter tambahan dari URL
        if(!empty($url)) {
            $this->params = array_values($url);
        }

        // Menjalankan controller dengan method dan parameter yang telah ditentukan
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Parsing URL dari parameter GET
     * @return array|null Array berisi bagian-bagian URL yang telah dibersihkan
     */
    public function parseURL() {
        if(isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');                    // Hapus slash di akhir
            $url = filter_var($url, FILTER_SANITIZE_URL);       // Bersihkan URL dari karakter berbahaya
            $url = explode('/', $url);                          // Pecah URL menjadi array berdasarkan slash
            return $url;
        }
    }
}