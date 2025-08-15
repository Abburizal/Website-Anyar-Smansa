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
        
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding-left: 30px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .header-bar {
            background: white;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }
        
        .settings-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .settings-section {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }
        
        .settings-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .btn-admin {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-admin:hover {
            transform: translateY(-1px);
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            border-left: 4px solid #0d6efd;
        }
        
        .admin-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 15px;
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
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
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
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="<?= BASEURL; ?>/admin"><i class="fas fa-tachometer-alt me-3"></i>Dashboard</a></li>
            <li><a href="<?= BASEURL; ?>/admin/kontak"><i class="fas fa-envelope me-3"></i>Kelola Kontak</a></li>
            <li><a href="#" class="dev-feature" data-feature="Manajemen Berita"><i class="fas fa-newspaper me-3"></i>Manajemen Berita</a></li>
            <li><a href="#" class="dev-feature" data-feature="Manajemen Kegiatan"><i class="fas fa-calendar-alt me-3"></i>Manajemen Kegiatan</a></li>
            <li><a href="<?= BASEURL; ?>/admin/settings" class="active"><i class="fas fa-cog me-3"></i>Pengaturan</a></li>
            <li><a href="<?= BASEURL; ?>/"><i class="fas fa-globe me-3"></i>Lihat Website</a></li>
            <li><a href="<?= BASEURL; ?>/auth/logout"><i class="fas fa-sign-out-alt me-3"></i>Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Bar -->
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Pengaturan Admin</h4>
                    <small class="text-muted">Kelola profil dan pengaturan sistem</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= BASEURL; ?>/admin" class="btn btn-outline-primary btn-admin">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php Flasher::flash(); ?>

        <!-- Profile Settings -->
        <div class="settings-card">
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-user me-2 text-primary"></i>Profil Admin</h5>
                
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="admin-avatar mx-auto">
                            <?= strtoupper(substr($data['admin']['name'], 0, 1)); ?>
                        </div>
                        <h6 class="fw-bold"><?= htmlspecialchars($data['admin']['name']); ?></h6>
                        <small class="text-muted d-block">@<?= htmlspecialchars($data['admin']['username']); ?></small>
                        <span class="badge bg-primary mt-2"><?= ucfirst($data['admin']['role']); ?></span>
                    </div>
                    
                    <div class="col-md-8">
                        <form action="<?= BASEURL; ?>/admin/updateProfile" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['admin']['name']); ?>" readonly>
                                    <small class="text-muted">Untuk mengubah nama, hubungi super admin</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Username</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['admin']['username']); ?>" readonly>
                                    <small class="text-muted">Username tidak dapat diubah</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Role</label>
                                    <input type="text" class="form-control" value="<?= ucfirst($data['admin']['role']); ?>" readonly>
                                    <small class="text-muted">Role diatur oleh super admin</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Login Terakhir</label>
                                    <input type="text" class="form-control" value="<?= date('d M Y, H:i'); ?>" readonly>
                                    <small class="text-muted">Sesi login saat ini</small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- System Information -->
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-server me-2 text-primary"></i>Informasi Sistem</h5>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6 class="fw-bold mb-2"><i class="fas fa-code me-2"></i>Versi Sistem</h6>
                            <p class="mb-0">Website SMA v1.0.0</p>
                            <small class="text-muted">Build: 2025.01.15</small>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6 class="fw-bold mb-2"><i class="fas fa-database me-2"></i>Storage</h6>
                            <p class="mb-0">JSON File System</p>
                            <small class="text-muted">Lokasi: /storage/kontak.json</small>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6 class="fw-bold mb-2"><i class="fas fa-shield-alt me-2"></i>Security</h6>
                            <p class="mb-0">Session Active</p>
                            <small class="text-muted">Timeout: 2 jam</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Actions -->
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-tools me-2 text-primary"></i>Aksi Sistem</h5>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <button type="button" class="btn btn-primary btn-admin" onclick="window.location.reload()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh Halaman
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <button type="button" class="btn btn-info btn-admin" onclick="clearCache()">
                                <i class="fas fa-trash-alt me-2"></i>Clear Cache
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <a href="<?= BASEURL; ?>/admin/exportKontak" class="btn btn-success btn-admin">
                                <i class="fas fa-download me-2"></i>Backup Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-link me-2 text-primary"></i>Link Cepat</h5>
                
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-primary btn-admin w-100">
                            <i class="fas fa-envelope me-2"></i>Kelola Kontak
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <a href="<?= BASEURL; ?>/" target="_blank" class="btn btn-outline-info btn-admin w-100">
                            <i class="fas fa-globe me-2"></i>Lihat Website
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <a href="<?= BASEURL; ?>/kontak" target="_blank" class="btn btn-outline-success btn-admin w-100">
                            <i class="fas fa-phone me-2"></i>Form Kontak
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <button type="button" class="btn btn-outline-warning btn-admin w-100" onclick="showShortcuts()">
                            <i class="fas fa-keyboard me-2"></i>Shortcuts
                        </button>
                    </div>
                </div>
            </div>

            <!-- Account Actions -->
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-user-cog me-2 text-primary"></i>Akun Admin</h5>
                
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="mb-1">Keamanan Akun</h6>
                        <p class="text-muted mb-0">Kelola keamanan dan akses akun admin Anda</p>
                    </div>
                    
                    <div class="col-md-4 text-end">
                        <button type="button" class="btn btn-warning btn-admin me-2" onclick="changePassword()">
                            <i class="fas fa-key me-2"></i>Ubah Password
                        </button>
                        <a href="<?= BASEURL; ?>/auth/logout" class="btn btn-danger btn-admin">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Help & Support -->
            <div class="settings-section">
                <h5 class="fw-bold mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Bantuan & Dukungan</h5>
                
                <div class="info-card">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2">Akun Demo Tersedia:</h6>
                            <ul class="list-unstyled mb-0">
                                <li><small><strong>admin</strong> / admin123 (Super Admin)</small></li>
                                <li><small><strong>operator</strong> / operator123 (Admin)</small></li>
                                <li><small><strong>smansa</strong> / smansa2024 (Admin)</small></li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2">Fitur Sistem:</h6>
                            <ul class="list-unstyled mb-0">
                                <li><small><i class="fas fa-check text-success me-1"></i> Kelola data kontak</small></li>
                                <li><small><i class="fas fa-check text-success me-1"></i> Filter dan pencarian</small></li>
                                <li><small><i class="fas fa-check text-success me-1"></i> Export data CSV</small></li>
                                <li><small><i class="fas fa-check text-success me-1"></i> Email reply system</small></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function clearCache() {
            Swal.fire({
                title: 'Clear Cache?',
                text: 'Apakah Anda yakin ingin membersihkan cache sistem?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#17a2b8',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Clear!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simulate cache clearing
                    Swal.fire({
                        title: 'Cache Cleared!',
                        text: 'Cache sistem telah dibersihkan.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
        
        function changePassword() {
            Swal.fire({
                title: 'Ubah Password',
                html: `
                    <input type="password" id="currentPassword" class="swal2-input" placeholder="Password saat ini">
                    <input type="password" id="newPassword" class="swal2-input" placeholder="Password baru">
                    <input type="password" id="confirmPassword" class="swal2-input" placeholder="Konfirmasi password baru">
                `,
                showCancelButton: true,
                confirmButtonText: 'Ubah Password',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ffc107',
                preConfirm: () => {
                    const current = document.getElementById('currentPassword').value;
                    const newPass = document.getElementById('newPassword').value;
                    const confirm = document.getElementById('confirmPassword').value;
                    
                    if (!current || !newPass || !confirm) {
                        Swal.showValidationMessage('Semua field harus diisi');
                        return false;
                    }
                    
                    if (newPass.length < 6) {
                        Swal.showValidationMessage('Password baru minimal 6 karakter');
                        return false;
                    }
                    
                    if (newPass !== confirm) {
                        Swal.showValidationMessage('Konfirmasi password tidak cocok');
                        return false;
                    }
                    
                    return { current, newPass };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Fitur Dalam Pengembangan',
                        text: 'Fitur ubah password akan segera tersedia dalam versi selanjutnya.',
                        confirmButtonColor: '#0d6efd'
                    });
                }
            });
        }
        
        function showShortcuts() {
            Swal.fire({
                title: 'Keyboard Shortcuts',
                html: `
                    <div class="text-start">
                        <h6>Navigasi:</h6>
                        <ul>
                            <li><kbd>Alt + D</kbd> - Dashboard</li>
                            <li><kbd>Alt + K</kbd> - Kelola Kontak</li>
                            <li><kbd>Alt + S</kbd> - Pengaturan</li>
                            <li><kbd>Alt + L</kbd> - Logout</li>
                        </ul>
                        
                        <h6>Aksi:</h6>
                        <ul>
                            <li><kbd>Ctrl + R</kbd> - Refresh</li>
                            <li><kbd>Ctrl + E</kbd> - Export Data</li>
                            <li><kbd>F5</kbd> - Reload Halaman</li>
                        </ul>
                    </div>
                `,
                confirmButtonText: 'OK',
                confirmButtonColor: '#0d6efd'
            });
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.altKey) {
                switch(e.key) {
                    case 'd':
                        e.preventDefault();
                        window.location.href = '<?= BASEURL; ?>/admin';
                        break;
                    case 'k':
                        e.preventDefault();
                        window.location.href = '<?= BASEURL; ?>/admin/kontak';
                        break;
                    case 's':
                        e.preventDefault();
                        window.location.href = '<?= BASEURL; ?>/admin/settings';
                        break;
                    case 'l':
                        e.preventDefault();
                        window.location.href = '<?= BASEURL; ?>/auth/logout';
                        break;
                }
            }
            
            if (e.ctrlKey && e.key === 'e') {
                e.preventDefault();
                window.location.href = '<?= BASEURL; ?>/admin/exportKontak';
            }
        });
        
        // Function to show snackbar
        function showSnackbar(message, type = 'warning') {
            const snackbar = document.getElementById('snackbar');
            if (snackbar) {
                snackbar.textContent = message;
                snackbar.className = `snackbar ${type} show`;
                
                // Hide after 3 seconds
                setTimeout(() => {
                    snackbar.className = snackbar.className.replace('show', '');
                }, 3000);
            }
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
    </script>

    <!-- Snackbar untuk notifikasi -->
    <div id="snackbar" class="snackbar"></div>
</body>
</html>
