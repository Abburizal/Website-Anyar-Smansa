<!-- Hero Section -->
<div class="hero-primary text-white py-5 mb-5 rounded-3 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient opacity-75"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft">
                    Selamat Datang di SMA Negeri 1 Kota Ternate
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh<br>
                    Website ini kami hadirkan sebagai media komunikasi dan informasi bagi seluruh warga sekolah dan masyarakat luas untuk mengenal seluruh kegiatan dan fasilitas sekolah kami.
                </p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="<?= BASEURL; ?>/tentang" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-info-circle me-2"></i>Tentang Kami
                    </a>
                    <a href="<?= BASEURL; ?>/kontak" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center animate__animated animate__fadeInRight animate__delay-1s">
                <div class="position-relative">
                    <img src="<?= BASEURL; ?>/img/logo_sma1_ternate.jpg" 
                         class="img-fluid rounded-circle shadow-lg" 
                         alt="Logo SMA Negeri 1 Kota Ternate"
                         style="width: 250px; height: 250px; object-fit: cover; border: 5px solid rgba(255,255,255,0.3);">
                    <div class="position-absolute bottom-0 end-0 bg-light rounded-circle p-2 shadow">
                        <i class="fas fa-graduation-cap text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-5">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.1s">
            <div class="card-body p-4">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-users text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-primary">1000+</h4>
                <p class="text-muted mb-0">Siswa Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.2s">
            <div class="card-body p-4">
                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-chalkboard-teacher text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-success">75+</h4>
                <p class="text-muted mb-0">Guru Profesional</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.3s">
            <div class="card-body p-4">
                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-trophy text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-success">50+</h4>
                <p class="text-muted mb-0">Prestasi</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.4s">
            <div class="card-body p-4">
                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-building text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-secondary">30+</h4>
                <p class="text-muted mb-0">Ruang Kelas</p>
            </div>
        </div>
    </div>
</div>

