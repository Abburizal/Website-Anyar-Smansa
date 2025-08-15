<!-- Flash Messages -->
<?php Flasher::flash(); ?>

<!-- Hero Section with Background Image -->
<div class="position-relative text-white py-5 mb-5 rounded-3 overflow-hidden" 
     style="background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(13, 110, 253, 0.9)), url('<?= BASEURL; ?>/img/<?= $data['kegiatan']['gambar']; ?>') center/cover no-repeat;">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= BASEURL; ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-home me-1"></i>Beranda
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?= BASEURL; ?>/kegiatan" class="text-white-50 text-decoration-none">
                                Kegiatan
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">
                            Detail
                        </li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold mb-3 animate__animated animate__fadeInLeft">
                    <?= $data['kegiatan']['judul']; ?>
                </h1>
                
                <div class="d-flex flex-wrap gap-3 mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <span><?= date('d F Y', strtotime($data['kegiatan']['tanggal'])); ?></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span><?= $data['kegiatan']['lokasi']; ?></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users me-2"></i>
                        <span><?= $data['kegiatan']['peserta']; ?> Peserta</span>
                    </div>
                </div>

                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <button class="btn btn-light btn-lg px-4" onclick="window.history.back()">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </button>
                    <button class="btn btn-outline-light btn-lg px-4" onclick="shareKegiatan()">
                        <i class="fas fa-share-alt me-2"></i>Bagikan
                    </button>
                </div>
            </div>
            
            <div class="col-lg-4 text-center animate__animated animate__fadeInRight">
                <div class="bg-white bg-opacity-10 rounded-3 p-4 backdrop-blur">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="bg-white bg-opacity-20 rounded-2 p-3">
                                <i class="fas fa-calendar fs-4 mb-2"></i>
                                <div class="small fw-bold"><?= date('d', strtotime($data['kegiatan']['tanggal'])); ?></div>
                                <div class="small"><?= date('M Y', strtotime($data['kegiatan']['tanggal'])); ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white bg-opacity-20 rounded-2 p-3">
                                <i class="fas fa-users fs-4 mb-2"></i>
                                <div class="small fw-bold"><?= $data['kegiatan']['peserta']; ?></div>
                                <div class="small">Peserta</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="row g-5">
        <!-- Content Column -->
        <div class="col-lg-8">
            <!-- Featured Image -->
            <div class="position-relative mb-5 animate__animated animate__fadeInUp">
                <img src="<?= BASEURL; ?>/img/<?= $data['kegiatan']['gambar']; ?>" 
                     class="img-fluid rounded-3 shadow-lg w-100" 
                     alt="<?= $data['kegiatan']['judul']; ?>"
                     style="height: 400px; object-fit: cover;">
                
                <div class="position-absolute bottom-0 start-0 p-4">
                    <span class="badge bg-primary bg-opacity-90 fs-6 px-3 py-2">
                        <i class="fas fa-camera me-2"></i>Dokumentasi Kegiatan
                    </span>
                </div>
            </div>

            <!-- Content Sections -->
            <div class="animate__animated animate__fadeInUp animate__delay-1s">
                <!-- Description -->
                <section class="mb-5">
                    <h3 class="fw-bold mb-4">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        Deskripsi Kegiatan
                    </h3>
                    <div class="bg-light rounded-3 p-4">
                        <p class="lead text-muted mb-3"><?= $data['kegiatan']['deskripsi']; ?></p>
                        <p class="text-justify lh-lg"><?= $data['kegiatan']['deskripsi_lengkap']; ?></p>
                    </div>
                </section>

                <!-- Details Info -->
                <section class="mb-5">
                    <h3 class="fw-bold mb-4">
                        <i class="fas fa-clipboard-list text-primary me-2"></i>
                        Informasi Detail
                    </h3>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-calendar text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">Tanggal & Waktu</h6>
                                            <small class="text-muted">Jadwal Pelaksanaan</small>
                                        </div>
                                    </div>
                                    <p class="mb-0"><?= date('l, d F Y', strtotime($data['kegiatan']['tanggal'])); ?></p>
                                    <small class="text-muted">08:00 - 15:00 WITA</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-map-marker-alt text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">Lokasi</h6>
                                            <small class="text-muted">Tempat Pelaksanaan</small>
                                        </div>
                                    </div>
                                    <p class="mb-0"><?= $data['kegiatan']['lokasi']; ?></p>
                                    <small class="text-muted">Jl. KH. Dewantoro Hadjar Dewantara</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-warning rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user-tie text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">Koordinator</h6>
                                            <small class="text-muted">Penanggung Jawab</small>
                                        </div>
                                    </div>
                                    <p class="mb-0"><?= $data['kegiatan']['koordinator']; ?></p>
                                    <small class="text-muted">SMA Negeri 1 Kota Ternate</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-info rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-phone text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">Kontak</h6>
                                            <small class="text-muted">Informasi Lebih Lanjut</small>
                                        </div>
                                    </div>
                                    <p class="mb-0"><?= $data['kegiatan']['kontak']; ?></p>
                                    <small class="text-muted">WhatsApp / Telepon</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Action Buttons -->
                <section class="mb-5">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-4 text-center">
                        <h5 class="fw-bold mb-3">Tertarik dengan kegiatan ini?</h5>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a href="<?= BASEURL; ?>/kontak" class="btn btn-primary px-4">
                                <i class="fas fa-envelope me-2"></i>Hubungi Kami
                            </a>
                            <button class="btn btn-outline-primary px-4" onclick="shareKegiatan()">
                                <i class="fas fa-share-alt me-2"></i>Bagikan Kegiatan
                            </button>
                            <a href="<?= BASEURL; ?>/kegiatan" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-list me-2"></i>Lihat Kegiatan Lain
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Info -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Ringkas
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-calendar text-primary me-3"></i>
                        <div>
                            <strong>Tanggal:</strong><br>
                            <small class="text-muted"><?= date('d F Y', strtotime($data['kegiatan']['tanggal'])); ?></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-users text-success me-3"></i>
                        <div>
                            <strong>Peserta:</strong><br>
                            <small class="text-muted"><?= $data['kegiatan']['peserta']; ?> Orang</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-map-marker-alt text-danger me-3"></i>
                        <div>
                            <strong>Lokasi:</strong><br>
                            <small class="text-muted"><?= $data['kegiatan']['lokasi']; ?></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-tie text-warning me-3"></i>
                        <div>
                            <strong>Koordinator:</strong><br>
                            <small class="text-muted"><?= $data['kegiatan']['koordinator']; ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Activities -->
            <?php if (!empty($data['kegiatan_terkait'])): ?>
            <div class="card border-0 shadow-sm animate__animated animate__fadeInRight animate__delay-1s">
                <div class="card-header bg-light">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-list me-2"></i>Kegiatan Terkait
                    </h6>
                </div>
                <div class="card-body p-0">
                    <?php foreach ($data['kegiatan_terkait'] as $index => $kegiatan): ?>
                    <div class="p-3 <?= $index < count($data['kegiatan_terkait']) - 1 ? 'border-bottom' : ''; ?>">
                        <div class="d-flex">
                            <img src="<?= BASEURL; ?>/img/<?= $kegiatan['gambar']; ?>" 
                                 class="rounded me-3" 
                                 alt="<?= $kegiatan['judul']; ?>"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">
                                    <a href="<?= BASEURL; ?>/kegiatan/detail/<?= $kegiatan['id']; ?>" 
                                       class="text-decoration-none text-dark">
                                        <?= substr($kegiatan['judul'], 0, 50); ?><?= strlen($kegiatan['judul']) > 50 ? '...' : ''; ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?= date('d M Y', strtotime($kegiatan['tanggal'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="<?= BASEURL; ?>/kegiatan" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-arrow-right me-1"></i>Lihat Semua Kegiatan
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- JavaScript for Enhanced Functionality -->
<script>
function shareKegiatan() {
    try {
        // Modern Web Share API
        if (navigator.share) {
            navigator.share({
                title: '<?= htmlspecialchars($data['kegiatan']['judul'], ENT_QUOTES); ?>',
                text: '<?= htmlspecialchars(substr($data['kegiatan']['deskripsi'], 0, 100), ENT_QUOTES); ?>...',
                url: window.location.href
            }).then(() => {
                console.log('Share successful');
                
                // Success feedback
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dibagikan!',
                        text: 'Kegiatan telah berhasil dibagikan',
                        timer: 2000,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    });
                }
            }).catch((error) => {
                console.log('Share cancelled or failed:', error);
                // Fallback to clipboard if share was cancelled
                fallbackCopyToClipboard();
            });
        } else {
            // Fallback for browsers without Web Share API
            fallbackCopyToClipboard();
        }
    } catch (error) {
        console.error('Share error:', error);
        fallbackCopyToClipboard();
    }
}

