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
        
        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .contact-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .contact-card.unread {
            border-left-color: #ffc107;
            background: #fff9e6;
        }
        
        .contact-card.read {
            border-left-color: #0dcaf0;
        }
        
        .contact-card.replied {
            border-left-color: #198754;
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
        
        .pagination-custom .page-link {
            border-radius: 10px;
            margin: 0 2px;
            border: none;
            color: #0d6efd;
        }
        
        .pagination-custom .page-item.active .page-link {
            background: #0d6efd;
            border-color: #0d6efd;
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
            <li><a href="<?= BASEURL; ?>/admin/kontak" class="active"><i class="fas fa-envelope me-3"></i>Kelola Kontak</a></li>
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
                    <h4 class="mb-1">Kelola Kontak</h4>
                    <small class="text-muted">Kelola pesan dari pengunjung website</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= BASEURL; ?>/admin/exportKontak" class="btn btn-success btn-admin">
                        <i class="fas fa-download me-2"></i>Export CSV
                    </a>
                    <a href="<?= BASEURL; ?>/admin" class="btn btn-outline-primary btn-admin">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php Flasher::flash(); ?>

        <!-- Filter dan Search -->
        <div class="filter-card">
            <form method="GET" action="<?= BASEURL; ?>/admin/kontak">
                <div class="row align-items-center">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Filter Status:</label>
                        <select name="filter" class="form-select">
                            <option value="all" <?= $data['filter'] === 'all' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="unread" <?= $data['filter'] === 'unread' ? 'selected' : ''; ?>>Belum Dibaca</option>
                            <option value="read" <?= $data['filter'] === 'read' ? 'selected' : ''; ?>>Sudah Dibaca</option>
                            <option value="replied" <?= $data['filter'] === 'replied' ? 'selected' : ''; ?>>Sudah Dibalas</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Pencarian:</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama, email, subjek, atau pesan..." 
                               value="<?= htmlspecialchars($data['search']); ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" class="btn btn-primary btn-admin">
                                <i class="fas fa-search me-2"></i>Cari
                            </button>
                            <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-outline-secondary btn-admin">
                                <i class="fas fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="contact-card text-center">
                    <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                    <h4 class="text-primary"><?= $data['total_contacts']; ?></h4>
                    <small class="text-muted">Total Hasil</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="contact-card text-center">
                    <i class="fas fa-eye-slash fa-2x text-warning mb-2"></i>
                    <h4 class="text-warning"><?= count(array_filter($data['contacts'], function($c) { return $c['status'] === 'unread'; })); ?></h4>
                    <small class="text-muted">Belum Dibaca</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="contact-card text-center">
                    <i class="fas fa-eye fa-2x text-info mb-2"></i>
                    <h4 class="text-info"><?= count(array_filter($data['contacts'], function($c) { return $c['status'] === 'read'; })); ?></h4>
                    <small class="text-muted">Sudah Dibaca</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="contact-card text-center">
                    <i class="fas fa-reply fa-2x text-success mb-2"></i>
                    <h4 class="text-success"><?= count(array_filter($data['contacts'], function($c) { return $c['status'] === 'replied'; })); ?></h4>
                    <small class="text-muted">Sudah Dibalas</small>
                </div>
            </div>
        </div>

        <!-- Contacts List -->
        <?php if (empty($data['contacts'])): ?>
            <div class="contact-card text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada kontak ditemukan</h5>
                <p class="text-muted">Coba ubah filter atau kata kunci pencarian</p>
                <a href="<?= BASEURL; ?>/admin/kontak" class="btn btn-primary btn-admin">
                    <i class="fas fa-refresh me-2"></i>Reset Filter
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($data['contacts'] as $contact): ?>
                <div class="contact-card <?= $contact['status']; ?>">
                    <div class="row align-items-start">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold"><?= htmlspecialchars($contact['nama']); ?></h5>
                                    <div class="d-flex flex-wrap gap-3 text-muted small">
                                        <span><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($contact['email']); ?></span>
                                        <?php if (!empty($contact['telepon'])): ?>
                                            <span><i class="fas fa-phone me-1"></i><?= htmlspecialchars($contact['telepon']); ?></span>
                                        <?php endif; ?>
                                        <span><i class="fas fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($contact['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <h6 class="text-primary mb-2"><?= htmlspecialchars($contact['subjek']); ?></h6>
                            <p class="text-muted mb-3"><?= substr(htmlspecialchars($contact['pesan']), 0, 200); ?>...</p>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="text-end">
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
                                <span class="status-badge <?= $statusColors[$contact['status']] ?? 'bg-secondary'; ?> text-white mb-3 d-inline-block">
                                    <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                    <?= $statusTexts[$contact['status']] ?? ucfirst($contact['status']); ?>
                                </span>
                                
                                <div class="d-grid gap-2">
                                    <a href="<?= BASEURL; ?>/admin/detailKontak/<?= $contact['id']; ?>" 
                                       class="btn btn-primary btn-admin">
                                        <i class="fas fa-eye me-2"></i>Lihat Detail
                                    </a>
                                    
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-success btn-admin btn-sm update-status" 
                                                data-id="<?= $contact['id']; ?>" data-status="replied">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-admin btn-sm update-status" 
                                                data-id="<?= $contact['id']; ?>" data-status="read">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-admin btn-sm delete-contact" 
                                                data-id="<?= $contact['id']; ?>" data-name="<?= htmlspecialchars($contact['nama']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Pagination -->
            <?php if ($data['total_pages'] > 1): ?>
                <div class="d-flex justify-content-center mt-4">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-custom">
                            <?php if ($data['current_page'] > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $data['current_page'] - 1; ?>&filter=<?= $data['filter']; ?>&search=<?= urlencode($data['search']); ?>">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $data['total_pages']; $i++): ?>
                                <li class="page-item <?= $i == $data['current_page'] ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $i; ?>&filter=<?= $data['filter']; ?>&search=<?= urlencode($data['search']); ?>">
                                        <?= $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($data['current_page'] < $data['total_pages']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= BASEURL; ?>/admin/kontak?page=<?= $data['current_page'] + 1; ?>&filter=<?= $data['filter']; ?>&search=<?= urlencode($data['search']); ?>">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Scripts -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
            
            // Delete contact buttons
            document.querySelectorAll('.delete-contact').forEach(button => {
                button.addEventListener('click', function() {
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