<!-- Kegiatan Terbaru Section -->
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-2">
                <i class="fas fa-calendar-alt text-primary me-2"></i>
                Kegiatan Terbaru
            </h3>
            <p class="text-muted mb-0">Berbagai kegiatan menarik yang dilaksanakan di sekolah kami</p>
        </div>
        <a href="<?= BASEURL; ?>/kegiatan" class="btn btn-outline-primary">
            <i class="fas fa-arrow-right me-2"></i>Lihat Semua
        </a>
    </div>
    
    <div class="row g-4">
        <?php foreach($data['kegiatan'] as $index => $kgt) : ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 animate__animated animate__fadeInUp" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
                <div class="position-relative overflow-hidden">
                    <img src="<?= BASEURL; ?>/img/<?= $kgt['gambar']; ?>" 
                         class="card-img-top" 
                         alt="<?= $kgt['judul']; ?>"
                         style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-primary">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('d M', strtotime($kgt['tanggal'])); ?>
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-2"><?= $kgt['judul']; ?></h5>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-clock me-1"></i>
                        <?= date('d M Y', strtotime($kgt['tanggal'])); ?>
                    </p>
                    <p class="card-text text-muted"><?= substr($kgt['deskripsi'], 0, 100); ?>...</p>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <span class="badge bg-light-primary text-primary">
                            <i class="fas fa-tag me-1"></i>Kegiatan
                        </span>
                        <a href="<?= BASEURL; ?>/kegiatan/detail/<?= $kgt['id']; ?>" 
                           class="btn btn-sm btn-outline-primary kegiatan-detail-btn"
                           data-kegiatan-id="<?= $kgt['id']; ?>"
                           data-kegiatan-title="<?= htmlspecialchars($kgt['judul']); ?>">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Berita Terbaru Section -->
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-2">
                <i class="fas fa-newspaper text-success me-2"></i>
                Berita Terbaru
            </h3>
            <p class="text-muted mb-0">Informasi terkini seputar kegiatan dan perkembangan sekolah</p>
        </div>
        <a href="<?= BASEURL; ?>/berita" class="btn btn-outline-success">
            <i class="fas fa-arrow-right me-2"></i>Lihat Semua
        </a>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php foreach($data['berita'] as $index => $brt) : ?>
            <div class="list-group-item list-group-item-action border-0 p-4 animate__animated animate__fadeInLeft" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
                <div class="d-flex align-items-start">
                    <!-- Thumbnail Image -->
                    <div class="me-3 flex-shrink-0">
                        <img src="<?= BASEURL; ?>/img/<?= $brt['thumbnail']; ?>" 
                             class="rounded-3 shadow-sm" 
                             alt="<?= $brt['judul']; ?>"
                             style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                            <h5 class="mb-1 fw-bold"><?= $brt['judul']; ?></h5>
                            <span class="badge bg-light-secondary text-secondary">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M', strtotime($brt['tanggal_publish'])); ?>
                            </span>
                        </div>
                        <p class="mb-2 text-muted"><?= substr($brt['konten'], 0, 120); ?>...</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>Admin • 
                                <i class="fas fa-eye me-1"></i><?= rand(50, 200); ?> views
                            </small>
                            <button class="btn btn-sm btn-outline-success berita-detail-btn-home" 
                                    data-berita-id="<?= $brt['id']; ?>" 
                                    data-berita-title="<?= $brt['judul']; ?>">
                                <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php if($index < count($data['berita']) - 1): ?>
            <hr class="m-0">
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- JavaScript for Interactive Detail Buttons -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle detail button clicks for kegiatan on homepage
    const kegiatanDetailButtons = document.querySelectorAll('.kegiatan-detail-btn');
    
    kegiatanDetailButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const kegiatanId = this.getAttribute('data-kegiatan-id');
            const kegiatanTitle = this.getAttribute('data-kegiatan-title');
            const originalText = this.innerHTML;
            
            // Validation
            if (!kegiatanId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'ID kegiatan tidak ditemukan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('ID kegiatan tidak ditemukan');
                }
                return;
            }

            // Loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            this.style.pointerEvents = 'none';
            
            // Track event (for analytics if needed)
            console.log(`Viewing detail for kegiatan: ${kegiatanTitle} (ID: ${kegiatanId})`);
            
            // Simulate loading and redirect
            setTimeout(() => {
                // Navigate to detail page
                window.location.href = `<?= BASEURL; ?>/kegiatan/detail/${kegiatanId}`;
            }, 300); // Shorter delay for better UX
        });

        // Add hover effects to detail buttons
        button.addEventListener('mouseenter', function() {
            if (this.style.pointerEvents !== 'none') {
                this.style.transform = 'translateY(-1px)';
                this.style.transition = 'all 0.2s ease';
                this.style.boxShadow = '0 2px 8px rgba(13, 110, 253, 0.3)';
            }
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });

    // Make kegiatan cards clickable (entire card leads to detail)
    const kegiatanCards = document.querySelectorAll('.kegiatan-item .card');
    kegiatanCards.forEach(card => {
        card.style.cursor = 'pointer';
        card.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';
        
        card.addEventListener('click', function(e) {
            // Only trigger if not clicking on a button or link
            if (!e.target.closest('button') && !e.target.closest('a')) {
                const detailButton = this.querySelector('.kegiatan-detail-btn');
                if (detailButton) {
                    detailButton.click();
                }
            }
        });

        // Add hover effect to entire card
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });

    // Success message for smooth UX
    if (window.location.search.includes('from=kegiatan')) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Kembali ke Beranda',
                text: 'Anda telah kembali dari halaman detail kegiatan',
                timer: 2000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        }
    }

    // Handle detail button clicks for berita on homepage
    const beritaDetailButtonsHome = document.querySelectorAll('.berita-detail-btn-home');
    
    beritaDetailButtonsHome.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const beritaId = this.getAttribute('data-berita-id');
            const beritaTitle = this.getAttribute('data-berita-title');
            const originalText = this.innerHTML;
            
            // Validation
            if (!beritaId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'ID berita tidak ditemukan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('ID berita tidak ditemukan');
                }
                return;
            }

            // Loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            this.style.pointerEvents = 'none';
            
            // Track event (for analytics if needed)
            console.log(`Viewing detail for berita: ${beritaTitle} (ID: ${beritaId})`);
            
            // Simulate loading and redirect
            setTimeout(() => {
                // Navigate to detail page
                window.location.href = `<?= BASEURL; ?>/berita/detail/${beritaId}`;
            }, 300); // Short delay for better UX
        });

        // Add hover effects to detail buttons
        button.addEventListener('mouseenter', function() {
            if (this.style.pointerEvents !== 'none') {
                this.style.transform = 'translateY(-1px)';
                this.style.transition = 'all 0.2s ease';
                this.style.boxShadow = '0 2px 8px rgba(13, 110, 253, 0.3)';
            }
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });

    // Make berita list items clickable on homepage
    const beritaListItems = document.querySelectorAll('.list-group-item');
    beritaListItems.forEach(item => {
        item.style.cursor = 'pointer';
        item.style.transition = 'transform 0.2s ease, background-color 0.2s ease';
        
        item.addEventListener('click', function(e) {
            // Only trigger if not clicking on a button
            if (!e.target.closest('button')) {
                const detailButton = this.querySelector('.berita-detail-btn-home');
                if (detailButton) {
                    detailButton.click();
                }
            }
        });

        // Add hover effect to list items
        item.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(13, 110, 253, 0.05)';
        });

        item.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>