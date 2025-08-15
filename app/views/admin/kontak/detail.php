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

        .sidebar .nav-link:hover {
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

        .message-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid var(--primary-color);
        }

        .contact-info {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }

        .status-badge {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 12px;
            font-weight: 500;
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
                <a class="nav-link" href="<?= BASEURL; ?>/admin/kontak">
                    <i class="fas fa-envelope me-2"></i>
                    Manajemen Kontak
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin/berita">
                    <i class="fas fa-newspaper me-2"></i>
                    Manajemen Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin/kegiatan">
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
                <a class="nav-link" href="<?= BASEURL; ?>/admin/profile">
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
                
                <h4 class="mb-0 ms-3">Detail Pesan Kontak</h4>
                
                <div class="ms-auto">
                    <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali ke Daftar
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

        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-4 mb-4">
                <div class="content-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>
                            Informasi Pengirim
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="contact-info">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nama Lengkap</label>
                                <div class="fw-bold"><?= htmlspecialchars($data['kontak']['nama']) ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted">Email</label>
                                <div>
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <a href="mailto:<?= htmlspecialchars($data['kontak']['email']) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($data['kontak']['email']) ?>
                                    </a>
                                </div>
                            </div>
                            
                            <?php if(!empty($data['kontak']['telepon'])): ?>
                                <div class="mb-3">
                                    <label class="form-label text-muted">Telepon</label>
                                    <div>
                                        <i class="fas fa-phone text-success me-2"></i>
                                        <a href="tel:<?= htmlspecialchars($data['kontak']['telepon']) ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($data['kontak']['telepon']) ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted">Tanggal Kirim</label>
                                <div>
                                    <i class="fas fa-clock text-info me-2"></i>
                                    <?= date('d F Y, H:i', strtotime($data['kontak']['created_at'])) ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted">IP Address</label>
                                <div>
                                    <i class="fas fa-map-marker-alt text-warning me-2"></i>
                                    <?= htmlspecialchars($data['kontak']['ip_address']) ?>
                                </div>
                            </div>
                            
                            <div>
                                <label class="form-label text-muted">Status</label>
                                <div>
                                    <span class="status-badge 
                                        <?= $data['kontak']['status'] == 'unread' ? 'bg-danger text-white' : 
                                            ($data['kontak']['status'] == 'read' ? 'bg-warning text-dark' : 
                                            ($data['kontak']['status'] == 'replied' ? 'bg-success text-white' : 'bg-secondary text-white')) ?>">
                                        <i class="fas fa-circle me-1"></i>
                                        <?= ucfirst($data['kontak']['status']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="mt-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" onclick="replyToEmail()">
                                    <i class="fas fa-reply me-2"></i>
                                    Balas Email
                                </button>
                                
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-warning" onclick="updateStatus('read')">
                                        <i class="fas fa-check me-1"></i>
                                        Tandai Dibaca
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="updateStatus('replied')">
                                        <i class="fas fa-reply me-1"></i>
                                        Sudah Dibalas
                                    </button>
                                </div>
                                
                                <button class="btn btn-outline-secondary" onclick="updateStatus('archived')">
                                    <i class="fas fa-archive me-2"></i>
                                    Arsipkan
                                </button>
                                
                                <button class="btn btn-outline-danger" onclick="deleteContact()">
                                    <i class="fas fa-trash me-2"></i>
                                    Hapus Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="col-lg-8 mb-4">
                <div class="content-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>
                            Isi Pesan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">Subjek</label>
                            <h6 class="fw-bold text-primary"><?= htmlspecialchars($data['kontak']['subjek']) ?></h6>
                        </div>
                        
                        <div class="message-content">
                            <?= nl2br(htmlspecialchars($data['kontak']['pesan'])) ?>
                        </div>
                        
                        <!-- Reply Form -->
                        <div class="mt-4" id="replyForm" style="display: none;">
                            <h6 class="mb-3">
                                <i class="fas fa-reply me-2"></i>
                                Balas Pesan
                            </h6>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Kepada</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($data['kontak']['email']) ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Subjek</label>
                                    <input type="text" class="form-control" value="Re: <?= htmlspecialchars($data['kontak']['subjek']) ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pesan Balasan</label>
                                    <textarea class="form-control" rows="6" placeholder="Tulis balasan Anda di sini..." id="replyMessage"></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary" onclick="sendReply()">
                                        <i class="fas fa-paper-plane me-1"></i>
                                        Kirim Balasan
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="hideReplyForm()">
                                        <i class="fas fa-times me-1"></i>
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Reply to email
        function replyToEmail() {
            document.getElementById('replyForm').style.display = 'block';
            document.getElementById('replyMessage').focus();
        }

        // Hide reply form
        function hideReplyForm() {
            document.getElementById('replyForm').style.display = 'none';
            document.getElementById('replyMessage').value = '';
        }

        // Send reply
        function sendReply() {
            const message = document.getElementById('replyMessage').value.trim();
            
            if (!message) {
                Swal.fire('Error!', 'Pesan balasan tidak boleh kosong.', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Kirim Balasan',
                text: 'Apakah Anda yakin ingin mengirim balasan ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simulate sending email
                    Swal.fire({
                        title: 'Mengirim...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    setTimeout(() => {
                        Swal.fire('Berhasil!', 'Balasan berhasil dikirim.', 'success').then(() => {
                            updateStatus('replied');
                            hideReplyForm();
                        });
                    }, 2000);
                }
            });
        }

        // Update status
        function updateStatus(status) {
            const statusText = {
                'read': 'dibaca',
                'replied': 'dibalas',
                'archived': 'diarsipkan'
            };
            
            Swal.fire({
                title: 'Update Status',
                text: `Apakah Anda yakin ingin mengubah status pesan ini menjadi "${statusText[status]}"?`,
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
                        body: `id=<?= $data['kontak']['id'] ?>&status=${status}`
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
        function deleteContact() {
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
                    window.location.href = `<?= BASEURL; ?>/admin/kontak_delete/<?= $data['kontak']['id'] ?>`;
                }
            });
        }

        // Sidebar toggle untuk mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>
