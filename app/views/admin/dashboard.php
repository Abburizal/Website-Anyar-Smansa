<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title']; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="<?= BASEURL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            z-index: 1000;
            color: white;
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-menu {
            padding: 0;
            list-style: none;
            margin: 0;
        }
        
        .sidebar-menu li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-menu a {
            display: block;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 30px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .header-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border-left: 4px solid #0d6efd;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .btn-admin {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-admin:hover {
            transform: translateY(-1px);
        }
        
        /* Snackbar Styles */
        .snackbar {
            visibility: hidden;
            min-width: 250px;
            margin-left: -125px;
            background-color: #333;
            color: white;
            text-align: center;
            border-radius: 10px;
            padding: 16px;
            position: fixed;
            z-index: 9999;
            left: 50%;
            bottom: 30px;
            font-size: 17px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transform: translateX(-50%);
            transition: all 0.3s ease;
        }
        
        .snackbar.show {
            visibility: visible;
            animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }
        
        .snackbar.warning {
            background: linear-gradient(45deg, #ff9800, #f57c00);
        }
        
        .snackbar.info {
            background: linear-gradient(45deg, #2196f3, #1976d2);
        }
        
        @keyframes fadein {
            from {bottom: 0; opacity: 0;}
            to {bottom: 30px; opacity: 1;}
        }
        
        @keyframes fadeout {
            from {bottom: 30px; opacity: 1;}
            to {bottom: 0; opacity: 0;}
        }
        
        .dev-feature {
            position: relative;
            overflow: hidden;
        }
        
        .dev-feature::after {
            content: "🚧";
            position: absolute;
            top: 5px;
            right: 5px;
            font-size: 12px;
            opacity: 0.7;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .snackbar {
                left: 10px;
                right: 10px;
                margin-left: 0;
                transform: none;
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="d-flex align-items-center justify-content-center mb-3">
                <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                    <i class="fas fa-graduation-cap fa-2x text-white"></i>
                </div>
                <div>
                    <h5 class="mb-0">Admin Panel</h5>
                    <small class="opacity-75">SMA Negeri 1</small>
                </div>
            </div>
            <div class="border-top border-white border-opacity-25 pt-3">
                <small class="d-block opacity-75">Selamat datang,</small>
                <strong><?= $data['admin']['name']; ?></strong>
                <br>
                <small class="badge bg-light text-dark"><?= ucfirst($data['admin']['role']); ?></small>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="<?= BASEURL; ?>/admin" class="active"><i class="fas fa-tachometer-alt me-3"></i>Dashboard</a></li>
            <li><a href="<?= BASEURL; ?>/admin/kontak"><i class="fas fa-envelope me-3"></i>Kelola Kontak</a></li>
            <li><a href="#" class="dev-feature" data-feature="Manajemen Berita"><i class="fas fa-newspaper me-3"></i>Manajemen Berita</a></li>
            <li><a href="#" class="dev-feature" data-feature="Manajemen Kegiatan"><i class="fas fa-calendar-alt me-3"></i>Manajemen Kegiatan</a></li>
            <li><a href="<?= BASEURL; ?>/admin/settings"><i class="fas fa-cog me-3"></i>Pengaturan</a></li>
            <li><a href="<?= BASEURL; ?>/"><i class="fas fa-globe me-3"></i>Lihat Website</a></li>
            <li><a href="<?= BASEURL; ?>/auth/logout"><i class="fas fa-sign-out-alt me-3"></i>Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Bar -->
        <div class="header-bar">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-md-none me-3" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h4 class="mb-1">Dashboard Admin</h4>
                    <small class="text-muted">Kelola data kontak dan website</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <small class="text-muted me-3">
                    <i class="fas fa-clock me-1"></i>
                    <?= date('d F Y, H:i'); ?>
                </small>
                <a href="<?= BASEURL; ?>/auth/logout" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php Flasher::flash(); ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 class="fw-bold text-primary"><?= $data['total_kontak'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Total Kontak</p>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> Semua pesan yang masuk
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-envelope-open"></i>
                    </div>
                    <h3 class="fw-bold text-warning"><?= $data['kontak_baru'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Belum Dibaca</p>
                    <small class="text-warning">
                        <i class="fas fa-exclamation-circle"></i> Perlu perhatian
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <h3 class="fw-bold text-success"><?= $data['total_berita'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Total Berita</p>
                    <small class="text-success">
                        <i class="fas fa-clock"></i> Artikel yang dipublikasi
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card">
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="fw-bold text-info"><?= $data['total_kegiatan'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Total Kegiatan</p>
                    <small class="text-info">
                        <i class="fas fa-chart-line"></i> Kegiatan sekolah
                    </small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="stats-card">
                    <h5 class="mb-3"><i class="fas fa-bolt me-2 text-primary"></i>Aksi Cepat</h5>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-primary btn-admin w-100">
                                <i class="fas fa-envelope me-2"></i>Lihat Semua Kontak
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?= BASEURL; ?>/admin/kontak?filter=unread" class="btn btn-warning btn-admin w-100">
                                <i class="fas fa-envelope-open me-2"></i>Kontak Baru
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-info btn-admin w-100 dev-feature" data-feature="Manajemen Berita">
                                <i class="fas fa-newspaper me-2"></i>Kelola Berita
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-success btn-admin w-100 dev-feature" data-feature="Manajemen Kegiatan">
                                <i class="fas fa-calendar-alt me-2"></i>Kelola Kegiatan
                            </button>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3 mb-2">
                            <a href="<?= BASEURL; ?>/admin/exportKontak" class="btn btn-secondary btn-admin w-100">
                                <i class="fas fa-download me-2"></i>Export Data
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?= BASEURL; ?>/" target="_blank" class="btn btn-outline-primary btn-admin w-100">
                                <i class="fas fa-external-link-alt me-2"></i>Lihat Website
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-outline-warning btn-admin w-100 dev-feature" data-feature="Analytics & Statistik">
                                <i class="fas fa-chart-bar me-2"></i>Analytics
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-outline-info btn-admin w-100 dev-feature" data-feature="Manajemen User">
                                <i class="fas fa-users me-2"></i>Kelola User
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Contacts -->
        <div class="row">
            <div class="col-12">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="fas fa-clock me-2 text-primary"></i>Kontak Terbaru</h5>
                        <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-primary btn-sm">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    
                    <?php if (empty($data['recent_kontak'])): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada kontak yang masuk</h6>
                            <p class="text-muted small">Kontak dari pengunjung website akan tampil di sini</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($data['recent_kontak'] as $contact): ?>
                            <div class="contact-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($contact['nama']); ?></h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($contact['email']); ?>
                                                    <?php if (!empty($contact['telepon'])): ?>
                                                        | <i class="fas fa-phone me-1"></i><?= htmlspecialchars($contact['telepon']); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <h6 class="text-primary mb-2"><?= htmlspecialchars($contact['subjek']); ?></h6>
                                        <p class="text-muted mb-2"><?= substr(htmlspecialchars($contact['pesan']), 0, 100); ?>...</p>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?= date('d M Y, H:i', strtotime($contact['created_at'])); ?>
                                            </small>
                                            
                                            <?php
                                            $statusColors = [
                                                'unread' => 'bg-warning',
                                                'read' => 'bg-info',
                                                'replied' => 'bg-success'
                                            ];
                                            $statusTexts = [
                                                'unread' => 'Belum Dibaca',
                                                'read' => 'Sudah Dibaca',
                                                'replied' => 'Sudah Dibalas'
                                            ];
                                            ?>
                                            <span class="status-badge <?= $statusColors[$contact['status']] ?? 'bg-secondary'; ?> text-white">
                                                <?= $statusTexts[$contact['status']] ?? ucfirst($contact['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="ms-3">
                                        <a href="<?= BASEURL; ?>/admin/kontak_detail/<?= $contact['id']; ?>" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Snackbar untuk notifikasi -->
    <div id="snackbar" class="snackbar"></div>

    <!-- Scripts -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar toggle for mobile
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
            
            // Function to show snackbar
            function showSnackbar(message, type = 'warning') {
                const snackbar = document.getElementById('snackbar');
                snackbar.textContent = message;
                snackbar.className = `snackbar ${type} show`;
                
                // Hide after 3 seconds
                setTimeout(() => {
                    snackbar.className = snackbar.className.replace('show', '');
                }, 3000);
            }
            
            // Handle development features
            document.querySelectorAll('.dev-feature').forEach(element => {
                element.addEventListener('click', function(e) {
                    e.preventDefault();
                    const featureName = this.getAttribute('data-feature') || 'Fitur ini';
                    showSnackbar(`🚧 ${featureName} sedang dalam pengembangan! 🚧`, 'warning');
                    
                    // Add a little shake animation
                    this.style.transform = 'translateX(-5px)';
                    setTimeout(() => {
                        this.style.transform = 'translateX(5px)';
                    }, 100);
                    setTimeout(() => {
                        this.style.transform = 'translateX(0)';
                    }, 200);
                });
            });
            
            // Auto refresh statistics every 30 seconds
            setInterval(function() {
                // You can implement AJAX refresh here if needed
                console.log('Auto-refresh dashboard stats...');
            }, 30000);
            
            // Animate stats cards on load
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
            
            // Add click effect to contact cards
            document.querySelectorAll('.contact-card').forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                });
            });
            
            // Welcome message with snackbar
            setTimeout(() => {
                showSnackbar('🎉 Selamat datang di Admin Panel SMA Negeri 1 Kota Ternate! 🎉', 'info');
            }, 1000);
        });
    </script>
</body>
</html>
