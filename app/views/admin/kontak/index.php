<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="<?= BASEURL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            margin: 2px 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border: none;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 500;
        }

        .contact-row {
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .contact-row:hover {
            background-color: #f8f9fa;
        }

        .filter-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }

        .user-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 12px;
            margin: 16px 8px;
        }

        .btn-action {
            padding: 4px 8px;
            font-size: 0.8rem;
            margin: 0 2px;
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
    <nav class="sidebar">
        <div class="p-3">
            <div class="d-flex align-items-center mb-3">
                <img src="<?= BASEURL; ?>/img/logo_sma1_ternate.jpg" alt="Logo" class="me-2" style="width: 40px; height: 40px; border-radius: 8px;">
                <div>
                    <h5 class="mb-0">Admin Panel</h5>
                    <small class="text-light opacity-75">SMA Negeri 1 Ternate</small>
                </div>
            </div>
            
            <div class="user-info">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle fa-2x me-2"></i>
                    <div>
                        <div class="fw-bold"><?= $_SESSION['admin_username'] ?? 'Admin' ?></div>
                        <small class="opacity-75">Administrator</small>
                    </div>
                </div>
            </div>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="<?= BASEURL; ?>/admin/kontak">
                    <i class="fas fa-envelope me-2"></i>
                    Manajemen Kontak
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link dev-feature" href="#" data-feature="Manajemen Berita">
                    <i class="fas fa-newspaper me-2"></i>
                    Manajemen Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link dev-feature" href="#" data-feature="Manajemen Kegiatan">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Manajemen Kegiatan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin/settings">
                    <i class="fas fa-cogs me-2"></i>
                    Pengaturan
                </a>
            </li>
            <li class="nav-item mt-4">
                <a class="nav-link dev-feature" href="#" data-feature="Profile Admin">
                    <i class="fas fa-user me-2"></i>
                    Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/auth/logout">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded mb-4 shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-outline-primary d-lg-none" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <h4 class="mb-0 ms-3">Manajemen Kontak</h4>
                
                <div class="ms-auto">
                    <a href="<?= BASEURL; ?>/admin" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <?php if(isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['tipe'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['flash']['pesan'] ?? 'Notifikasi'; ?> <strong><?= $_SESSION['flash']['aksi'] ?? 'terjadi perubahan'; ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <!-- Filter & Search -->
        <div class="filter-card">
            <form method="GET" action="<?= BASEURL; ?>/admin/kontak">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Pencarian</label>
                        <input type="text" class="form-control" name="search" 
                               value="<?= htmlspecialchars($data['search']) ?>" 
                               placeholder="Cari nama, email, atau subjek...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="all" <?= $data['status'] == 'all' ? 'selected' : '' ?>>Semua Status</option>
                            <option value="unread" <?= $data['status'] == 'unread' ? 'selected' : '' ?>>Belum Dibaca</option>
                            <option value="read" <?= $data['status'] == 'read' ? 'selected' : '' ?>>Sudah Dibaca</option>
                            <option value="replied" <?= $data['status'] == 'replied' ? 'selected' : '' ?>>Sudah Dibalas</option>
                            <option value="archived" <?= $data['status'] == 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Per Halaman</label>
                        <select class="form-select" name="limit">
                            <option value="10" <?= $data['limit'] == 10 ? 'selected' : '' ?>>10</option>
                            <option value="25" <?= $data['limit'] == 25 ? 'selected' : '' ?>>25</option>
                            <option value="50" <?= $data['limit'] == 50 ? 'selected' : '' ?>>50</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>
                            Cari
                        </button>
                        <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Contact Table -->
        <div class="content-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    Daftar Pesan Kontak
                </h5>
                <span class="badge bg-primary"><?= $data['total_kontak'] ?> total pesan</span>
            </div>
            
            <div class="card-body p-0">
                <?php if(!empty($data['kontak_list'])): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama & Email</th>
                                    <th>Subjek</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data['kontak_list'] as $kontak): ?>
                                    <tr class="contact-row" onclick="viewContact(<?= $kontak['id'] ?>)">
                                        <td>
                                            <div>
                                                <strong><?= htmlspecialchars($kontak['nama']) ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-envelope me-1"></i>
                                                    <?= htmlspecialchars($kontak['email']) ?>
                                                </small>
                                                <?php if(!empty($kontak['telepon'])): ?>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone me-1"></i>
                                                        <?= htmlspecialchars($kontak['telepon']) ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;">
                                                <?= htmlspecialchars($kontak['subjek']) ?>
                                            </div>
                                            <small class="text-muted">
                                                <?= htmlspecialchars(substr($kontak['pesan'], 0, 50)) ?>...
                                            </small>
                                        </td>
                                        <td>
                                            <span class="status-badge 
                                                <?= $kontak['status'] == 'unread' ? 'bg-danger text-white' : 
                                                    ($kontak['status'] == 'read' ? 'bg-warning text-dark' : 
                                                    ($kontak['status'] == 'replied' ? 'bg-success text-white' : 'bg-secondary text-white')) ?>">
                                                <?= ucfirst($kontak['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small>
                                                <?= date('d M Y', strtotime($kontak['created_at'])) ?>
                                                <br>
                                                <?= date('H:i', strtotime($kontak['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td onclick="event.stopPropagation()">
                                            <a href="<?= BASEURL; ?>/admin/kontak_detail/<?= $kontak['id'] ?>" 
                                               class="btn btn-sm btn-primary btn-action">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle btn-action" 
                                                        data-bs-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="updateStatus(<?= $kontak['id'] ?>, 'read')">
                                                        <i class="fas fa-check text-warning me-2"></i>Tandai Dibaca
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="updateStatus(<?= $kontak['id'] ?>, 'replied')">
                                                        <i class="fas fa-reply text-success me-2"></i>Tandai Dibalas
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="updateStatus(<?= $kontak['id'] ?>, 'archived')">
                                                        <i class="fas fa-archive text-info me-2"></i>Arsipkan
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteContact(<?= $kontak['id'] ?>)">
                                                        <i class="fas fa-trash me-2"></i>Hapus
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada pesan kontak</h5>
                        <p class="text-muted">Belum ada pesan kontak yang masuk atau sesuai dengan filter.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if($data['total_pages'] > 1): ?>
                <div class="card-footer">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center mb-0">
                            <?php if($data['current_page'] > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $data['current_page']-1 ?>&search=<?= urlencode($data['search']) ?>&status=<?= $data['status'] ?>&limit=<?= $data['limit'] ?>">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for($i = max(1, $data['current_page']-2); $i <= min($data['total_pages'], $data['current_page']+2); $i++): ?>
                                <li class="page-item <?= $i == $data['current_page'] ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $i ?>&search=<?= urlencode($data['search']) ?>&status=<?= $data['status'] ?>&limit=<?= $data['limit'] ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if($data['current_page'] < $data['total_pages']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $data['current_page']+1 ?>&search=<?= urlencode($data['search']) ?>&status=<?= $data['status'] ?>&limit=<?= $data['limit'] ?>">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // View contact detail
        function viewContact(id) {
            window.location.href = `<?= BASEURL; ?>/admin/kontak_detail/${id}`;
        }

        // Update status
        function updateStatus(id, status) {
            event.preventDefault();
            event.stopPropagation();
            
            Swal.fire({
                title: 'Update Status',
                text: `Apakah Anda yakin ingin mengubah status pesan ini menjadi "${status}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Update',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= BASEURL; ?>/admin/kontak_update_status', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `id=${id}&status=${status}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil!', data.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                    });
                }
            });
        }

        // Delete contact
        function deleteContact(id) {
            event.preventDefault();
            event.stopPropagation();
            
            Swal.fire({
                title: 'Hapus Pesan',
                text: 'Apakah Anda yakin ingin menghapus pesan ini? Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `<?= BASEURL; ?>/admin/kontak_delete/${id}`;
                }
            });
        }

        // Sidebar toggle untuk mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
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