function fallbackCopyToClipboard() {
    try {
        // Modern clipboard API
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showCopySuccess();
            }).catch(() => {
                // Manual fallback
                manualCopyFallback();
            });
        } else {
            // Manual fallback for older browsers
            manualCopyFallback();
        }
    } catch (error) {
        console.error('Clipboard error:', error);
        manualCopyFallback();
    }
}

function manualCopyFallback() {
    try {
        // Create temporary textarea for copy
        const textArea = document.createElement('textarea');
        textArea.value = window.location.href;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        
        textArea.focus();
        textArea.select();
        
        // Try to copy
        const successful = document.execCommand('copy');
        document.body.removeChild(textArea);
        
        if (successful) {
            showCopySuccess();
        } else {
            showCopyError();
        }
    } catch (error) {
        console.error('Manual copy error:', error);
        showCopyError();
    }
}

function showCopySuccess() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Link Disalin!',
            text: 'Link kegiatan telah disalin ke clipboard',
            timer: 2000,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    } else {
        alert('Link kegiatan telah disalin ke clipboard');
    }
}

function showCopyError() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'info',
            title: 'Salin Link',
            text: 'Silakan salin link berikut secara manual:',
            input: 'text',
            inputValue: window.location.href,
            inputAttributes: {
                readonly: true,
                style: 'font-size: 12px;'
            },
            showCancelButton: true,
            confirmButtonText: 'Tutup',
            cancelButtonText: 'Salin',
            reverseButtons: true
        }).then((result) => {
            if (result.dismiss === Swal.DismissReason.cancel) {
                // Try to copy again when user clicks "Salin"
                fallbackCopyToClipboard();
            }
        });
    } else {
        // Basic prompt for very old browsers
        prompt('Salin link berikut:', window.location.href);
    }
}

