<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['judul']; ?></title>
    <link href="<?php echo BASEURL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <!-- SMA Color Scheme - Professional School Colors -->
    <link href="<?php echo BASEURL; ?>/css/sma-color-scheme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <!-- Animate.css for smooth animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- SweetAlert2 for beautiful alerts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css"/>
    <!-- jQuery for AJAX functionality -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo BASEURL; ?>">
            <img src="<?php echo BASEURL; ?>/img/logo_sma1_ternate.jpg" 
                 alt="Logo SMA Negeri 1 Kota Ternate" 
                 class="me-2 rounded-circle"
                 style="width: 40px; height: 40px; object-fit: cover;">
            <span class="d-none d-md-inline">SMA NEGERI 1 KOTA TERNATE</span>
            <span class="d-md-none">SMA N 1 TERNATE</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASEURL; ?>">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASEURL; ?>/berita">
                        <i class="fas fa-newspaper me-1"></i>Berita
                    </a>
                </li>
                <li class="nav-item">
                     <a class="nav-link" href="<?php echo BASEURL; ?>/kegiatan">
                        <i class="fas fa-calendar-alt me-1"></i>Kegiatan
                    </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASEURL; ?>/tentang">
                            <i class="fas fa-info-circle me-1"></i>Tentang Kami
                        </a>
                     </li>
                     <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASEURL; ?>/kontak">
                        <i class="fas fa-envelope me-1"></i>Kontak
                    </a>
                    </li>
                </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">