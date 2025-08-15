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
        
        .contact-detail-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .contact-header {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .status-badge {
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 500;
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
        
        .info-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #0d6efd;
        }
        
        .message-content {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            border-left: 4px solid #0d6efd;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .reply-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            border: 2px dashed #dee2e6;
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
            <li><a href="<?= BASEURL; ?>/admin/settings"><i class="fas fa-cog me-3"></i>Pengaturan</a></li>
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
                    <h4 class="mb-1">Detail Kontak</h4>
                    <small class="text-muted">Informasi lengkap pesan dari pengunjung</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-primary btn-admin">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php Flasher::flash(); ?>

        <!-- Contact Detail -->
        <div class="contact-detail-card">
            <div class="contact-header">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-4 me-4">
                            <i class="fas fa-user fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h3 class="mb-1 fw-bold"><?= htmlspecialchars($data['contact']['nama']); ?></h3>
                            <p class="text-muted mb-2">
                                <i class="fas fa-envelope me-2"></i><?= htmlspecialchars($data['contact']['email']); ?>
                                <?php if (!empty($data['contact']['telepon'])): ?>
                                    <br><i class="fas fa-phone me-2"></i><?= htmlspecialchars($data['contact']['telepon']); ?>
                                <?php endif; ?>
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Dikirim pada <?= date('d F Y, H:i', strtotime($data['contact']['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <?php
                        $statusColors = [
                            'unread' => 'bg-warning text-dark',
                            'read' => 'bg-info text-white',
                            'replied' => 'bg-success text-white'
                        ];
                        $statusTexts = [
                            'unread' => 'Belum Dibaca',
                            'read' => 'Sudah Dibaca',
                            'replied' => 'Sudah Dibalas'
                        ];
                        ?>
                        <span class="status-badge <?= $statusColors[$data['contact']['status']] ?? 'bg-secondary text-white'; ?>">
                            <i class="fas fa-circle me-2" style="font-size: 0.7rem;"></i>
                            <?= $statusTexts[$data['contact']['status']] ?? ucfirst($data['contact']['status']); ?>
                        </span>
                        
                        <div class="mt-3">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-success btn-admin btn-sm update-status" 
                                        data-id="<?= $data['contact']['id']; ?>" data-status="replied">
                                    <i class="fas fa-reply me-1"></i>Tandai Dibalas
                                </button>
                                <button type="button" class="btn btn-outline-info btn-admin btn-sm update-status" 
                                        data-id="<?= $data['contact']['id']; ?>" data-status="read">
                                    <i class="fas fa-eye me-1"></i>Tandai Dibaca
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="info-item">
                        <h6 class="fw-bold mb-2"><i class="fas fa-tag me-2 text-primary"></i>Subjek</h6>
                        <p class="mb-0 text-primary fw-bold"><?= htmlspecialchars($data['contact']['subjek']); ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <h6 class="fw-bold mb-2"><i class="fas fa-globe me-2 text-primary"></i>IP Address</h6>
                        <p class="mb-0 font-monospace"><?= htmlspecialchars($data['contact']['ip_address'] ?? 'Unknown'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="mb-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-comment me-2 text-primary"></i>Isi Pesan</h5>
                <div class="message-content">
                    <?= nl2br(htmlspecialchars($data['contact']['pesan'])); ?>
                </div>
            </div>

            <!-- Reply Form -->
            <div class="reply-form">
                <h5 class="fw-bold mb-3"><i class="fas fa-reply me-2 text-primary"></i>Balas via Email</h5>
                <form action="<?= BASEURL; ?>/admin/replyKontak" method="POST">
                    <input type="hidden" name="kontak_id" value="<?= $data['contact']['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kepada:</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($data['contact']['email']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Subjek:</label>
                        <input type="text" class="form-control" value="Re: <?= htmlspecialchars($data['contact']['subjek']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reply_message" class="form-label fw-bold">Pesan Balasan:</label>
                        <textarea class="form-control" id="reply_message" name="reply_message" rows="6" 
                                  placeholder="Tulis balasan Anda di sini..." required></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-admin">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Balasan
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-admin" id="generateTemplate">
                            <i class="fas fa-magic me-2"></i>Template Balasan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Actions -->
            <div class="mt-4 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Setelah mengirim balasan, status akan otomatis berubah menjadi "Sudah Dibalas"
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger btn-admin delete-contact" 
                                data-id="<?= $data['contact']['id']; ?>" data-name="<?= htmlspecialchars($data['contact']['nama']); ?>">
                            <i class="fas fa-trash me-2"></i>Hapus Kontak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Generate template reply
            document.getElementById('generateTemplate').addEventListener('click', function() {
                const template = `Terima kasih atas pesan Anda kepada SMA Negeri 1 Kota Ternate.

Kami telah menerima pertanyaan/masukan Anda mengenai "${document.querySelector('input[name="kontak_id"]').value}".

[Silakan tulis respons spesifik di sini]

Jika ada pertanyaan lebih lanjut, jangan ragu untuk menghubungi kami kembali.

Hormat kami,
Tim Admin SMA Negeri 1 Kota Ternate
Email: info@smansa-ternate.sch.id
Telepon: (0921) 123456`;

                document.getElementById('reply_message').value = template;
                document.getElementById('reply_message').focus();
            });

            // Update status buttons
            document.querySelectorAll('.update-status').forEach(button => {
                button.addEventListener('click', function() {
                    const contactId = this.dataset.id;
                    const status = this.dataset.status;
                    const statusTexts = {
                        'read': 'menandai sebagai sudah dibaca',
                        'replied': 'menandai sebagai sudah dibalas'
                    };
                    
                    Swal.fire({
                        title: 'Konfirmasi',
                        text: `Apakah Anda yakin ingin ${statusTexts[status]}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0d6efd',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Update!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateContactStatus(contactId, status);
                        }
                    });
                });
            });
            
            // Delete contact button
            document.querySelector('.delete-contact').addEventListener('click', function() {
                const contactId = this.dataset.id;
                const contactName = this.dataset.name;
                
                Swal.fire({
                    title: 'Hapus Kontak?',
                    text: `Apakah Anda yakin ingin menghapus kontak dari "${contactName}"? Tindakan ini tidak dapat dibatalkan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `<?= BASEURL; ?>/admin/deleteKontak/${contactId}`;
                    }
                });
            });
            
            function updateContactStatus(contactId, status) {
                fetch('<?= BASEURL; ?>/admin/updateStatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `kontak_id=${contactId}&status=${status}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan sistem.'
                    });
                });
            }
        });
    </script>
</body>
</html>