// Enhanced page load handling
window.addEventListener('load', function() {
    // Smooth scroll to top
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
    
    // Add fade-in animation to content
    const mainContent = document.querySelector('.container');
    if (mainContent) {
        mainContent.style.opacity = '0';
        mainContent.style.transition = 'opacity 0.5s ease';
        setTimeout(() => {
            mainContent.style.opacity = '1';
        }, 100);
    }
});

// Handle back button with confirmation if needed
function handleBackButton() {
    try {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            // Fallback to kegiatan page
            window.location.href = '<?= BASEURL; ?>/kegiatan';
        }
    } catch (error) {
        console.error('Navigation error:', error);
        window.location.href = '<?= BASEURL; ?>/kegiatan';
    }
}

// Update back button to use enhanced function
document.addEventListener('DOMContentLoaded', function() {
    const backButton = document.querySelector('[onclick="window.history.back()"]');
    if (backButton) {
        backButton.removeAttribute('onclick');
        backButton.addEventListener('click', handleBackButton);
    }
    
    // Add loading states for action buttons
    const actionButtons = document.querySelectorAll('.btn[href], .btn[onclick]');
    actionButtons.forEach(button => {
        if (!button.hasAttribute('onclick') || button.getAttribute('onclick').includes('share')) {
            button.addEventListener('click', function() {
                if (this.getAttribute('href') && this.getAttribute('href') !== '#') {
                    // Add loading state for navigation
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memuat...';
                    this.disabled = true;
                    
                    // Reset after timeout in case navigation fails
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 5000);
                }
            });
        }
    });
});

// Error boundary for related activities links
document.addEventListener('click', function(e) {
    const target = e.target.closest('a[href*="/kegiatan/detail/"]');
    if (target) {
        const href = target.getAttribute('href');
        const idMatch = href.match(/\/kegiatan\/detail\/(\d+)/);
        
        if (idMatch) {
            const id = idMatch[1];
            if (!id || isNaN(id) || parseInt(id) <= 0) {
                e.preventDefault();
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Link Tidak Valid',
                        text: 'Link kegiatan yang dipilih tidak valid',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('Link kegiatan tidak valid');
                }
            }
        }
    }
});
</script>
